"""
BurnoutShield ML Engine — HTTP Server
Model: Logistic Regression (33 fitur, hasil BurnoutShield_ML_Analysis_DONE_.ipynb)
Run: python api.py
Port: 8001
"""
import json
import os
import sys
import warnings
from typing import Optional

warnings.filterwarnings("ignore")

try:
    from http.server import HTTPServer, BaseHTTPRequestHandler
    import urllib.parse
    import joblib
    import numpy as np
except ImportError as e:
    print(f"Missing package: {e}")
    sys.exit(1)

# ─── Load Models ───────────────────────────────────────────
MODEL_DIR = os.path.join(os.path.dirname(__file__), "models")

print("Loading ML models...")
model            = joblib.load(os.path.join(MODEL_DIR, "logistic_regression_model.pkl"))
scaler           = joblib.load(os.path.join(MODEL_DIR, "scaler.pkl"))
label_encoders   = joblib.load(os.path.join(MODEL_DIR, "label_encoder.pkl"))  # dict: {col: LabelEncoder}
SELECTED_FEATURES = joblib.load(os.path.join(MODEL_DIR, "selected_features.pkl"))  # ordered list, len 33

with open(os.path.join(MODEL_DIR, "metrics.json")) as f:
    metrics_data = json.load(f)

with open(os.path.join(MODEL_DIR, "label_mapping.json")) as f:
    label_mapping = json.load(f)

CLASSES = label_mapping["class_order"]  # ['Low', 'Moderate', 'High', 'Severe']
IDX_TO_LABEL = {int(k): v for k, v in label_mapping["idx_to_label"].items()}
CATEGORICAL_FEATURES = metrics_data.get("categorical_features", list(label_encoders.keys()))

print(f"✅ Model loaded: {metrics_data['model']}")
print(f"   Classes: {CLASSES}")
print(f"   Features: {len(SELECTED_FEATURES)}")


# ─── Prediction Logic ──────────────────────────────────────
def predict_burnout(data: dict) -> dict:
    """Main prediction function called from Laravel (MLPredictionService)."""

    # 1. Assemble the raw feature row in the exact order the model expects.
    row = {}
    for feat in SELECTED_FEATURES:
        row[feat] = data.get(feat, 0)

    # 2. Label-encode categorical features using the SAME encoders fit in
    #    the notebook (unseen categories fall back to 0, matching how the
    #    notebook would behave on an out-of-vocabulary value).
    for col in CATEGORICAL_FEATURES:
        if col in row:
            le = label_encoders[col]
            val_str = str(row[col])
            if val_str in le.classes_:
                row[col] = int(le.transform([val_str])[0])
            else:
                row[col] = 0

    # 3. Build the feature vector in model order, then scale with the
    #    notebook's fitted StandardScaler (fit on X_train only).
    X = np.array([[float(row[f]) for f in SELECTED_FEATURES]])
    X_scaled = scaler.transform(X)

    # 4. Predict.
    proba = model.predict_proba(X_scaled)[0]
    pred_idx = int(model.predict(X_scaled)[0])
    risk_label = IDX_TO_LABEL[pred_idx]

    # Probability dict: {class_name: prob%}, in class_order (Low..Severe)
    prob_dict = {}
    for i, cls in enumerate(CLASSES):
        prob_dict[cls] = round(float(proba[i]) * 100, 2)

    # 5. Feature contribution — Logistic Regression uses coef_, not
    #    feature_importances_ (that attribute belongs to tree models like
    #    the old Random Forest and no longer applies here).
    importance = {}
    coef_matrix = model.coef_  # shape (n_classes, n_features)
    mean_abs_coef = np.abs(coef_matrix).mean(axis=0)
    total = float(mean_abs_coef.sum()) or 1.0
    for feat, val in zip(SELECTED_FEATURES, mean_abs_coef):
        importance[feat] = round(float(val) / total, 4)  # normalized share, 0-1
    importance = dict(sorted(importance.items(), key=lambda x: x[1], reverse=True))

    # Composite "burnout probability" combining the risk-bearing classes.
    burnout_prob = (
        prob_dict.get('Severe', 0)
        + prob_dict.get('High', 0) * 0.7
        + prob_dict.get('Moderate', 0) * 0.3
    )

    return {
        "risk_level": risk_label,
        "burnout_probability": round(min(burnout_prob, 100), 2),
        "probabilities": prob_dict,
        "model_used": metrics_data["model"],
        "feature_importance": importance,
        "top_risk_factors": list(importance.keys())[:5] if importance else [],
    }


# ─── Simple HTTP Server (no external deps needed) ──────────
class MLHandler(BaseHTTPRequestHandler):

    def log_message(self, format, *args):
        print(f"[ML API] {self.address_string()} - {format % args}")

    def send_json(self, code: int, data: dict):
        body = json.dumps(data).encode()
        self.send_response(code)
        self.send_header("Content-Type", "application/json")
        self.send_header("Content-Length", len(body))
        self.send_header("Access-Control-Allow-Origin", "*")
        self.send_header("Access-Control-Allow-Methods", "GET, POST, OPTIONS")
        self.send_header("Access-Control-Allow-Headers", "Content-Type, Authorization, X-ML-API-Key")
        self.end_headers()
        self.wfile.write(body)

    def do_OPTIONS(self):
        self.send_response(200)
        self.send_header("Access-Control-Allow-Origin", "*")
        self.send_header("Access-Control-Allow-Methods", "GET, POST, OPTIONS")
        self.send_header("Access-Control-Allow-Headers", "Content-Type, Authorization, X-ML-API-Key")
        self.end_headers()

    def do_GET(self):
        path = self.path.split("?")[0]

        if path == "/health":
            self.send_json(200, {
                "status": "ok",
                "model": metrics_data["model"],
                "classes": CLASSES,
                "features": len(SELECTED_FEATURES),
            })

        elif path == "/model/info":
            self.send_json(200, {
                "model": metrics_data["model"],
                "feature_selection": metrics_data.get("feature_selection"),
                "best_k": metrics_data.get("best_k"),
                "features": SELECTED_FEATURES,
                "classes": CLASSES,
            })

        elif path == "/model/performance":
            self.send_json(200, {
                "model": metrics_data["model"],
                "test_metrics": metrics_data.get("test_metrics", {}),
                "confusion_matrix": metrics_data.get("confusion_matrix", []),
                "feature_importance": metrics_data.get("feature_importance", []),
                "classes": CLASSES,
            })

        else:
            self.send_json(404, {"error": "Not found"})

    def do_POST(self):
        path = self.path.split("?")[0]

        length = int(self.headers.get("Content-Length", 0))
        body = self.rfile.read(length).decode("utf-8")

        try:
            payload = json.loads(body) if body else {}
        except json.JSONDecodeError:
            self.send_json(400, {"error": "Invalid JSON"})
            return

        if path == "/predict":
            try:
                result = predict_burnout(payload)
                self.send_json(200, result)
            except Exception as e:
                self.send_json(500, {"error": str(e)})

        elif path == "/retrain":
            self.send_json(200, {
                "status": "queued",
                "message": "Retraining job queued. Run train.py to regenerate artifacts (not implemented as an async job in dev mode).",
            })

        else:
            self.send_json(404, {"error": "Not found"})


if __name__ == "__main__":
    HOST = "0.0.0.0"
    PORT = int(os.environ.get("ML_PORT", 8001))

    server = HTTPServer((HOST, PORT), MLHandler)
    print(f"\n🚀 BurnoutShield ML API running on http://{HOST}:{PORT}")
    print(f"   GET  /health              — Health check")
    print(f"   GET  /model/info          — Model info")
    print(f"   GET  /model/performance   — Model metrics (Logistic Regression)")
    print(f"   POST /predict             — Predict burnout risk")
    print(f"   POST /retrain             — Trigger retraining")
    print("\nPress Ctrl+C to stop\n")

    try:
        server.serve_forever()
    except KeyboardInterrupt:
        print("\n⛔ Server stopped")
