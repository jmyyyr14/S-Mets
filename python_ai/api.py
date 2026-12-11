from fastapi import FastAPI
from pydantic import BaseModel
from datetime import datetime, timedelta

app = FastAPI()

# struktur data dari Laravel
class Alat(BaseModel):
    umur_hari: int
    frekuensi_pakai: int
    jumlah_rusak: int
    hari_sejak_maintenance: int
    kondisi_persen: int


@app.get("/")
def home():
    return {"status": "AI server MaintenanceProject hidup bro"}


@app.post("/predict")
def predict(alat: Alat):

    # skor risiko kerusakan
    skor = (
        alat.umur_hari * 0.3 +
        alat.frekuensi_pakai * 15 +
        alat.jumlah_rusak * 40 +
        alat.hari_sejak_maintenance * 0.5 +
        (100 - alat.kondisi_persen) * 5
    )

    skor = int(skor)

    # menentukan interval maintenance
    if skor > 600:
        interval = 7
    elif skor > 350:
        interval = 14
    else:
        interval = 30

    tanggal = datetime.now() + timedelta(days=interval)

    return {
        "interval_hari": interval,
        "tanggal_saran": tanggal.strftime("%Y-%m-%d"),
        "skor_ai": skor
    }