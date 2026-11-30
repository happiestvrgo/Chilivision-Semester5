# Pelatihan & Evaluasi Model AI ChiliVision (`training-model`)

Folder ini berisi notebook pelatihan gabungan **YOLOv8n Robust** + **Residual CNN 5-Channel (7 Kelas)** beserta seluruh bukti hasil evaluasi riil (grafik kurva training, Confusion Matrix, dan ringkasan metrik JSON).

## File Utama

- [`Training_Gabungan_YOLOv8n_dan_Residual_CNN_ChiliVision.ipynb`](Training_Gabungan_YOLOv8n_dan_Residual_CNN_ChiliVision.ipynb) — Notebook gabungan siap jalankan di **Kaggle GPU T4** dengan seluruh output log, metrik, dan **12 grafik/Confusion Matrix riil** tertanam di dalamnya:
  - **Bagian 1:** Training & Evaluasi YOLOv8n Robust (`640×640`, 6 kelas daun cabai + *synthetic plain-background* + *negative images*)
  - **Bagian 2:** Training & Evaluasi Residual CNN 5-Channel (`128×128×5`: `R_Seg, G_Seg, B_Seg, CLAHE_Gray, Canny_Edge`, 7 kelas termasuk `bukan_daun`)
  - **Bagian 3:** Evaluasi Gabungan End-to-End 100% ONNX Runtime (`YOLOv8n ONNX → GrabCut + 5-Channel → Residual CNN ONNX`)
- [`../src/evaluate_end_to_end.py`](../src/evaluate_end_to_end.py) — Skrip CLI portabel untuk menjalankan ulang evaluasi gabungan End-to-End ONNX Runtime pada folder atau arsip ZIP test set.

---

## Ringkasan Hasil Evaluasi Riil (Test Set)

| Model / Pipeline | Metrik Utama (Test Set) | Data Uji |
| :--- | :--- | :--- |
| **YOLOv8n Robust** | Precision `94,90%` \| Recall `93,07%` \| **mAP@50 `97,64%`** \| mAP@50-95 `86,67%` | 184 gambar test (6 kelas) |
| **Residual CNN 5-Channel (7 Kelas)** | Val Acc `98,81%` \| **Test Acc `96,93%`** \| Macro F1 `95,48%` \| `bukan_daun` Prec `100%` | 293 crop daun + 38 *hard negative* |
| **Gabungan End-to-End (100% ONNX)** | Box Recall `87,84%` \| **CNN Acc on YOLO Crops `97,77%`** \| E2E F1 `87,08%` \| `274,95 ms/img` | 184 gambar test (255 daun GT) |

---

## Panduan Training Ulang di Kaggle

1. Upload [`Training_Gabungan_YOLOv8n_dan_Residual_CNN_ChiliVision.ipynb`](Training_Gabungan_YOLOv8n_dan_Residual_CNN_ChiliVision.ipynb) ke Kaggle Notebook.
2. Tambahkan **2 Dataset** lewat menu **`+ Add Input`**:
   - **Dataset Utama Daun Cabai (Format YOLOv8):** arsip `Chili_Leaf_Disease_Detection_Clean.zip` (`1.846` gambar: `1.293` train, `369` valid, `184` test + `data.yaml`). Nama dataset di Kaggle bebas, notebook otomatis mendeteksi melalui `data.yaml`.
   - **Dataset Background / Hard Negative (`bukan_daun`):** arsip `background_negatives.zip` (`247` gambar) atau `background_negatives_plus_room.zip` (`277` gambar termasuk latar ruangan webcam). Beri nama dataset di Kaggle yang mengandung kata **`background`**, **`neg`**, atau **`bukan`** (contoh: `background-negatives`).
3. Atur **Accelerator → GPU T4** (atau **GPU T4 x2**) dan **Internet → ON**, lalu jalankan **Run All**.
4. Salin output model `.onnx`, `.pt`/`.keras`, dan `.names.json` dari `/kaggle/working/` ke folder `models/` dan `public/models/`.

---

## Visualisasi & Confusion Matrix Riil

### 1. YOLOv8n Robust (Test Set)
![Kurva Training YOLOv8n](evaluation/results_yolo_training.png)
![Confusion Matrix YOLOv8n Test](evaluation/confusion_matrix_yolo_test.png)

### 2. Residual CNN 5-Channel (7 Kelas + `bukan_daun`)
![Segmentasi GrabCut & Preprocessing 5-Channel](evaluation/visualisasi_segmentasi_preprocessing_7kelas.png)
![Kurva Accuracy & Loss CNN](evaluation/kurva_training_cnn_7kelas.png)
![Confusion Matrix CNN 7 Kelas](evaluation/confusion_matrix_cnn_7kelas.png)

### 3. Evaluasi Gabungan End-to-End (100% ONNX Runtime)
![Confusion Matrix End-to-End YOLOv8n + CNN](evaluation/cm_end_to_end_yolo_cnn.png)
![Visualisasi Pipeline End-to-End 5 Tahap](evaluation/visualisasi_end_to_end_yolo_cnn.png)
