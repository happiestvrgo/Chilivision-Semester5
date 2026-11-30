"""Bridge Telegram Bot (@chili_vision_bot) ke API Chatbot & Computer Vision Laravel."""
from __future__ import annotations

import os
import re
import socket
import threading
import time
from concurrent.futures import ThreadPoolExecutor
from pathlib import Path

import requests
from dotenv import load_dotenv
from requests.adapters import HTTPAdapter
import urllib3.util.connection as urllib3_cn
from urllib3.util.retry import Retry

# Hotspot/ISP sering lambat atau gagal di rute IPv6 menuju api.telegram.org; paksa IPv4 agar stabil
urllib3_cn.allowed_gai_family = lambda: socket.AF_INET

# Cache DNS dengan TTL + fallback IP resmi api.telegram.org agar cepat & tahan gangguan DNS sesaat ([Errno 11001])
_ORIG_GETADDRINFO = socket.getaddrinfo
_TELEGRAM_FALLBACK_IPS = ["149.154.167.220", "149.154.166.110"]
_DNS_LOCK = threading.Lock()
_DNS_CACHE: dict[str, tuple[list, float]] = {}
_DNS_TTL_SECONDS = 300.0
_FALLBACK_IP_IDX = 0


def _rotate_telegram_fallback_ip() -> str:
    """Rotasi IP cadangan resmi api.telegram.org saat terjadi gangguan koneksi."""
    global _FALLBACK_IP_IDX
    with _DNS_LOCK:
        _FALLBACK_IP_IDX = (_FALLBACK_IP_IDX + 1) % len(_TELEGRAM_FALLBACK_IPS)
        _DNS_CACHE.pop("api.telegram.org", None)
        return _TELEGRAM_FALLBACK_IPS[_FALLBACK_IP_IDX]


def _resilient_getaddrinfo(host, port, family=0, type=0, proto=0, flags=0):
    now = time.monotonic()
    if host == "api.telegram.org":
        with _DNS_LOCK:
            cached = _DNS_CACHE.get(host)
            if cached and (now - cached[1]) < _DNS_TTL_SECONDS:
                return cached[0]
    try:
        res = _ORIG_GETADDRINFO(host, port, socket.AF_INET if host == "api.telegram.org" else family, type, proto, flags)
        if host == "api.telegram.org" and res:
            with _DNS_LOCK:
                _DNS_CACHE[host] = (res, now)
        return res
    except socket.gaierror:
        if host == "api.telegram.org":
            with _DNS_LOCK:
                fallback_ip = _TELEGRAM_FALLBACK_IPS[_FALLBACK_IP_IDX]
            return _ORIG_GETADDRINFO(fallback_ip, port, socket.AF_INET, type, proto, flags)
        raise


socket.getaddrinfo = _resilient_getaddrinfo

PROJECT_ROOT = Path(__file__).resolve().parents[1]
ENV_PATH = PROJECT_ROOT / ".env"
load_dotenv(ENV_PATH, override=True)

TELEGRAM_BOT_TOKEN = os.getenv("TELEGRAM_BOT_TOKEN", "").strip()
LARAVEL_API_URL = os.getenv("APP_URL", "http://127.0.0.1:8000").rstrip("/") + "/api"

# Timeout terpisah agar tahan jitter hotspot namun tetap responsif
TG_TIMEOUT = (8, 20)
TG_DOWNLOAD_TIMEOUT = (8, 25)
POLL_LONG_TIMEOUT = 20
POLL_HTTP_TIMEOUT = (8, POLL_LONG_TIMEOUT + 6)
LARAVEL_FAST_TIMEOUT = (3, 15)
LARAVEL_CHAT_TIMEOUT = (3, 35)
LARAVEL_PHOTO_TIMEOUT = (3, 60)

# Cek apakah user secara eksplisit mengatur proxy environment; jika tidak, matikan trust_env
# agar requests tidak membaca Windows Registry proxy pada setiap HTTP request.
_HAS_PROXY_ENV = any(
    os.getenv(var, "").strip()
    for var in ("HTTP_PROXY", "HTTPS_PROXY", "ALL_PROXY", "http_proxy", "https_proxy", "all_proxy")
)


def _build_socket_options() -> list[tuple[int, int, int]]:
    opts: list[tuple[int, int, int]] = [
        (socket.IPPROTO_TCP, socket.TCP_NODELAY, 1),
        (socket.SOL_SOCKET, socket.SO_KEEPALIVE, 1),
    ]
    if hasattr(socket, "TCP_KEEPIDLE"):
        opts.append((socket.IPPROTO_TCP, socket.TCP_KEEPIDLE, 30))
    if hasattr(socket, "TCP_KEEPINTVL"):
        opts.append((socket.IPPROTO_TCP, socket.TCP_KEEPINTVL, 10))
    if hasattr(socket, "TCP_KEEPCNT"):
        opts.append((socket.IPPROTO_TCP, socket.TCP_KEEPCNT, 3))
    return opts


class KeepAliveHTTPAdapter(HTTPAdapter):
    """HTTPAdapter dengan TCP_NODELAY + SO_KEEPALIVE agar koneksi HTTPS ke Telegram tetap hangat."""

    def __init__(self, *args, **kwargs):
        self._socket_options = _build_socket_options()
        super().__init__(*args, **kwargs)

    def init_poolmanager(self, connections, maxsize, block=False, **pool_kwargs):
        pool_kwargs["socket_options"] = self._socket_options
        return super().init_poolmanager(connections, maxsize, block=block, **pool_kwargs)


def create_http_session(connect_retries: int = 2, backoff_factor: float = 0.25, trust_env: bool = False) -> requests.Session:
    """Buat HTTP Session dengan connection pooling, TCP keepalive, dan retry koneksi."""
    session = requests.Session()
    session.trust_env = trust_env
    retry = Retry(
        total=connect_retries,
        connect=connect_retries,
        read=0,
        status=0,
        backoff_factor=backoff_factor,
    ) if connect_retries > 0 else 0
    adapter = KeepAliveHTTPAdapter(
        pool_connections=16,
        pool_maxsize=32,
        # Hanya retry kegagalan koneksi (bukan respons 5xx/read) agar perintah semprot tidak terkirim ganda
        max_retries=retry,
    )
    session.mount("https://", adapter)
    session.mount("http://", adapter)
    return session


# Pisahkan session: TG_HTTP (worker kirim pesan ke Telegram), POLL_HTTP (long-polling), LARAVEL_HTTP (lokal cepat)
TG_HTTP = create_http_session(connect_retries=2, backoff_factor=0.25, trust_env=_HAS_PROXY_ENV)
POLL_HTTP = create_http_session(connect_retries=0, backoff_factor=0.0, trust_env=_HAS_PROXY_ENV)
LARAVEL_HTTP = create_http_session(connect_retries=2, backoff_factor=0.15, trust_env=False)

# Pool thread untuk feedback UI Telegram non-blocking (typing, answerCallbackQuery, hapus inline keyboard)
BG_EXECUTOR = ThreadPoolExecutor(max_workers=12)

_LAST_TG_ACTIVITY = time.monotonic()
_ENV_LOCK = threading.Lock()


def _sanitize_error(exc: Exception) -> str:
    return re.sub(r"/bot[^/\s]+", "/bot<TOKEN>", str(exc))


def _tg_post(tg_base: str, method: str, json_payload: dict, timeout=TG_TIMEOUT) -> requests.Response:
    global _LAST_TG_ACTIVITY
    _LAST_TG_ACTIVITY = time.monotonic()
    return TG_HTTP.post(f"{tg_base}/{method}", json=json_payload, timeout=timeout)


def _tg_get(tg_base: str, method: str, params: dict | None = None, timeout=TG_TIMEOUT) -> requests.Response:
    global _LAST_TG_ACTIVITY
    _LAST_TG_ACTIVITY = time.monotonic()
    return TG_HTTP.get(f"{tg_base}/{method}", params=params, timeout=timeout)


def _fire_and_forget(fn, *args, label: str = "bg") -> None:
    def _runner() -> None:
        try:
            fn(*args)
        except Exception as exc:
            print(f"[Warning] Tugas latar {label} gagal: {_sanitize_error(exc)}")

    BG_EXECUTOR.submit(_runner)


def _start_telegram_keepalive_warmer(tg_base: str, stop_event: threading.Event) -> None:
    """Jaga soket TLS pada TG_HTTP tetap hangat (~200ms) saat bot idle agar balasan pertama langsung cepat."""
    def _loop() -> None:
        while not stop_event.wait(15.0):
            idle = time.monotonic() - _LAST_TG_ACTIVITY
            if idle >= 40.0:
                try:
                    _tg_get(tg_base, "getMe", timeout=(6, 10))
                except Exception:
                    pass

    threading.Thread(target=_loop, name="tg-keepalive-warmer", daemon=True).start()


def save_chat_id_to_env(chat_id: int | str) -> None:
    """Simpan TELEGRAM_CHAT_ID secara otomatis ke .env saat user pertama kali chat."""
    current = os.getenv("TELEGRAM_CHAT_ID", "").strip()
    if current == str(chat_id):
        return
    with _ENV_LOCK:
        try:
            if os.getenv("TELEGRAM_CHAT_ID", "").strip() == str(chat_id):
                return
            content = ENV_PATH.read_text(encoding="utf-8")
            if "TELEGRAM_CHAT_ID=" in content:
                content = re.sub(
                    r"^TELEGRAM_CHAT_ID=.*$",
                    f"TELEGRAM_CHAT_ID={chat_id}",
                    content,
                    flags=re.MULTILINE,
                )
            else:
                content += f"\nTELEGRAM_CHAT_ID={chat_id}\n"
            ENV_PATH.write_text(content, encoding="utf-8")
            os.environ["TELEGRAM_CHAT_ID"] = str(chat_id)
            print(f"[Info] TELEGRAM_CHAT_ID={chat_id} otomatis disimpan ke .env")
        except Exception as exc:
            print(f"[Warning] Gagal menyimpan TELEGRAM_CHAT_ID: {exc}")


def register_bot_commands(tg_base: str) -> None:
    """Daftarkan menu tombol command di aplikasi Telegram."""
    commands = [
        {"command": "status", "description": "Ringkasan kondisi daun, sensor, & histori semprot"},
        {"command": "semprot_air", "description": "Semprot air secara manual (2 detik)"},
        {"command": "semprot_pestisida", "description": "Semprot pestisida secara manual (2 detik)"},
        {"command": "cek_daun", "description": "Lihat deteksi gambar daun terakhir di database"},
        {"command": "cek_tanah", "description": "Lihat data terakhir sensor Soil Moisture"},
        {"command": "cek_suhu", "description": "Lihat data terakhir sensor DHT22"},
        {"command": "histori", "description": "Lihat waktu terakhir air & pestisida disemprot"},
        {"command": "model", "description": "Pilih model AI untuk analisis foto daun"},
    ]
    try:
        _tg_post(tg_base, "setMyCommands", {"commands": commands}, timeout=TG_TIMEOUT)
    except Exception as exc:
        print(f"[Warning] Gagal mendaftarkan menu command: {_sanitize_error(exc)}")


def send_telegram_message(tg_base: str, chat_id: int | str, text: str, reply_markup: dict | None = None) -> None:
    """Kirim pesan ke Telegram dengan fallback tanpa parse_mode hanya jika Markdown ditolak (HTTP 400)."""
    clean_text = text.replace("**", "*")
    payload: dict = {
        "chat_id": chat_id,
        "text": clean_text,
        "parse_mode": "Markdown",
    }
    if reply_markup is not None:
        payload["reply_markup"] = reply_markup

    res = _tg_post(tg_base, "sendMessage", payload, timeout=TG_TIMEOUT)
    if res.status_code == 400:
        payload.pop("parse_mode", None)
        payload["text"] = clean_text.replace("*", "").replace("`", "")
        _tg_post(tg_base, "sendMessage", payload, timeout=TG_TIMEOUT)


def send_typing_action(tg_base: str, chat_id: int | str) -> None:
    """Kirim indikator 'mengetik...' secara non-blocking agar user tahu bot langsung merespons."""
    _fire_and_forget(
        _tg_post,
        tg_base,
        "sendChatAction",
        {"chat_id": chat_id, "action": "typing"},
        (5, 8),
        label="sendChatAction",
    )


def normalize_command(text: str) -> str:
    # Buang suffix @nama_bot (mis. "/status@chili_vision_bot" di grup) dan argumen setelah command
    lower = re.sub(r"^(/\w+)@\w+", r"\1", text.lower().strip())
    mapping = {
        "/cek_daun": "cek daun",
        "/cek_tanah": "cek tanah",
        "/cek_suhu": "cek suhu",
        "/histori": "histori",
        "/start": "status",
        "/status": "status",
    }
    return mapping.get(lower, text)


def get_selected_model_id() -> str:
    """Ambil model yang dipilih dari API Laravel (default yolov8n-chili-finetune)."""
    try:
        res = LARAVEL_HTTP.get(f"{LARAVEL_API_URL}/telegram/model", timeout=LARAVEL_FAST_TIMEOUT)
        if res.ok:
            return res.json().get("selected_model_id", "yolov8n-chili-finetune")
    except Exception as exc:
        print(f"[Warning] Gagal mengambil model terpilih: {exc}")
    return "yolov8n-chili-finetune"


def build_model_inline_keyboard(models_list: list[dict]) -> dict | None:
    """Bangun inline keyboard Telegram dari daftar model API Laravel."""
    keyboard = []
    for model in models_list:
        if not model.get("available"):
            continue
        mark = "✅ " if model.get("selected") else ""
        keyboard.append([{"text": f"{mark}{model['name']}", "callback_data": f"select_model:{model['id']}"}])
    return {"inline_keyboard": keyboard} if keyboard else None


def send_model_menu(tg_base: str, chat_id: int | str) -> None:
    """Tampilkan daftar model sebagai tombol pilihan di Telegram."""
    try:
        res = LARAVEL_HTTP.get(f"{LARAVEL_API_URL}/telegram/model", timeout=LARAVEL_FAST_TIMEOUT)
        data = res.json()
    except Exception as exc:
        send_telegram_message(tg_base, chat_id, f"⚠️ Gagal mengambil daftar model: {exc}")
        return

    reply_markup = build_model_inline_keyboard(data.get("models", []))
    if not reply_markup:
        send_telegram_message(tg_base, chat_id, "⚠️ Belum ada model yang tersedia.")
        return

    send_telegram_message(
        tg_base,
        chat_id,
        "🤖 Pilih model AI untuk analisis foto daun:",
        reply_markup=reply_markup,
    )


def handle_model_selection(tg_base: str, cb_id: str, chat_id: int | str, message_id: int | None, model_id: str) -> None:
    """Simpan pilihan model ke API Laravel lalu beri konfirmasi secara paralel."""
    try:
        res = LARAVEL_HTTP.post(
            f"{LARAVEL_API_URL}/telegram/model",
            json={"model_id": model_id},
            timeout=LARAVEL_FAST_TIMEOUT,
        )
        payload = res.json()
        message = payload.get("message", "Gagal mengganti model.")
        if cb_id:
            _fire_and_forget(
                _tg_post,
                tg_base,
                "answerCallbackQuery",
                {"callback_query_id": cb_id, "text": message},
                TG_TIMEOUT,
                label="answerCallbackQuery",
            )
        if res.ok and message_id:
            _fire_and_forget(
                _tg_post,
                tg_base,
                "editMessageReplyMarkup",
                {"chat_id": chat_id, "message_id": message_id, "reply_markup": {"inline_keyboard": []}},
                TG_TIMEOUT,
                label="editMessageReplyMarkup",
            )
        send_telegram_message(tg_base, chat_id, ("✅ " if res.ok else "⚠️ ") + message)
    except Exception as exc:
        print(f"[Error] Gagal memilih model: {_sanitize_error(exc)}")


def handle_callback_query(tg_base: str, callback_query: dict) -> None:
    """Proses tombol konfirmasi Inline Keyboard (Ya / Tidak Semprot Pestisida) secara paralel."""
    cb_id = callback_query.get("id")
    data = callback_query.get("data", "")
    msg = callback_query.get("message", {})
    chat_id = msg.get("chat", {}).get("id")
    message_id = msg.get("message_id")

    if not chat_id:
        return

    save_chat_id_to_env(chat_id)

    if data.startswith("select_model:"):
        handle_model_selection(tg_base, cb_id, chat_id, message_id, data.split(":", 1)[1])
        return

    if data == "confirm_pesticide_yes":
        command_text = "ya"
        toast_text = "Konfirmasi diterima! Menyemprotkan pestisida..."
    elif data == "confirm_pesticide_no":
        command_text = "tidak"
        toast_text = "Penyemprotan pestisida dibatalkan."
    else:
        return

    # Jalankan toast konfirmasi & hapus tombol inline secara paralel agar tidak menunda request ke Laravel
    if cb_id:
        _fire_and_forget(
            _tg_post,
            tg_base,
            "answerCallbackQuery",
            {"callback_query_id": cb_id, "text": toast_text},
            TG_TIMEOUT,
            label="answerCallbackQuery",
        )
    if message_id:
        _fire_and_forget(
            _tg_post,
            tg_base,
            "editMessageReplyMarkup",
            {"chat_id": chat_id, "message_id": message_id, "reply_markup": {"inline_keyboard": []}},
            TG_TIMEOUT,
            label="editMessageReplyMarkup",
        )

    try:
        api_res = LARAVEL_HTTP.post(
            f"{LARAVEL_API_URL}/chatbot/message",
            json={"message": command_text, "source": "telegram"},
            timeout=LARAVEL_CHAT_TIMEOUT,
        )
        reply_text = toast_text
        if api_res.ok:
            payload = api_res.json()
            reply_text = payload.get("bot_reply", {}).get("message", reply_text)

        send_telegram_message(tg_base, chat_id, reply_text)
    except Exception as exc:
        print(f"[Error] Gagal memproses callback query Telegram: {_sanitize_error(exc)}")
        try:
            send_telegram_message(tg_base, chat_id, "⚠️ Server Laravel sedang lambat/tidak merespons, silakan coba lagi.")
        except Exception:
            pass


def handle_photo_message(tg_base: str, chat_id: int | str, file_id: str, filename: str = "telegram_leaf.jpg") -> None:
    """Jika user mengirim foto daun cabai di Telegram, unduh & teruskan ke API Gambar Daun Laravel."""
    try:
        # Kirim notifikasi proses & ambil model terpilih paralel saat foto sedang diunduh dari Telegram
        _fire_and_forget(
            _tg_post,
            tg_base,
            "sendMessage",
            {"chat_id": chat_id, "text": "🔍 Menganalisis foto daun cabai dengan AI..."},
            TG_TIMEOUT,
            label="photoAck",
        )
        model_future = BG_EXECUTOR.submit(get_selected_model_id)

        file_info = _tg_get(tg_base, "getFile", params={"file_id": file_id}, timeout=TG_TIMEOUT).json()
        file_path = file_info["result"]["file_path"]
        img_bytes = TG_HTTP.get(
            f"https://api.telegram.org/file/bot{TELEGRAM_BOT_TOKEN}/{file_path}",
            timeout=TG_DOWNLOAD_TIMEOUT,
        ).content

        selected_model = model_future.result(timeout=15)
        api_res = LARAVEL_HTTP.post(
            f"{LARAVEL_API_URL}/leaf-image",
            params={"model_id": selected_model, "threshold": "0.25"},
            files={"file": (filename, img_bytes, "image/jpeg")},
            timeout=LARAVEL_PHOTO_TIMEOUT,
        )
        if api_res.ok:
            data = api_res.json()
            primary = data.get("primary_detection") or data.get("classification")
            db_msg = data.get("database_message", "")
            if not primary:
                reply = f"🍃 Tidak ada objek daun yang terdeteksi di atas threshold.\n• Status DB: {db_msg}"
                send_telegram_message(tg_base, chat_id, reply)
            # Jika objek terdeteksi, ChiliVisionApiController::predictAndStoreLeaf
            # sudah otomatis mengirim pesan hasil / tombol konfirmasi yang identik ke Website Chatbot & Telegram.
        else:
            send_telegram_message(tg_base, chat_id, "⚠️ Gagal menganalisis gambar daun di server Laravel.")
    except Exception as exc:
        print(f"[Error] Gagal memproses foto Telegram: {_sanitize_error(exc)}")
        try:
            send_telegram_message(tg_base, chat_id, "⚠️ Gagal memproses foto daun. Silakan coba kirim ulang.")
        except Exception:
            pass


def process_text_message(tg_base: str, chat_id: int | str, raw_text: str, bot_username: str) -> None:
    """Teruskan pesan teks/command ke Laravel lalu balas ke Telegram (dijalankan di worker thread)."""
    cleaned = raw_text.strip().lower().split("@")[0].strip()
    if cleaned in {"/model", "model", "pilih model", "ganti model", "daftar model", "cek model"}:
        send_model_menu(tg_base, chat_id)
        return

    text = normalize_command(raw_text)
    print(f"[Telegram @{bot_username} | Chat {chat_id}] Pesan: {raw_text}")
    send_typing_action(tg_base, chat_id)

    reply_text = "Gagal memproses perintah di server Laravel."
    reply_markup: dict | None = None
    try:
        api_res = LARAVEL_HTTP.post(
            f"{LARAVEL_API_URL}/chatbot/message",
            json={"message": text, "source": "telegram"},
            timeout=LARAVEL_CHAT_TIMEOUT,
        )
        if api_res.ok:
            payload = api_res.json()
            bot_reply = payload.get("bot_reply", {})
            reply_text = bot_reply.get("message", reply_text)
            if bot_reply.get("intent") == "select_model_menu":
                models_list = (bot_reply.get("metadata_json") or {}).get("models", [])
                reply_markup = build_model_inline_keyboard(models_list)
    except Exception as exc:
        print(f"[Error] Laravel tidak merespons: {exc}")
        reply_text = "⚠️ Server Laravel tidak merespons, coba lagi sesaat lagi."

    try:
        send_telegram_message(tg_base, chat_id, reply_text, reply_markup=reply_markup)
    except Exception as exc:
        print(f"[Error] Gagal membalas ke Telegram: {_sanitize_error(exc)}")


def process_update(tg_base: str, item: dict, bot_username: str) -> None:
    """Proses satu update Telegram; semua error ditangkap agar tidak mengganggu update lain."""
    try:
        if "callback_query" in item:
            handle_callback_query(tg_base, item["callback_query"])
            return

        msg = item.get("message") or item.get("edited_message") or {}
        chat_id = msg.get("chat", {}).get("id")
        if not chat_id:
            return

        save_chat_id_to_env(chat_id)

        if "photo" in msg and msg["photo"]:
            handle_photo_message(tg_base, chat_id, msg["photo"][-1]["file_id"], "telegram_leaf.jpg")
            return

        doc = msg.get("document") or {}
        if isinstance(doc, dict) and str(doc.get("mime_type", "")).startswith("image/") and doc.get("file_id"):
            doc_name = str(doc.get("file_name") or "telegram_leaf.jpg")
            if not doc_name.lower().startswith("telegram_"):
                doc_name = f"telegram_{doc_name}"
            handle_photo_message(tg_base, chat_id, doc["file_id"], doc_name)
            return

        raw_text = (msg.get("text") or "").strip()
        if raw_text:
            process_text_message(tg_base, chat_id, raw_text, bot_username)
    except Exception as exc:
        print(f"[Error] Gagal memproses update {item.get('update_id')}: {_sanitize_error(exc)}")


def main() -> None:
    global POLL_HTTP
    if not TELEGRAM_BOT_TOKEN:
        print("ERROR: TELEGRAM_BOT_TOKEN belum diisi di file .env!")
        return

    tg_base = f"https://api.telegram.org/bot{TELEGRAM_BOT_TOKEN}"

    bot_username = "chili_vision_bot"
    while True:
        try:
            # Gunakan TG_HTTP untuk getMe agar koneksi TLS worker langsung hangat sejak awal
            me = _tg_get(tg_base, "getMe", timeout=(8, 15)).json()
            bot_username = me.get("result", {}).get("username", bot_username)
            POLL_HTTP.get(f"{tg_base}/deleteWebhook", timeout=(8, 15))
            break
        except Exception as exc:
            _rotate_telegram_fallback_ip()
            print(f"[Warning] Menunggu koneksi ke Telegram: {_sanitize_error(exc)}")
            time.sleep(2)

    print(f"Telegram Bot @{bot_username} aktif! Terhubung ke {LARAVEL_API_URL}")
    _fire_and_forget(register_bot_commands, tg_base, label="setMyCommands")

    stop_event = threading.Event()
    _start_telegram_keepalive_warmer(tg_base, stop_event)

    last_update_id = 0
    consecutive_net_errors = 0
    consecutive_read_timeouts = 0
    # Worker thread: pesan lambat (foto/AI) tidak menghambat command lain, dan callback tombol tetap cepat
    executor = ThreadPoolExecutor(max_workers=8)

    while True:
        try:
            res = POLL_HTTP.get(
                f"{tg_base}/getUpdates",
                params={
                    "offset": last_update_id + 1,
                    "timeout": POLL_LONG_TIMEOUT,
                    "allowed_updates": '["message","edited_message","callback_query"]',
                },
                timeout=POLL_HTTP_TIMEOUT,
            )
            if consecutive_net_errors >= 3:
                print("[Info] Koneksi ke Telegram kembali normal.")
            consecutive_net_errors = 0
            consecutive_read_timeouts = 0

            data = res.json()
            if not data.get("ok"):
                err_code = data.get("error_code")
                desc = data.get("description", "Unknown Telegram API error")
                print(f"[Warning] Telegram getUpdates error {err_code}: {desc}")
                time.sleep(2)
                continue
            for item in data.get("result", []):
                last_update_id = max(last_update_id, item["update_id"])
                executor.submit(process_update, tg_base, item, bot_username)
        except KeyboardInterrupt:
            print("\nTelegram Bot dihentikan.")
            stop_event.set()
            executor.shutdown(wait=False, cancel_futures=True)
            BG_EXECUTOR.shutdown(wait=False, cancel_futures=True)
            break
        except requests.exceptions.ReadTimeout:
            # Jika soket idle terputus oleh NAT/Hotspot saat long-polling, langsung lanjut tanpa sleep
            consecutive_read_timeouts += 1
            if consecutive_read_timeouts >= 2:
                try:
                    POLL_HTTP.close()
                except Exception:
                    pass
                POLL_HTTP = create_http_session(connect_retries=0, backoff_factor=0.0, trust_env=_HAS_PROXY_ENV)
                consecutive_read_timeouts = 0
        except Exception as exc:
            consecutive_net_errors += 1
            consecutive_read_timeouts = 0
            if isinstance(exc, requests.exceptions.ConnectTimeout):
                _rotate_telegram_fallback_ip()
            try:
                POLL_HTTP.close()
            except Exception:
                pass
            POLL_HTTP = create_http_session(connect_retries=0, backoff_factor=0.0, trust_env=_HAS_PROXY_ENV)
            if consecutive_net_errors == 3 or consecutive_net_errors % 10 == 0:
                print(f"[Warning] Gangguan jaringan ke Telegram ({consecutive_net_errors}x): {_sanitize_error(exc)}")
            time.sleep(min(3.0, 0.5 * consecutive_net_errors))


if __name__ == "__main__":
    main()
