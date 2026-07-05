"""
Cupid System — FastAPI ML Service
Jalankan: uvicorn main:app --port 8001 --reload
"""

from fastapi import FastAPI, HTTPException
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel, Field
import joblib
import numpy as np
import os

app = FastAPI(
    title="Cupid ML Service",
    description="Machine Learning API untuk prediksi kecocokan pasangan",
    version="1.0.0"
)

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_methods=["*"],
    allow_headers=["*"],
)

MODEL_DIR = os.path.dirname(__file__)

# Load models saat startup
clf_compatible  = None
reg_score       = None
reg_longevity   = None
encoders        = None


@app.on_event("startup")
def load_models():
    global clf_compatible, reg_score, reg_longevity, encoders
    try:
        clf_compatible = joblib.load(os.path.join(MODEL_DIR, 'model_compatible.joblib'))
        reg_score      = joblib.load(os.path.join(MODEL_DIR, 'model_score.joblib'))
        reg_longevity  = joblib.load(os.path.join(MODEL_DIR, 'model_longevity.joblib'))
        encoders       = joblib.load(os.path.join(MODEL_DIR, 'encoders.joblib'))
        print("✅ Semua model berhasil dimuat")
    except FileNotFoundError as e:
        print(f"⚠️  Model belum ada: {e}")
        print("   Jalankan: python train.py")


class PairInput(BaseModel):
    # Person A
    a_age: int = Field(..., ge=18, le=80)
    a_education: int = Field(..., ge=1, le=4)
    a_location: str
    a_career_field: str
    a_career_ambition: float = Field(..., ge=0, le=1)
    a_openness: float = Field(..., ge=0, le=1)
    a_extraversion: float = Field(..., ge=0, le=1)
    a_agreeableness: float = Field(..., ge=0, le=1)
    a_conscientiousness: float = Field(..., ge=0, le=1)
    a_chronotype: float = Field(..., ge=0, le=1)
    a_spontaneity: float = Field(..., ge=0, le=1)
    a_love_language: str
    a_emotional_expressiveness: float = Field(..., ge=0, le=1)

    # Person B
    b_age: int = Field(..., ge=18, le=80)
    b_education: int = Field(..., ge=1, le=4)
    b_location: str
    b_career_field: str
    b_career_ambition: float = Field(..., ge=0, le=1)
    b_openness: float = Field(..., ge=0, le=1)
    b_extraversion: float = Field(..., ge=0, le=1)
    b_agreeableness: float = Field(..., ge=0, le=1)
    b_conscientiousness: float = Field(..., ge=0, le=1)
    b_chronotype: float = Field(..., ge=0, le=1)
    b_spontaneity: float = Field(..., ge=0, le=1)
    b_love_language: str
    b_emotional_expressiveness: float = Field(..., ge=0, le=1)


def encode_value(encoder, value: str) -> int:
    """Encode categorical value, return 0 jika tidak dikenal."""
    try:
        return int(encoder.transform([value])[0])
    except ValueError:
        return 0


@app.get("/")
def root():
    return {"service": "Cupid ML Service", "version": "1.0.0", "status": "running"}


@app.get("/health")
def health():
    models_loaded = all([clf_compatible, reg_score, reg_longevity, encoders])
    return {
        "status": "ok" if models_loaded else "models_not_loaded",
        "models": {
            "compatible":  clf_compatible is not None,
            "score":       reg_score is not None,
            "longevity":   reg_longevity is not None,
            "encoders":    encoders is not None,
        }
    }


@app.post("/predict")
def predict(data: PairInput):
    if not all([clf_compatible, reg_score, reg_longevity, encoders]):
        raise HTTPException(
            status_code=503,
            detail="Model belum dimuat. Jalankan `python train.py` terlebih dahulu."
        )

    # Encode categorical values
    a_loc = encode_value(encoders['a_location'], data.a_location)
    a_car = encode_value(encoders['a_career_field'], data.a_career_field)
    a_ll  = encode_value(encoders['a_love_language'], data.a_love_language)
    b_loc = encode_value(encoders['b_location'], data.b_location)
    b_car = encode_value(encoders['b_career_field'], data.b_career_field)
    b_ll  = encode_value(encoders['b_love_language'], data.b_love_language)

    features = np.array([[
        data.a_age, data.a_education, a_loc, a_car,
        data.a_career_ambition, data.a_openness, data.a_extraversion,
        data.a_agreeableness, data.a_conscientiousness, data.a_chronotype,
        data.a_spontaneity, a_ll, data.a_emotional_expressiveness,
        data.b_age, data.b_education, b_loc, b_car,
        data.b_career_ambition, data.b_openness, data.b_extraversion,
        data.b_agreeableness, data.b_conscientiousness, data.b_chronotype,
        data.b_spontaneity, b_ll, data.b_emotional_expressiveness,
    ]])

    compatible_pred  = bool(clf_compatible.predict(features)[0])
    score_pred       = float(reg_score.predict(features)[0])
    longevity_pred   = int(round(reg_longevity.predict(features)[0]))

    # Clamp score ke 0-100
    score_pred = max(0.0, min(100.0, score_pred))

    return {
        "compatible":         compatible_pred,
        "compatibility_score": round(score_pred, 2),
        "longevity_months":   max(0, longevity_pred),
        "model_info":         "RandomForest (100 trees, max_depth=12) trained on 100K CUPID dataset",
    }
