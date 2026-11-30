"""
Evaluasi Pipeline End-to-End (Berantai) 100% ONNX Runtime:
YOLOv8n ONNX -> Crop + GrabCut + CLAHE + Canny (5-Channel) -> Residual CNN ONNX

Contoh pemakaian:
    python src/evaluate_end_to_end.py --test-dir Datasetfix_local/test
    python src/evaluate_end_to_end.py --test-zip ../Datasett/Chili_Leaf_Disease_Detection_Clean.zip
"""

from __future__ import annotations

import argparse
import json
import time
import zipfile
from pathlib import Path

import cv2
import matplotlib.pyplot as plt
import numpy as np
import onnxruntime as ort
from sklearn.metrics import accuracy_score, classification_report, confusion_matrix, f1_score

PROJECT_ROOT = Path(__file__).resolve().parent.parent
DEFAULT_YOLO_ONNX = PROJECT_ROOT / "models" / "yolov8n_chili.onnx"
DEFAULT_CNN_ONNX = PROJECT_ROOT / "models" / "cnn_5ch_7kelas_hard_negative.onnx"
DEFAULT_OUT_DIR = PROJECT_ROOT / "notebooks" / "evaluation"

IMG_SIZE_YOLO = 640
IMG_SIZE_CNN = 128
IMG_EXTS = {".jpg", ".jpeg", ".png", ".bmp", ".webp"}

YOLO_CLASSES = [
    "bercak_bakteri",
    "bercak_cercospora",
    "bercak_putih",
    "daun_sehat",
    "defisiensi_nutrisi",
    "virus_keriting",
]
CNN_CLASSES = YOLO_CLASSES + ["bukan_daun"]
NON_LEAF_ID = 6

K_OPEN = cv2.getStructuringElement(cv2.MORPH_ELLIPSE, (5, 5))
K_CLOSE = cv2.getStructuringElement(cv2.MORPH_ELLIPSE, (7, 7))
CLAHE = cv2.createCLAHE(clipLimit=2.0, tileGridSize=(8, 8))
CANNY_LOW, CANNY_HIGH = 50, 150


def letterbox(img_bgr: np.ndarray, new_shape: int = IMG_SIZE_YOLO, color=(114, 114, 114)):
    """Resize menjaga rasio aspek + padding abu-abu (114) sesuai standar YOLOv8."""
    h, w = img_bgr.shape[:2]
    r = min(new_shape / h, new_shape / w)
    new_w, new_h = int(round(w * r)), int(round(h * r))
    dw, dh = (new_shape - new_w) / 2.0, (new_shape - new_h) / 2.0

    resized = cv2.resize(img_bgr, (new_w, new_h), interpolation=cv2.INTER_LINEAR) if (w, h) != (new_w, new_h) else img_bgr
    top, bottom = int(round(dh - 0.1)), int(round(dh + 0.1))
    left, right = int(round(dw - 0.1)), int(round(dw + 0.1))
    padded = cv2.copyMakeBorder(resized, top, bottom, left, right, cv2.BORDER_CONSTANT, value=color)
    return padded, r, (dw, dh)


def segment_single_leaf(full_rgb: np.ndarray, bbox_norm=None, out_size: int = IMG_SIZE_CNN):
    h, w = full_rgb.shape[:2]
    if bbox_norm is not None:
        xc, yc, bw, bh = bbox_norm
        pad_w, pad_h = bw * 0.08, bh * 0.08
        x1 = max(0, int((xc - bw / 2 - pad_w) * w))
        y1 = max(0, int((yc - bh / 2 - pad_h) * h))
        x2 = min(w, int((xc + bw / 2 + pad_w) * w))
        y2 = min(h, int((yc + bh / 2 + pad_h) * h))
        crop = full_rgb[y1:y2, x1:x2]
        if crop.size == 0:
            crop = full_rgb
    else:
        crop = full_rgb

    crop_res = cv2.resize(crop, (out_size, out_size), interpolation=cv2.INTER_AREA)

    mask = np.full((out_size, out_size), cv2.GC_PR_BGD, dtype=np.uint8)
    mask[:8, :8] = cv2.GC_BGD
    mask[:8, -8:] = cv2.GC_BGD
    mask[-8:, :8] = cv2.GC_BGD
    mask[-8:, -8:] = cv2.GC_BGD
    m1, m2 = int(out_size * 0.15), int(out_size * 0.85)
    mask[m1:m2, m1:m2] = cv2.GC_PR_FGD
    c1, c2 = int(out_size * 0.35), int(out_size * 0.65)
    mask[c1:c2, c1:c2] = cv2.GC_FGD

    bgd = np.zeros((1, 65), np.float64)
    fgd = np.zeros((1, 65), np.float64)
    try:
        cv2.grabCut(crop_res, mask, None, bgd, fgd, 3, cv2.GC_INIT_WITH_MASK)
        leaf_mask = np.where((mask == cv2.GC_BGD) | (mask == cv2.GC_PR_BGD), 0, 255).astype(np.uint8)
        leaf_mask = cv2.morphologyEx(leaf_mask, cv2.MORPH_OPEN, K_OPEN)
        leaf_mask = cv2.morphologyEx(leaf_mask, cv2.MORPH_CLOSE, K_CLOSE)
        contours, _ = cv2.findContours(leaf_mask, cv2.RETR_EXTERNAL, cv2.CHAIN_APPROX_SIMPLE)
        if contours:
            max_area = max(cv2.contourArea(cnt) for cnt in contours)
            clean_mask = np.zeros_like(leaf_mask)
            for cnt in contours:
                if cv2.contourArea(cnt) >= max_area * 0.15:
                    cv2.drawContours(clean_mask, [cnt], -1, 255, thickness=cv2.FILLED)
            leaf_mask = (cv2.GaussianBlur(clean_mask, (5, 5), 0) > 127).astype(np.uint8) * 255
    except Exception:
        leaf_mask = np.full((out_size, out_size), 255, dtype=np.uint8)

    if (leaf_mask > 0).mean() < 0.08:
        leaf_mask = np.full((out_size, out_size), 255, dtype=np.uint8)

    interior_mask = cv2.erode(leaf_mask, K_OPEN, iterations=1)
    seg_rgb = cv2.bitwise_and(crop_res, crop_res, mask=leaf_mask)
    return crop_res, leaf_mask, interior_mask, seg_rgb


def preprocess_leaf(seg_rgb: np.ndarray, leaf_mask: np.ndarray, interior_mask: np.ndarray, crop_res: np.ndarray):
    gray = cv2.cvtColor(crop_res, cv2.COLOR_RGB2GRAY)
    clahe_gray = CLAHE.apply(gray)
    clahe_gray = cv2.bitwise_and(clahe_gray, clahe_gray, mask=leaf_mask)
    canny = cv2.Canny(cv2.GaussianBlur(clahe_gray, (3, 3), 0), CANNY_LOW, CANNY_HIGH)
    canny = cv2.bitwise_and(canny, canny, mask=interior_mask)
    stack = np.dstack([seg_rgb, clahe_gray, canny]).astype(np.uint8)
    return clahe_gray, canny, stack


def box_iou_xywh(b1, b2) -> float:
    x1, y1, w1, h1 = b1
    x2, y2, w2, h2 = b2
    ax1, ay1, ax2, ay2 = x1 - w1 / 2, y1 - h1 / 2, x1 + w1 / 2, y1 + h1 / 2
    bx1, by1, bx2, by2 = x2 - w2 / 2, y2 - h2 / 2, x2 + w2 / 2, y2 + h2 / 2
    ix1, iy1 = max(ax1, bx1), max(ay1, by1)
    ix2, iy2 = min(ax2, bx2), min(ay2, by2)
    inter = max(0.0, ix2 - ix1) * max(0.0, iy2 - iy1)
    union = max(w1 * h1 + w2 * h2 - inter, 1e-9)
    return inter / union


class ChiliDiseaseEndToEndPipeline:
    """Pipeline End-to-End 100% ONNX Runtime (YOLOv8n ONNX + Residual CNN ONNX)."""

    def __init__(self, yolo_onnx: Path, cnn_onnx: Path, providers=None):
        providers = providers or ["CPUExecutionProvider"]
        self.yolo_sess = ort.InferenceSession(str(yolo_onnx), providers=providers)
        self.yolo_input = self.yolo_sess.get_inputs()[0].name
        self.cnn_sess = ort.InferenceSession(str(cnn_onnx), providers=providers)
        self.cnn_input = self.cnn_sess.get_inputs()[0].name
        print(f"[INFO] Pipeline ONNX siap (YOLO: {yolo_onnx.name} | CNN: {cnn_onnx.name})")

    def detect_yolo_onnx(self, img_bgr: np.ndarray, conf_thres: float = 0.60, iou_thres: float = 0.50):
        h0, w0 = img_bgr.shape[:2]
        padded, ratio, (dw, dh) = letterbox(img_bgr, IMG_SIZE_YOLO)
        inp = cv2.cvtColor(padded, cv2.COLOR_BGR2RGB).astype(np.float32) / 255.0
        inp = np.transpose(inp, (2, 0, 1))[None, ...]

        out = self.yolo_sess.run(None, {self.yolo_input: inp})[0]
        preds = out[0].T
        cls_scores = preds[:, 4:]
        cls_ids = np.argmax(cls_scores, axis=1)
        confs = cls_scores[np.arange(len(preds)), cls_ids]

        keep = confs >= conf_thres
        if not np.any(keep):
            return []

        boxes_xywh, confs, cls_ids = preds[keep, :4], confs[keep], cls_ids[keep]
        x1 = np.clip((boxes_xywh[:, 0] - boxes_xywh[:, 2] / 2.0 - dw) / ratio, 0, w0)
        y1 = np.clip((boxes_xywh[:, 1] - boxes_xywh[:, 3] / 2.0 - dh) / ratio, 0, h0)
        x2 = np.clip(x1 + boxes_xywh[:, 2] / ratio, 0, w0)
        y2 = np.clip(y1 + boxes_xywh[:, 3] / ratio, 0, h0)
        bw_px, bh_px = np.maximum(0.0, x2 - x1), np.maximum(0.0, y2 - y1)

        max_wh = 7680.0
        nms_boxes = [
            [float(x1[i] + cls_ids[i] * max_wh), float(y1[i] + cls_ids[i] * max_wh), float(bw_px[i]), float(bh_px[i])]
            for i in range(len(confs))
        ]
        indices = cv2.dnn.NMSBoxes(nms_boxes, confs.tolist(), conf_thres, iou_thres)
        if len(indices) == 0:
            return []

        detections = []
        for idx in np.asarray(indices).flatten():
            bx1, by1, bx2, by2 = float(x1[idx]), float(y1[idx]), float(x2[idx]), float(y2[idx])
            detections.append({
                "bbox_norm": (((bx1 + bx2) / 2.0) / w0, ((by1 + by2) / 2.0) / h0, (bx2 - bx1) / w0, (by2 - by1) / h0),
                "bbox_xyxy": [int(round(bx1)), int(round(by1)), int(round(bx2)), int(round(by2))],
                "yolo_cls_id": int(cls_ids[idx]),
                "yolo_cls_name": YOLO_CLASSES[int(cls_ids[idx])],
                "yolo_conf": float(confs[idx]),
            })
        return detections

    def predict_image(self, img_bgr: np.ndarray, conf: float = 0.60, iou: float = 0.50, return_debug: bool = False):
        img_rgb = cv2.cvtColor(img_bgr, cv2.COLOR_BGR2RGB)
        t0 = time.perf_counter()
        dets = self.detect_yolo_onnx(img_bgr, conf_thres=conf, iou_thres=iou)
        t_yolo = (time.perf_counter() - t0) * 1000.0
        if not dets:
            return [], {"t_yolo_ms": t_yolo, "t_prep_ms": 0.0, "t_cnn_ms": 0.0}

        t1 = time.perf_counter()
        stacks, meta = [], []
        for item in dets:
            xc, yc, bw, bh = item["bbox_norm"]
            if bw < 0.03 or bh < 0.03:
                continue
            crop_res, leaf_mask, interior_mask, seg_rgb = segment_single_leaf(img_rgb, (xc, yc, bw, bh))
            clahe_gray, canny, stack = preprocess_leaf(seg_rgb, leaf_mask, interior_mask, crop_res)
            stacks.append(stack)
            if return_debug:
                item["debug"] = {
                    "crop_res": crop_res,
                    "leaf_mask": leaf_mask,
                    "seg_rgb": seg_rgb,
                    "clahe_gray": clahe_gray,
                    "canny": canny,
                }
            meta.append(item)
        t_prep = (time.perf_counter() - t1) * 1000.0
        if not stacks:
            return [], {"t_yolo_ms": t_yolo, "t_prep_ms": t_prep, "t_cnn_ms": 0.0}

        t2 = time.perf_counter()
        probs = self.cnn_sess.run(None, {self.cnn_input: np.stack(stacks, axis=0).astype(np.float32)})[0]
        t_cnn = (time.perf_counter() - t2) * 1000.0

        outputs = []
        for item, prob in zip(meta, probs):
            cnn_id = int(np.argmax(prob))
            item["cnn_cls_id"] = cnn_id
            item["cnn_cls_name"] = CNN_CLASSES[cnn_id]
            item["cnn_conf"] = float(prob[cnn_id])
            item["is_filtered_non_leaf"] = cnn_id == NON_LEAF_ID
            outputs.append(item)
        return outputs, {"t_yolo_ms": t_yolo, "t_prep_ms": t_prep, "t_cnn_ms": t_cnn}


def iter_test_samples(test_dir: Path | None, test_zip: Path | None):
    if test_dir is not None:
        img_dir = test_dir / "images"
        lbl_dir = test_dir / "labels"
        for img_p in sorted([p for p in img_dir.iterdir() if p.suffix.lower() in IMG_EXTS]):
            lbl_p = lbl_dir / f"{img_p.stem}.txt"
            lbl_txt = lbl_p.read_text(encoding="utf-8", errors="ignore") if lbl_p.exists() else ""
            bgr = cv2.imread(str(img_p))
            if bgr is not None:
                yield img_p.name, bgr, lbl_txt
    elif test_zip is not None:
        with zipfile.ZipFile(test_zip, "r") as zf:
            names = set(zf.namelist())
            test_imgs = sorted([n for n in names if "test/images/" in n and Path(n).suffix.lower() in IMG_EXTS])
            for img_name in test_imgs:
                lbl_name = img_name.replace("images/", "labels/").rsplit(".", 1)[0] + ".txt"
                lbl_txt = zf.read(lbl_name).decode("utf-8", errors="ignore") if lbl_name in names else ""
                bgr = cv2.imdecode(np.frombuffer(zf.read(img_name), np.uint8), cv2.IMREAD_COLOR)
                if bgr is not None:
                    yield img_name, bgr, lbl_txt
    else:
        raise ValueError("Berikan --test-dir atau --test-zip untuk menjalankan evaluasi.")


def run_evaluation(pipeline: ChiliDiseaseEndToEndPipeline, out_dir: Path, test_dir: Path | None, test_zip: Path | None, conf: float = 0.60):
    out_dir.mkdir(parents=True, exist_ok=True)
    y_true_matched, y_pred_cnn_matched, y_pred_yolo_matched = [], [], []
    total_images = total_gt = total_yolo_boxes = total_filtered_non_leaf = 0
    total_fp_yolo_before_cnn = total_fp_after_cnn = 0
    timings = {"yolo": [], "prep": [], "cnn": []}
    sample_visuals = {}

    for _, bgr, lbl_txt in iter_test_samples(test_dir, test_zip):
        total_images += 1
        gt_boxes = []
        for line in lbl_txt.splitlines():
            parts = line.strip().split()
            if len(parts) >= 5:
                cid = int(float(parts[0]))
                xc, yc, bw, bh = map(float, parts[1:5])
                if 0 <= cid < 6 and bw >= 0.03 and bh >= 0.03:
                    gt_boxes.append({"cls": cid, "bbox": (xc, yc, bw, bh), "matched": False})
        total_gt += len(gt_boxes)

        want_dbg = len(sample_visuals) < 3
        preds, tinfo = pipeline.predict_image(bgr, conf=conf, iou=0.50, return_debug=want_dbg)
        timings["yolo"].append(tinfo["t_yolo_ms"])
        timings["prep"].append(tinfo["t_prep_ms"])
        timings["cnn"].append(tinfo["t_cnn_ms"])
        total_yolo_boxes += len(preds)

        for p in sorted(preds, key=lambda d: d["yolo_conf"], reverse=True):
            if p["is_filtered_non_leaf"]:
                total_filtered_non_leaf += 1
            best_iou, best_gt = 0.0, None
            for gt in gt_boxes:
                if gt["matched"]:
                    continue
                iou_val = box_iou_xywh(p["bbox_norm"], gt["bbox"])
                if iou_val > best_iou:
                    best_iou, best_gt = iou_val, gt
            if best_iou >= 0.50 and best_gt is not None:
                best_gt["matched"] = True
                y_true_matched.append(best_gt["cls"])
                y_pred_cnn_matched.append(p["cnn_cls_id"])
                y_pred_yolo_matched.append(p["yolo_cls_id"])
                cname = YOLO_CLASSES[best_gt["cls"]]
                if want_dbg and cname not in sample_visuals and p["cnn_cls_id"] == best_gt["cls"]:
                    sample_visuals[cname] = {"rgb": cv2.cvtColor(bgr, cv2.COLOR_BGR2RGB), "pred": p}
            else:
                total_fp_yolo_before_cnn += 1
                if not p["is_filtered_non_leaf"]:
                    total_fp_after_cnn += 1

    matched_n = len(y_true_matched)
    cnn_on_yolo_acc = accuracy_score(y_true_matched, y_pred_cnn_matched) if matched_n else 0.0
    cnn_on_yolo_f1 = f1_score(y_true_matched, y_pred_cnn_matched, labels=list(range(6)), average="macro", zero_division=0) if matched_n else 0.0
    yolo_cls_acc = accuracy_score(y_true_matched, y_pred_yolo_matched) if matched_n else 0.0
    e2e_tp = sum(1 for yt, yp in zip(y_true_matched, y_pred_cnn_matched) if yt == yp)
    e2e_prec = e2e_tp / max(total_yolo_boxes - total_filtered_non_leaf, 1)
    e2e_rec = e2e_tp / max(total_gt, 1)
    e2e_f1 = 2 * e2e_prec * e2e_rec / max(e2e_prec + e2e_rec, 1e-9)

    metrics = {
        "runtime": "100% ONNX Runtime (YOLOv8n ONNX + Residual CNN ONNX)",
        "conf_threshold": conf,
        "test_images": total_images,
        "total_gt_leaves": total_gt,
        "total_yolo_detections": total_yolo_boxes,
        "matched_boxes_iou50": matched_n,
        "box_recall_yolo": matched_n / max(total_gt, 1),
        "cnn_accuracy_on_yolo_crops": float(cnn_on_yolo_acc),
        "cnn_macro_f1_on_yolo_crops": float(cnn_on_yolo_f1),
        "yolo_cls_accuracy_on_matched": float(yolo_cls_acc),
        "e2e_exact_tp": e2e_tp,
        "e2e_precision": float(e2e_prec),
        "e2e_recall": float(e2e_rec),
        "e2e_f1": float(e2e_f1),
        "filtered_non_leaf_by_cnn": total_filtered_non_leaf,
        "fp_yolo_before_cnn_filter": total_fp_yolo_before_cnn,
        "fp_after_cnn_filter": total_fp_after_cnn,
        "avg_time_yolo_ms": float(np.mean(timings["yolo"])) if timings["yolo"] else 0.0,
        "avg_time_prep_ms": float(np.mean(timings["prep"])) if timings["prep"] else 0.0,
        "avg_time_cnn_ms": float(np.mean(timings["cnn"])) if timings["cnn"] else 0.0,
        "avg_time_total_ms": float(np.mean(timings["yolo"]) + np.mean(timings["prep"]) + np.mean(timings["cnn"])) if timings["yolo"] else 0.0,
    }

    (out_dir / "hasil_evaluasi_end_to_end.json").write_text(json.dumps(metrics, indent=2, ensure_ascii=False), encoding="utf-8")
    print(json.dumps(metrics, indent=2, ensure_ascii=False))
    if matched_n:
        print(classification_report(y_true_matched, y_pred_cnn_matched, labels=list(range(6)), target_names=YOLO_CLASSES, digits=4, zero_division=0))

        cm_6x7 = confusion_matrix(y_true_matched, [c if c < 6 else 6 for c in y_pred_cnn_matched], labels=list(range(7)))[:6, :]
        has_non_leaf_err = cm_6x7[:, 6].sum() > 0
        cols_lbl = CNN_CLASSES if has_non_leaf_err else YOLO_CLASSES
        cm_plot = cm_6x7 if has_non_leaf_err else cm_6x7[:, :6]

        fig, ax = plt.subplots(figsize=(6.8, 5.4), dpi=200)
        im = ax.imshow(cm_plot, cmap="Blues")
        ax.set_xticks(range(len(cols_lbl)))
        ax.set_xticklabels(cols_lbl, rotation=32, ha="right", fontsize=9.5)
        ax.set_yticks(range(6))
        ax.set_yticklabels(YOLO_CLASSES, fontsize=9.5)
        ax.set_xlabel("Prediksi Akhir CNN ONNX (Predicted)", fontweight="bold")
        ax.set_ylabel("Kelas Aktual (True)", fontweight="bold")
        ax.set_title(f"Confusion Matrix End-to-End ONNX ({matched_n} Kotak Cocok)", fontweight="bold", pad=10)
        vmax = cm_plot.max() if cm_plot.size else 1
        for i in range(cm_plot.shape[0]):
            for j in range(cm_plot.shape[1]):
                val = int(cm_plot[i, j])
                ax.text(j, i, str(val), ha="center", va="center", fontweight="bold" if val > 0 else "normal", color="white" if val > vmax * 0.55 else "#0F172A")
        fig.colorbar(im, ax=ax, fraction=0.046, pad=0.04)
        plt.tight_layout()
        fig.savefig(out_dir / "cm_end_to_end_yolo_cnn.png", dpi=200, facecolor="white")
        plt.close(fig)


def parse_args():
    parser = argparse.ArgumentParser(description="Evaluasi End-to-End YOLOv8n ONNX + Residual CNN 5-Channel ONNX.")
    parser.add_argument("--yolo-onnx", type=Path, default=DEFAULT_YOLO_ONNX)
    parser.add_argument("--cnn-onnx", type=Path, default=DEFAULT_CNN_ONNX)
    parser.add_argument("--test-dir", type=Path, default=None, help="Folder test yang berisi subfolder images/ dan labels/")
    parser.add_argument("--test-zip", type=Path, default=None, help="Arsip ZIP dataset YOLOv8 yang memuat test/images/")
    parser.add_argument("--out-dir", type=Path, default=DEFAULT_OUT_DIR)
    parser.add_argument("--conf", type=float, default=0.60)
    return parser.parse_args()


if __name__ == "__main__":
    args = parse_args()
    pipe = ChiliDiseaseEndToEndPipeline(args.yolo_onnx, args.cnn_onnx)
    run_evaluation(pipe, args.out_dir, args.test_dir, args.test_zip, conf=args.conf)
