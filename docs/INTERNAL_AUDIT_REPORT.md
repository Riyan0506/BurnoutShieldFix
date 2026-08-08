# INTERNAL AUDIT REPORT - BurnoutShield
## Reverse Engineering Documentation

---

## 1. SISTEM OVERVIEW

**Project Name:** BurnoutShield  
**Tech Stack:** Laravel 10 + Filament 3 + Python ML Engine  
**Purpose:** AI-Powered Employee Burnout Prediction System

---

## 2. AKTOR (ACTORS)

### 2.1 Admin
- **Deskripsi:** Pengguna dengan role 'admin' yang memiliki akses penuh ke panel Filament
- **Akses:** `/admin/*`
- ** Kemampuan:**
  - Mengelola User (CRUD)
  - Mengelola Demographic Data
  - Melihat Burnout Alerts
  - Melihat Burnout History
  - Dashboard monitoring

### 2.2 Employee (User)
- **Deskripsi:** Pengguna dengan role 'employee' yang menggunakan aplikasi untuk prediksi burnout
- **Akses:** `/user/*`
- **Kemampuan:**
  - Registrasi dan Login
  - Melengkapi Profile (Demographic Data)
  - Membuat Assessment
  - Melihat Prediction Results
  - Mengelola Recommendations
  - Mengintegrasikan Google Calendar
  - Bilingual Support (EN/ID)

---

## 3. MENU & HALAMAN

### 3.1 Admin Panel (Filament)

#### Dashboard (`/admin`)
- AdminStatsWidget - statistik keseluruhan
- RiskDistributionWidget - distribusi risiko
- BurnoutAlertsWidget - peringatan burnout

#### User Management (Navigation Group)
- **Users** (`/admin/users`)
  - List Users
  - Create User
  - Edit User
- **Demographic Data** (`/admin/demographic-data`)
  - List Demographics
  - Create Demographic
  - Edit Demographic
  - View Demographic Detail (SlideOver)

#### Monitoring (Navigation Group)
- **Burnout Alerts** (`/admin/burnout-alerts`)
  - List semua prediksi burnout
  - Filter by Risk Level
  - Filter by Employee
  - Filter by Date
  - Navigation Badge untuk Severe Count
- **Burnout History** (`/admin/burnout-history`)
  - View per-employee assessment history
  - Expandable accordion untuk detail prediksi
  - View assessment data
  - View prediction results
  - View recommendations

#### Hidden Resources (ShouldRegisterNavigation = false)
- AssessmentResource (`/admin/assessments`)
- PredictionResource (`/admin/predictions`)
- RecommendationResource (`/admin/recommendations`)

### 3.2 User Panel

#### Landing Page (`/`)
- Hero section
- Feature showcase
- Risk level explanation
- How to use guide
- Footer dengan contact

#### Authentication
- **Login** (`/login`)
  - Email & Password
  - Remember me
  - Forgot password link
- **Register** (`/register`)
  - Name, Email, Password
  - Auto-create DemographicData
  - Email verification required
- **Forgot Password** (`/forgot-password`)
- **Reset Password** (`/reset-password/{token}`)
- **Email Verification** (`/email/verify`)

#### User Dashboard (`/user/dashboard`)
- Profile completeness warning
- Stat cards (Total Assessments, Risk Level, Avg Burnout, Last Assessment)
- Charts (Burnout Trend, Risk Distribution)
- Upcoming Routine widget
- Latest Recommendations widget
- Action buttons
- ML Engine status indicator

#### Profile Management
- **View Profile** (`/user/profile`)
- **Edit Profile** (`/user/profile/edit`)
  - Account Information
  - Change Password
  - Demographic Data (13 fields)
  - Currency converter for salary

#### Assessment
- **Create Assessment** (`/user/assessments/create`)
  - Section 1: Demographic info (readonly, from profile)
  - Section 2: Work Data
  - Section 3: Wellness & Lifestyle
  - Section 4: Psychological Indicators (PHQ-9, GAD-7, Stress Score)
- **Assessment History** (`/user/assessments/history`)
  - List semua assessment user
  - Pagination

#### Prediction Results
- **View Prediction** (`/user/predictions/{id}`)
  - Risk level display
  - Burnout probability
  - Risk probabilities chart
  - Feature importance
  - AI recommendations
  - Assessment details
  - Calendar sync buttons

#### Google Calendar Integration
- **Calendar Index** (`/user/calendar`)
  - Connect/Disconnect Google Calendar
  - Recommendation list
  - Sync recommendations to calendar
  - Mark as completed
  - View upcoming events

---

## 4. ROUTES

### 4.1 Public Routes
```
GET  /                           → Landing page
GET  /language/{locale}          → Language switch (EN/ID)
GET  /admin/login               → Redirect to /login
```

### 4.2 Guest Routes
```
GET    /login                   → Show login form
POST   /login                   → Authenticate user
GET    /register                → Show register form
POST   /register                → Create new user
GET    /forgot-password         → Show forgot password form
POST   /forgot-password         → Send reset link
GET    /reset-password/{token}  → Show reset form
POST   /reset-password          → Reset password
```

### 4.3 Authenticated Routes
```
GET    /email/verify            → Show verification notice
GET    /email/verify/{id}/{hash} → Verify email
POST   /email/resend            → Resend verification
POST   /logout                  → Logout user
```

### 4.4 User Routes (prefix: /user, middleware: auth, verified)
```
GET    /dashboard               → User dashboard
GET    /profile                → View profile
GET    /profile/edit           → Edit profile form
PUT    /profile                → Update profile
GET    /assessments/create     → Create assessment form
POST   /assessments            → Submit assessment
GET    /assessments/history    → View assessment history
GET    /predictions/{id}       → View prediction result
GET    /calendar               → Calendar index
GET    /calendar/connect        → Initiate Google OAuth
GET    /calendar/callback       → OAuth callback (no middleware)
POST   /calendar/sync           → Sync recommendation
DELETE /calendar/disconnect     → Disconnect calendar
POST   /calendar/complete       → Mark event completed
```

---

## 5. MODEL RELATIONSHIPS

### 5.1 Entity Relationship

```
User (1) ────── (1) DemographicData
  │
  ├────── (N) Assessment
  │           │
  │           └────── (1) PredictionResult
  │                        │
  │                        └────── (N) Recommendation
  │                                     │
  │                                     ├────── (N) CalendarEvent
  │                                     │
  │                                     └────── (1) CalendarEvent (single)
  │
  ├────── (1) CalendarToken
  │
  └────── (N) CalendarEvent
```

### 5.2 Model Details

#### User
```
- id, name, email, password, role, is_active
- email_verified_at
- Relations:
  - demographic() → HasOne DemographicData
  - assessments() → HasMany Assessment
  - predictions() → HasMany PredictionResult
  - recommendations() → HasMany Recommendation
  - calendarToken() → HasOne CalendarToken
  - calendarEvents() → HasMany CalendarEvent
```

#### DemographicData
```
- id, user_id, age, gender, country, job_role, seniority_level
- experience_years, years_at_company, company_size, industry
- work_mode, salary_usd, team_size, therapy_access
- Relation: belongsTo User
```

#### Assessment
```
- id, user_id
- Work: work_hours_per_week, meetings_per_day, vacation_days_taken
- Deadline: deadline_pressure_score, autonomy_score
- Wellness: job_satisfaction, manager_support, work_life_balance
- Lifestyle: sleep_hours, physical_activity_days, social_support_score
- Mental: uses_therapy, seeks_mental_health_support
- Career: job_change_intention, ai_tools_daily
- Psychological: stress_score, phq9_score, gad7_score
- Legacy: overtime_hours, deadlines_missed, screen_time_hours, caffeine_intake, has_therapy, seeks_professional_help
- Relations:
  - user() → BelongsTo User
  - prediction() → HasOne PredictionResult
```

#### PredictionResult
```
- id, assessment_id, user_id
- risk_level (Low/Moderate/High/Severe)
- burnout_probability (float 0-100)
- model_used
- probabilities (JSON array)
- feature_importance (JSON array)
- top_risk_factors (JSON array)
- Relations:
  - assessment() → BelongsTo Assessment
  - user() → BelongsTo User
  - recommendations() → HasMany Recommendation
```

#### Recommendation
```
- id, prediction_id, user_id
- title, title_id (cached translation)
- description, description_id (cached translation)
- category (sleep/exercise/work/mental/social/nutrition/general)
- priority (high/medium/low)
- is_completed (boolean)
- gemini_context
- Relations:
  - prediction() → BelongsTo PredictionResult
  - user() → BelongsTo User
  - calendarEvents() → HasMany CalendarEvent
  - calendarEvent() → HasOne CalendarEvent
```

#### CalendarEvent
```
- id, user_id, recommendation_id, google_event_id
- title, description
- event_date
- status (synced/pending/completed/failed)
- Relations:
  - user() → BelongsTo User
  - recommendation() → BelongsTo Recommendation
```

#### CalendarToken
```
- id, user_id
- access_token, refresh_token
- expires_at, scope
- Relations:
  - user() → BelongsTo User
```

#### ModelPerformance
```
- id, model_name
- accuracy, precision_score, recall_score, f1_score, roc_auc
- balancing_method
- is_best
```

---

## 6. SERVICES

### 6.1 MLPredictionService
```
- predict(Assessment, User) → PredictionResult
  - Calls Python ML Engine at http://127.0.0.1:8001/predict
  - Builds 33-feature payload
  - Returns risk_level, burnout_probability, probabilities, feature_importance
- getModelPerformance() → array
- isHealthy() → boolean
- fallbackPredict() → array (rule-based fallback)
```

### 6.2 GeminiService
```
- generateRecommendations(PredictionResult, User) → array of Recommendation
  - Calls Google Gemini API
  - Generates 6 personalized recommendations
  - Categories: sleep, exercise, work, mental, social, nutrition
  - Priority based on risk level
- fallbackRecommendations() → array (predefined recommendations)
```

### 6.3 GoogleCalendarService
```
- isConfigured() → boolean
- getAuthUrl(User) → string (OAuth URL)
- exchangeCode(code, User) → CalendarToken
- refreshToken(CalendarToken) → CalendarToken
- syncRecommendation(Recommendation, User, Carbon) → CalendarEvent
- disconnect(User) → void
- decodeState(string) → array
```

### 6.4 TranslationService
```
- translate(text, targetLocale, sourceLocale) → string
  - Uses Gemini API
  - Caches translations for 30 days
- translateMany(array) → array
- isAvailable() → boolean
```

---

## 7. API ENDPOINTS

### 7.1 ML Engine API (Python - Port 8001)
```
GET  /health              → Health check
GET  /model/info          → Model information
GET  /model/performance   → Performance metrics
POST /predict             → Run prediction (33 features)
POST /retrain             → Trigger retraining
```

### 7.2 Laravel API
```
GET  /api/user            → Get authenticated user (Sanctum)
```

### 7.3 Google Calendar API (External)
```
POST https://oauth2.googleapis.com/token         → Token exchange
POST https://oauth2.googleapis.com/token         → Token refresh
POST https://oauth2.googleapis.com/revoke       → Revoke token
GET  https://www.googleapis.com/calendar/v3/*   → Calendar operations
```

### 7.4 Gemini API (External)
```
POST https://generativelanguage.googleapis.com/v1beta/models/{model}:generateContent
```

---

## 8. MIDDLEWARE

### 8.1 Custom Middleware
```
EnsureProfileCompleted
  - Blocks access if demographic profile incomplete
  - Checks 13 required fields
  - Redirects to profile.edit if incomplete
```

### 8.2 Built-in Middleware
```
auth                 → Require authentication
verified             → Require email verification
guest                → Only for guests
web                  → Web session middleware
csrf                 → CSRF protection
throttle             → Rate limiting
```

---

## 9. INTEGRATIONS

### 9.1 Google Calendar Integration
- OAuth 2.0 authentication
- Read/Write calendar events
- Automatic token refresh
- Color-coded events by priority

### 9.2 Google Gemini AI
- Text generation for recommendations
- Translation service
- Dynamic content personalization

### 9.3 Python ML Engine
- Logistic Regression model
- 33 features
- REST API communication
- Fallback mechanism

---

## 10. DATABASE

### 10.1 Tables
```
- users                    (id, name, email, password, role, is_active, email_verified_at)
- personal_access_tokens    (Laravel Sanctum)
- password_reset_tokens     (Laravel built-in)
- sessions                  (Laravel session driver)
- failed_jobs               (Laravel queue)
- jobs                      (Laravel queue)
- demographic_data          (user demographics - 13 ML features)
- assessments               (assessment responses - 20+ ML features)
- prediction_results         (prediction outputs)
- recommendations           (AI-generated recommendations)
- calendar_events           (synced calendar events)
- calendar_tokens           (Google OAuth tokens)
- model_performances        (ML model metrics)
```

---

## 11. ML PIPELINE

### 11.1 Features (33 total)

#### From DemographicData (13):
1. age
2. gender (categorical)
3. country (categorical)
4. job_role (categorical)
5. seniority_level (categorical)
6. years_experience
7. years_at_company
8. company_size (categorical)
9. industry (categorical)
10. work_mode (categorical)
11. salary_usd
12. team_size
13. therapy_access

#### From Assessment (20):
14. stress_score
15. phq9_score
16. gad7_score
17. phq9_category (derived)
18. gad7_category (derived)
19. work_hours_per_week
20. meetings_per_day
21. job_change_intention
22. vacation_days_taken
23. seeks_mental_health_support
24. exercise_days_per_week
25. social_support_score
26. manager_support_score
27. deadline_pressure_score
28. ai_tools_daily
29. autonomy_score
30. uses_therapy
31. job_satisfaction_score
32. work_life_balance_score
33. sleep_hours_per_night

### 11.2 Risk Levels
- Low (0-30%)
- Moderate (30-50%)
- High (50-70%)
- Severe (70-100%)

### 11.3 Model
- Algorithm: Logistic Regression
- Location: ml-engine/models/logistic_regression_model.pkl
- Scaler: ml-engine/models/scaler.pkl
- Encoders: ml-engine/models/label_encoder.pkl

---

## 12. AUTHENTICATION & AUTHORIZATION

### 12.1 Authentication Flow
1. User registers → creates User + DemographicData
2. System sends verification email
3. User verifies email
4. User logs in
5. If admin → redirect to /admin
6. If employee → redirect to /user/dashboard

### 12.2 Authorization Rules
- Admin can access Filament panel
- Employee cannot access /admin/*
- Employee must complete profile before assessment
- Employee can only view own predictions

### 12.3 Role-Based Access
- **Admin:** role = 'admin'
- **Employee:** role = 'employee'

---

## 13. LOCALIZATION

### 13.1 Supported Languages
- English (en) - default
- Indonesian (id)

### 13.2 Translation Coverage
- Landing page
- User dashboard
- Assessment forms
- Prediction results
- Admin panel
- Notifications
- Error messages

### 13.3 Translation Strategy
- Static translations in lang/id.json
- Dynamic translations via Gemini API (cached)
- Recommendation translations cached in database

---

## 14. BACKGROUND PROCESSES

### 14.1 Queue Jobs
- Email sending (verification, password reset)
- (Configured but not extensively used)

### 14.2 Scheduled Tasks
- (Not heavily utilized in current implementation)

---

## 15. WIDGETS (Filament)

### 15.1 AdminStatsWidget
- Total Employees
- Total Assessments
- Total Predictions
- Severe + High Risk count
- Average Burnout Probability
- Risk Distribution

### 15.2 RiskDistributionWidget
- Doughnut chart
- Color-coded by risk level

### 15.3 BurnoutAlertsWidget
- List of high-risk predictions
- Badge count

---

## 16. KEY BUSINESS RULES

1. User MUST complete 13 demographic fields before creating assessment
2. Assessment generates 33 features (13 from profile + 20 from form)
3. Prediction always generates 6 recommendations
4. Recommendations can be synced to Google Calendar
5. Calendar events can be marked as completed
6. Profile must be verified via email
7. Admin role can only be set manually in database

---

## 17. DEPENDENCIES

### 17.1 PHP Dependencies (composer.json)
- laravel/framework
- filament/filament
- laravel/sanctum
- etc.

### 17.2 Python Dependencies (ml-engine/requirements.txt)
- numpy
- scikit-learn
- pandas
- joblib

---

## 18. CONFIGURATION

### 18.1 Environment Variables
```
# App
APP_URL

# Database
DB_*

# Mail
MAIL_*

# Google Calendar
GOOGLE_CLIENT_ID
GOOGLE_CLIENT_SECRET
GOOGLE_REDIRECT_URI

# ML Engine
ML_ENGINE_URL
ML_ENGINE_API_KEY

# Gemini AI
GEMINI_API_KEY
GEMINI_MODEL
```

### 18.2 Service Config (config/services.php)
- google: OAuth credentials
- ml: ML engine URL and API key
- gemini: API key and model

---

## 19. NAVIGATION STRUCTURE

### 19.1 Admin Navigation (Filament)
```
├── Dashboard (/)
├── Monitoring (group)
│   ├── Burnout Alerts (/burnout-alerts)
│   └── Burnout History (/burnout-history)
└── User Management (group)
    ├── Users (/users)
    └── Demographic Data (/demographic-data)
```

### 19.2 User Navigation (Sidebar)
```
├── Dashboard (/dashboard)
├── New Assessment (/assessments/create)
├── History (/assessments/history)
├── Google Calendar (/calendar)
└── Account (group)
    ├── Profile (/profile)
    └── Logout (POST /logout)
```

---

## 20. AUDIT FINDINGS

### 20.1 Strengths
- Clean separation between Admin and User panels
- Comprehensive ML pipeline with 33 features
- Good error handling and fallback mechanisms
- Bilingual support
- Integration dengan Google Calendar dan Gemini AI
- Professional UI dengan Tailwind CSS

### 20.2 Architecture Notes
- Laravel dengan Filament untuk admin panel
- Standalone Python ML Engine
- RESTful API communication
- Proper use of Eloquent relationships
- Good use of Service layer pattern

### 20.3 Potential Issues to Note
- Assessment form should have better client-side validation
- ML engine needs to be running separately
- Google Calendar integration requires OAuth setup
- Email verification requires mail configuration

---

*Audit completed on: August 6, 2026*  
*Auditor: Claude (AI Assistant)*
