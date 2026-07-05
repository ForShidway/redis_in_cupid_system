"""
Train script untuk Cupid System ML Models.
Jalankan sekali: python train.py
Menghasilkan model_score.joblib, model_compatible.joblib, model_longevity.joblib
"""

import pandas as pd
import numpy as np
from sklearn.ensemble import RandomForestClassifier, RandomForestRegressor
from sklearn.preprocessing import LabelEncoder
import joblib
import os

DATASET_PATH = os.path.join(os.path.dirname(__file__), '..', 'cupid_algorithm_dataset.csv')
MODEL_DIR = os.path.dirname(__file__)

CATEGORICAL_COLS = ['a_location', 'a_career_field', 'a_love_language',
                    'b_location', 'b_career_field', 'b_love_language']

FEATURE_COLS = [
    'a_age', 'a_education', 'a_location', 'a_career_field',
    'a_career_ambition', 'a_openness', 'a_extraversion',
    'a_agreeableness', 'a_conscientiousness', 'a_chronotype',
    'a_spontaneity', 'a_love_language', 'a_emotional_expressiveness',
    'b_age', 'b_education', 'b_location', 'b_career_field',
    'b_career_ambition', 'b_openness', 'b_extraversion',
    'b_agreeableness', 'b_conscientiousness', 'b_chronotype',
    'b_spontaneity', 'b_love_language', 'b_emotional_expressiveness',
]


def main():
    print("Membaca dataset...")
    df = pd.read_csv(DATASET_PATH)
    print(f"  Total baris: {len(df):,}")

    # Encode categorical
    encoders = {}
    for col in CATEGORICAL_COLS:
        le = LabelEncoder()
        df[col] = le.fit_transform(df[col].astype(str))
        encoders[col] = le

    X = df[FEATURE_COLS].values

    # Target 1: compatible (classifier)
    y_compat = df['compatible'].values

    # Target 2: compatibility_score (regressor)
    y_score = df['compatibility_score'].values

    # Target 3: relationship_longevity_months (regressor)
    y_longevity = df['relationship_longevity_months'].values

    print("Training RandomForestClassifier (compatible)...")
    clf = RandomForestClassifier(n_estimators=100, max_depth=12,
                                  random_state=42, n_jobs=-1, verbose=1)
    clf.fit(X, y_compat)
    joblib.dump(clf, os.path.join(MODEL_DIR, 'model_compatible.joblib'))
    print("  ✅ Disimpan: model_compatible.joblib")

    print("Training RandomForestRegressor (compatibility_score)...")
    reg_score = RandomForestRegressor(n_estimators=100, max_depth=12,
                                       random_state=42, n_jobs=-1, verbose=1)
    reg_score.fit(X, y_score)
    joblib.dump(reg_score, os.path.join(MODEL_DIR, 'model_score.joblib'))
    print("  ✅ Disimpan: model_score.joblib")

    print("Training RandomForestRegressor (longevity)...")
    reg_long = RandomForestRegressor(n_estimators=100, max_depth=12,
                                      random_state=42, n_jobs=-1, verbose=1)
    reg_long.fit(X, y_longevity)
    joblib.dump(reg_long, os.path.join(MODEL_DIR, 'model_longevity.joblib'))
    print("  ✅ Disimpan: model_longevity.joblib")

    # Simpan encoders
    joblib.dump(encoders, os.path.join(MODEL_DIR, 'encoders.joblib'))
    print("  ✅ Disimpan: encoders.joblib")

    print("\n🎉 Training selesai! Jalankan: uvicorn main:app --port 8001 --reload")


if __name__ == '__main__':
    main()
