"""
BurnoutShield - Production training script (mirrors notebook BurnoutShield_ML_Analysis_DONE_.ipynb)
Bab 3.4 - 3.7: preprocessing, feature selection, Logistic Regression training, export.
This regenerates the exact artifacts used by ml-engine/api.py.
"""
import pandas as pd
import numpy as np
import joblib
import json
import os

from sklearn.linear_model import LogisticRegression
from sklearn.preprocessing import LabelEncoder, StandardScaler
from sklearn.model_selection import train_test_split
from sklearn.metrics import (
    accuracy_score, precision_score, recall_score, f1_score, roc_auc_score,
    confusion_matrix, classification_report
)

DATASET_PATH = os.path.join(os.path.dirname(__file__), 'mental_health_burnout_tech_2026.csv')
OUTPUT_DIR = os.path.join(os.path.dirname(__file__), 'models')
os.makedirs(OUTPUT_DIR, exist_ok=True)

df = pd.read_csv(DATASET_PATH)

# 3.4.1 - candidate features
EXCLUDED_COLUMNS = ['employee_id', 'burnout_score']
TARGET_COLUMN = 'burnout_level'
CANDIDATE_FEATURES = [c for c in df.columns if c not in EXCLUDED_COLUMNS + [TARGET_COLUMN]]
df_features = df[CANDIDATE_FEATURES + [TARGET_COLUMN]].copy()
if df_features.isnull().sum().sum() > 0:
    df_features = df_features.dropna().reset_index(drop=True)
if df_features.duplicated().sum() > 0:
    df_features = df_features.drop_duplicates().reset_index(drop=True)

# 3.4.2 - label encoding categorical features
cat_cols = df_features[CANDIDATE_FEATURES].select_dtypes(include=['object', 'string']).columns.tolist()
label_encoders = {}
df_encoded = df_features.copy()
for col in cat_cols:
    le = LabelEncoder()
    df_encoded[col] = le.fit_transform(df_encoded[col].astype(str))
    label_encoders[col] = le

class_order = ['Low', 'Moderate', 'High', 'Severe']
label_to_idx = {label: i for i, label in enumerate(class_order)}
idx_to_label = {i: label for label, i in label_to_idx.items()}
df_encoded['burnout_enc'] = df_encoded[TARGET_COLUMN].map(label_to_idx)

scaler = StandardScaler()

# 3.4.3/3.4.4 - feature selection: notebook validated that ALL 33 candidate
# features (k=33, BEST_K) gave the highest CV accuracy, so SELECTED_FEATURES
# = all 33 candidate features, ordered by validated Mutual Information ranking.
MI_SCORES_VALIDATED = {'stress_score': 0.5281, 'gad7_score': 0.3153, 'phq9_score': 0.3132, 'phq9_category': 0.2709, 'gad7_category': 0.2502, 'work_hours_per_week': 0.1095, 'meetings_per_day': 0.1015, 'seniority_level': 0.08, 'sleep_hours_per_night': 0.0534, 'job_change_intention': 0.0331, 'vacation_days_taken': 0.0329, 'seeks_mental_health_support': 0.0262, 'exercise_days_per_week': 0.023, 'social_support_score': 0.0205, 'salary_usd': 0.0175, 'manager_support_score': 0.0138, 'deadline_pressure_score': 0.0123, 'ai_tools_daily': 0.005, 'gender': 0.0039, 'autonomy_score': 0.0039, 'work_mode': 0.0037, 'therapy_access': 0.0032, 'uses_therapy': 0.0028, 'job_satisfaction_score': 0.0023, 'country': 0.002, 'industry': 0.0014, 'company_size': 0.001, 'team_size': 0.0008, 'age': 0.0004, 'years_at_company': 0.0, 'job_role': 0.0, 'years_experience': 0.0, 'work_life_balance_score': 0.0}
# Exact validated ranking order from the notebook's official run (BAB 3.4.4),
# used verbatim rather than re-sorted, so tie-breaks on 0.0-score features
# match the notebook exactly.
SELECTED_FEATURES = [
    'stress_score', 'gad7_score', 'phq9_score', 'phq9_category', 'gad7_category',
    'work_hours_per_week', 'meetings_per_day', 'seniority_level', 'sleep_hours_per_night',
    'job_change_intention', 'vacation_days_taken', 'seeks_mental_health_support',
    'exercise_days_per_week', 'social_support_score', 'salary_usd', 'manager_support_score',
    'deadline_pressure_score', 'ai_tools_daily', 'gender', 'autonomy_score', 'work_mode',
    'therapy_access', 'uses_therapy', 'job_satisfaction_score', 'country', 'industry',
    'company_size', 'team_size', 'age', 'years_at_company', 'job_role', 'years_experience',
    'work_life_balance_score',
]
assert set(SELECTED_FEATURES) == set(CANDIDATE_FEATURES)
BEST_K = 33

# 3.5 - train/test split (80:20, stratified)
X = df_encoded[SELECTED_FEATURES].copy()
y = df_encoded['burnout_enc'].copy()
X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.2, random_state=42, stratify=y
)
X_train_sc = scaler.fit_transform(X_train)
X_test_sc = scaler.transform(X_test)

# 3.6 - train Logistic Regression
model = LogisticRegression(max_iter=1000, random_state=42)
model.fit(X_train_sc, y_train)

# 3.7 - evaluate
y_pred = model.predict(X_test_sc)
y_proba = model.predict_proba(X_test_sc)
eval_metrics = {
    'Accuracy': round(accuracy_score(y_test, y_pred), 4),
    'Precision (Macro)': round(precision_score(y_test, y_pred, average='macro', zero_division=0), 4),
    'Recall (Macro)': round(recall_score(y_test, y_pred, average='macro', zero_division=0), 4),
    'F1-Score (Macro)': round(f1_score(y_test, y_pred, average='macro', zero_division=0), 4),
    'F1-Score (Weighted)': round(f1_score(y_test, y_pred, average='weighted', zero_division=0), 4),
    'ROC-AUC (OvR)': round(roc_auc_score(y_test, y_proba, multi_class='ovr', average='macro'), 4),
}
cm = confusion_matrix(y_test, y_pred, labels=[0, 1, 2, 3]).tolist()
report = classification_report(y_test, y_pred, target_names=class_order, zero_division=0, output_dict=True)

print('EVAL METRICS:', eval_metrics)
print('CONFUSION MATRIX:', cm)

# feature contribution (coef_)
coef_matrix = model.coef_
mean_coef = coef_matrix.mean(axis=0)
mean_abs_coef = np.abs(coef_matrix).mean(axis=0)
feature_importance = sorted(
    [{'feature': f, 'coefficient': float(mc), 'abs_coefficient': float(mac)}
     for f, mc, mac in zip(SELECTED_FEATURES, mean_coef, mean_abs_coef)],
    key=lambda r: r['abs_coefficient'], reverse=True
)

# export artifacts
joblib.dump(model, f'{OUTPUT_DIR}/logistic_regression_model.pkl')
joblib.dump(scaler, f'{OUTPUT_DIR}/scaler.pkl')
joblib.dump(label_encoders, f'{OUTPUT_DIR}/label_encoder.pkl')
joblib.dump(SELECTED_FEATURES, f'{OUTPUT_DIR}/selected_features.pkl')

with open(f'{OUTPUT_DIR}/label_mapping.json', 'w') as f:
    json.dump({'label_to_idx': label_to_idx, 'idx_to_label': idx_to_label, 'class_order': class_order}, f, indent=2)

metadata = {
    'model': 'Logistic Regression',
    'feature_selection': 'SelectKBest (mutual_info_classif)',
    'best_k': BEST_K,
    'selected_features': SELECTED_FEATURES,
    'categorical_features': cat_cols,
    'excluded_columns': EXCLUDED_COLUMNS,
    'classes': class_order,
    'balancing_applied': False,
    'test_metrics': eval_metrics,
    'confusion_matrix': cm,
    'classification_report': report,
    'feature_importance': feature_importance,
}
with open(f'{OUTPUT_DIR}/metrics.json', 'w') as f:
    json.dump(metadata, f, indent=2)

print('DONE. Artifacts in', OUTPUT_DIR)
print('Categorical cols:', cat_cols)
print('Selected features order:', SELECTED_FEATURES)

# Also dump category classes for PHP-side dropdown generation
cat_classes = {col: label_encoders[col].classes_.tolist() for col in cat_cols}
with open(f'{OUTPUT_DIR}/category_classes.json', 'w') as f:
    json.dump(cat_classes, f, indent=2)
print('Category classes:', cat_classes)
