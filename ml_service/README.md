# ML Service

## ⚠️ PENTING: Wajib Aktifkan Virtual Environment (venv) Sebelum Menjalankan Apapun!

Semua package (pandas, scikit-learn, fastapi, dll) hanya terinstall di dalam `venv` Python 3.12.
Jika tidak mengaktifkan venv, akan muncul error `ModuleNotFoundError`.

---

## 🚀 Cara Menjalankan (Setiap Buka Terminal Baru)

### Langkah 1 — Aktifkan venv
```powershell
.\venv\Scripts\activate
```

Pastikan prompt berubah menjadi:
```
(venv) D:\shidiq\topik_khusus\redis_in_cupid-system\ml_service>
```

---

### Langkah 2 — Jalankan training model (hanya sekali / jika model belum ada)
```powershell
python train.py
```

Perintah ini akan membuat file `model_compatible.joblib` yang dibutuhkan oleh server.

---

### Langkah 3 — Jalankan server FastAPI
```powershell
uvicorn main:app --reload
```

Server akan berjalan di: **http://127.0.0.1:8000**

---

## 📋 Ringkasan Perintah Lengkap

```powershell
# 1. Aktifkan venv
.\venv\Scripts\activate

# 2. (Jika model belum ada) Train model
python train.py

# 3. Jalankan server
uvicorn main:app --reload
```

---

## 📦 Package yang Terinstall

| Package | Versi |
|---------|-------|
| fastapi | 0.115.5 |
| uvicorn | 0.32.0 |
| scikit-learn | 1.6.1 |
| pandas | 2.2.3 |
| joblib | 1.4.2 |
| numpy | 2.2.0 |

> **Catatan:** venv menggunakan **Python 3.12** karena scikit-learn belum mendukung Python 3.14.

---

## ❌ Error Umum

### `ModuleNotFoundError: No module named 'pandas'`
**Penyebab:** venv belum diaktifkan.  
**Solusi:** Jalankan `.\venv\Scripts\activate` terlebih dahulu.

### `Model belum ada: model_compatible.joblib`
**Penyebab:** Model belum dilatih.  
**Solusi:** Jalankan `python train.py` (pastikan venv aktif).
