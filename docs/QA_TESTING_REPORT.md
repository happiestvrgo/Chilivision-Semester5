# Laporan Quality Assurance & Pengujian Otomatis ChiliVision (`qa-testing`)

Dokumen ini mencatat hasil pengujian otomatis **PHPUnit**, koleksi pengujian **REST API Postman**, serta verifikasi kualitas integrasi model AI (**YOLOv8n**, **Hybrid YOLOv8n + Residual CNN**, dan **Residual CNN 5-Channel**) pada sistem **ChiliVision**.

---

## 1. Ringkasan Eksekusi PHPUnit Terbaru

- **Perintah:** `php artisan test` (SQLite `:memory:`, PHP `8.4.0`, PHPUnit `12.5.43`)
- **Status:** **PASSED (100%)**
- **Total Pengujian:** **`46` test case** (`46` lulus, `0` gagal)
- **Total Assertions:** **`394` assertions**
- **Durasi Eksekusi:** **`4,43` detik**

---

## 2. Matriks Cakupan Pengujian Otomatis (`tests/`)

| File Pengujian | Jumlah Test | Fokus Verifikasi | Status |
| :--- | :---: | :--- | :---: |
| [`tests/Feature/HybridModelAndApiQualityTest.php`](../tests/Feature/HybridModelAndApiQualityTest.php) | 8 | Health check 3 model ONNX, metadata `/api/models`, pemilihan model Hybrid lewat bahasa natural chatbot, kontrak JSON `/api/dashboard/state`, validasi negatif `422`/`404` (`/api/spray/manual`, `/api/leaf-image`, `/api/reports/export`), dan alias sensor `DHT22` | PASS |
| [`tests/Feature/TelegramModelSelectionTest.php`](../tests/Feature/TelegramModelSelectionTest.php) | 7 | Default model aktif `yolov8n-chili-finetune` (Hybrid), switch 3 model (`yolov8n-chili`, `yolov8n-chili-finetune`, `cnn-5ch-chili`), penolakan model invalid (`404`/`422`), menu model chatbot, dan filter kelas `bukan_daun` | PASS |
| [`tests/Feature/HardwareAndReportsTest.php`](../tests/Feature/HardwareAndReportsTest.php) | 7 | Heartbeat ESP32 (online/offline), proteksi preview browser agar tidak memalsukan status online, scheduler pestisida, analitik & ekspor CSV, cooldown penyiraman tanah kering, perubahan ambang batas air via chatbot, dan status penyakit daun di `/api/esp32/poll` | PASS |
| [`tests/Feature/ArchitectureAndPerformanceTest.php`](../tests/Feature/ArchitectureAndPerformanceTest.php) | 5 | Resolusi DI service & controller, FastAPI warm worker vs fallback CLI + circuit breaker, inferensi `/api/leaf-image` lewat FastAPI, dan spesifikasi `/api` | PASS |
| [`tests/Feature/GeminiChatbotTest.php`](../tests/Feature/GeminiChatbotTest.php) | 4 | Integrasi Gemini AI dengan konteks sensor, pemicuan aksi jadwal pestisida & semprot air, bypass deterministik untuk perintah cepat, dan fallback lokal saat rate-limit/error | PASS |
| [`tests/Feature/PesticideScheduleChatTest.php`](../tests/Feature/PesticideScheduleChatTest.php) | 4 | Perubahan interval jadwal pestisida (hari/jam/bahasa Indonesia), target waktu spesifik dari Gemini, parser fallback, dan validasi tanggal lampau | PASS |
| [`tests/Feature/DiseaseNameNormalizationTest.php`](../tests/Feature/DiseaseNameNormalizationTest.php) | 3 | Normalisasi label penyakit (`snake_case` → nama Indonesia konsisten) di API, database, chatbot, dashboard, dan ekspor CSV | PASS |
| [`tests/Feature/MultiLeafAndPotDeduplicationTest.php`](../tests/Feature/MultiLeafAndPotDeduplicationTest.php) | 3 | Prioritas daun sakit dibanding daun sehat pada multi-daun, penyimpanan 2 pot berbeda, dan anti-duplikasi frame webcam kembar | PASS |
| [`tests/Feature/ChatbotPhotoDisplayTest.php`](../tests/Feature/ChatbotPhotoDisplayTest.php) | 2 | Tampilan foto Telegram/HP di chatbot dengan URL gambar dan penanganan foto tanpa objek terdeteksi | PASS |
| [`tests/Feature/ExampleTest.php`](../tests/Feature/ExampleTest.php) & [`tests/Unit/ExampleTest.php`](../tests/Unit/ExampleTest.php) | 3 | Smoke test halaman web utama (`/`), halaman dokumentasi `/api`, dan unit test dasar | PASS |

---

## 3. Pengujian Endpoint REST API (Postman)

Koleksi uji endpoint berada di [`postman/Chili-Vision.postman_collection.json`](../postman/Chili-Vision.postman_collection.json) (**21 request** dilengkapi *test script* `pm.test(...)`):

- **Health & Model AI:** `GET /api/health`, `GET /api/models`, `POST /api/telegram/model` (`yolov8n-chili-finetune`), `GET /api/dashboard/state`
- **Deteksi Daun:** `GET /api/leaf-image`, `POST /api/leaf-image?model_id=yolov8n-chili-finetune&threshold=0.25`
- **Telemetri Sensor:** `POST/GET /api/sensor/soil-moisture`, `POST/GET /api/sensor/dht22`
- **Penyemprotan & Histori:** `GET/POST /api/spray/pesticide/history`, `GET/POST /api/spray/water/history`, `POST /api/spray/manual` (`water` & `pesticide`)
- **Chatbot, ESP32 & Laporan:** `POST /api/chatbot/message`, `GET /api/esp32/poll`, `GET /api/hardware/esp32-status`, `GET /api/reports/export/leaf`

---

## 4. Verifikasi Kualitas Model AI pada Pipeline Produksi

| Model ONNX | File Aktif (`models/`) | Metrik Evaluasi Riil | Status QA |
| :--- | :--- | :--- | :---: |
| **YOLOv8n Robust** | `yolov8n_chili.onnx` | Test mAP@50 `97,64%` \| Precision `94,90%` \| Recall `93,07%` | Terverifikasi |
| **Residual CNN 5-Channel (7 Kelas)** | `cnn_5ch_7kelas_hard_negative.onnx` | Test Acc `96,93%` \| Macro F1 `95,48%` \| `bukan_daun` Prec `100%` | Terverifikasi |
| **Hybrid YOLOv8n + Residual CNN** | `yolov8n_chili_finetune.onnx` + `cnn_5ch_7kelas_hard_negative.onnx` | CNN Acc on YOLO Crops `97,77%` \| E2E F1 `87,08%` \| `274,95 ms/img` | Terverifikasi |

---

## 5. Cara Menjalankan Ulang Pengujian

```powershell
# 1. Jalankan seluruh 46 test PHPUnit (menggunakan SQLite :memory:)
php artisan test

# 2. Jalankan khusus suite QA terbaru (Hybrid Model & API Quality)
php artisan test --filter=HybridModelAndApiQualityTest

# 3. Verifikasi syntax Python untuk skrip evaluasi End-to-End
python -m py_compile src/evaluate_end_to_end.py
```
