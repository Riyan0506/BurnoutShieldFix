# PROMPTS UNTUK PEMBUATAN DIAGRAM SISTEM BURNOUTSHIELD

Dokumen ini berisi kumpulan prompts yang dapat digunakan untuk membuat diagram-diagram pada sistem BurnoutShield. Setiap prompt mencakup deskripsi detail, komponen yang harus ada, style guidelines, dan alur logika untuk menghasilkan diagram yang akurat dan konsisten berdasarkan hasil reverse engineering terhadap kode sumber sistem.

---

## DAFTAR DIAGRAM

1. [3.4.2.1 Use Case Diagram](#3421-use-case-diagram)
2. [3.4.2.2.1 Activity Diagram Admin](#34221-activity-diagram-admin)
3. [3.4.2.2.2 Activity Diagram User](#34222-activity-diagram-user)
4. [3.4.2.3 Class Diagram](#3423-class-diagram)
5. [3.4.2.4.1 Struktur Navigasi Admin](#34241-struktur-navigasi-admin)
6. [3.4.2.4.2 Struktur Navigasi User](#34242-struktur-navigasi-user)

---

## 3.4.2.1 USE CASE DIAGRAM

### Prompt Utama

```
Buatlah Use Case Diagram untuk sistem informasi prediksi burnout bernama BurnoutShield.
Sistem ini berbasis website dengan dua actor utama: Admin dan User (karyawan).
Use Case Diagram harus menunjukkan interaksi antara actor dengan sistem secara komprehensif.

### Aktor yang Terlibat:
1. Admin
   - Hak akses: login ke panel Filament, melihat dashboard, melihat burnout alerts,
     melihat burnout history, mengelola data user, mengelola data demografis

2. User (Karyawan)
   - Hak akses: registrasi, login, verifikasi email, lengkapi profil demografis,
     buat assessment burnout, lihat hasil prediksi, lihat rekomendasi AI,
     lihat riwayat assessment, integrasi Google Calendar, lihat profil, edit profil

### Use Cases yang Harus Ditampilkan (26 use cases dalam 8 kelompok):

#### A. Authentication (5 use cases):
1. Register Account
2. Login
3. Verify Email
4. Reset Password
5. Forgot Password

#### B. Profile Management (3 use cases):
6. View Profile
7. Edit Profile
8. Complete Demographics

#### C. Assessment (3 use cases):
9. Create Assessment
10. Submit Assessment Data
11. View Assessment History

#### D. Prediction (3 use cases):
12. Run ML Prediction
13. View Prediction Results
14. View Risk Factors

#### E. Recommendations (2 use cases):
15. Generate AI Recommendations
16. View Recommendations

#### F. Calendar Integration (4 use cases):
17. Connect Google Calendar
18. Sync to Calendar
19. Mark Event Completed
20. Disconnect Calendar

#### G. Admin Management (5 use cases):
21. Manage Users
22. Manage Demographics
23. View Dashboard
24. View Burnout Alerts
25. View Burnout History

#### H. General Features (2 use cases):
26. Switch Language
27. View Dashboard Stats

### INCLUDE dan EXTEND Relationships (CRITICAL - WAJIB IKUTI PERSIS):

INCLUDE Relationships (dashed arrow dengan label <<include>>):
1. UC7 (Edit Profile) ----<<include>>----> UC6 (View Profile)
   [Alasan: Untuk edit, user harus lihat profil terlebih dahulu]

2. UC12 (Run ML Prediction) ----<<include>>----> UC10 (Submit Assessment Data)
   [Alasan: Prediction memerlukan data assessment yang sudah disubmit]

3. UC15 (Generate AI Recommendations) ----<<include>>----> UC12 (Run ML Prediction)
   [Alasan: Recommendations di-generate setelah prediction selesai]

4. UC16 (View Recommendations) ----<<include>>----> UC15 (Generate AI Recommendations)
   [Alasan: User dapat melihat rekomendasi hanya setelah di-generate]

EXTEND Relationship (dashed arrow dengan label <<extend>>):
1. UC9 (Create Assessment) ----<<extend>>----> UC8 (Complete Demographics)
   [Alasan: Jika profil belum lengkap, redirect ke complete demographics]

### Actor Connections (Wajib):
- Employee connects to: UC1, UC2, UC3, UC4, UC5, UC6, UC7, UC8, UC10, UC12, UC16, UC17, UC18, UC19, UC20, UC25, UC26
- Admin connects to: UC2, UC21, UC22, UC23, UC24, UC25

### External System Connections (dashed lines):
- UC12 connects to Python ML Engine (POST /predict)
- UC15 connects to Google Gemini AI (generateContent)
- UC17, UC18, UC20 connect to Google Calendar System (OAuth 2.0)

### Use Cases yang TIDAK memiliki extend:
- UC10, UC13, UC17, UC18, UC19, UC21, UC22, UC23, UC24, UC25, UC26
- UC11 tidak include UC9 (bukan extension)
- UC14 tidak include UC12 (bukan extension)

### Aturan Boundaries:
- Use Case Diagram harus menunjukkan batas sistem (system boundary)
  dengan kotak yang membungkus semua use cases
- Actor Admin berada di luar sistem boundary (kiri)
- Actor User berada di luar sistem boundary (kanan)
- External Systems (ML Engine, Gemini AI, Google Calendar) di luar boundary (far right)
- Use case groups dikelompokkan secara visual

### Style Guidelines:
- Format: UML Use Case Diagram (OMG UML 2.x compliant)
- Style: Clean, professional, minimalist
- Background: White (#FFFFFF)
- Color: Black and white only, no colors
- Font: Sans-serif (Arial), mudah dibaca
- Include: Garis putus-putus dengan stereotip "<<include>>"
- Extend: Garis putus-putus dengan stereotip "<<extend>>"
- Resolution: High resolution, landscape orientation (16:9)
- Academic thesis quality, suitable for university thesis
```

### Tabel Relasi Use Case Diagram:

| Relasi | Dari | Ke | Tipe | Alasan |
|--------|------|-----|------|--------|
| Include | Edit Profile | View Profile | <<include>> | Edit butuh view |
| Include | Run ML Prediction | Submit Assessment | <<include>> | Prediction butuh data |
| Include | Generate AI Recs | Run ML Prediction | <<include>> | Generate setelah predict |
| Include | View Recommendations | Generate AI Recs | <<include>> | View setelah generate |
| Extend | Create Assessment | Complete Demographics | <<extend>> | Redirect jika belum lengkap |

---

## 3.4.2.2.1 ACTIVITY DIAGRAM ADMIN

### Prompt Utama

```
Buatlah Activity Diagram untuk alur kerja Administrator dalam sistem BurnoutShield.
Activity Diagram harus menunjukkan proses yang dilakukan admin dari login hingga
logout dalam mengelola sistem. Gunakan format flowchart yang jelas dan mudah dipahami.

### Swimlanes (Wajib - 2 lanes):
1. Admin (Administrator) - sebelah kiri
2. System (BurnoutShield) - sebelah kanan

### Alur Utama Admin:

1. START: Admin mengakses halaman login panel Filament
2. Admin memasukkan email dan password
3. Sistem memvalidasi kredensial:
   - Jika gagal: Tampilkan pesan error, kembali ke halaman login
   - Jika berhasil: Arahkan ke Dashboard Admin
4. Di Dashboard, Admin dapat memilih menu:
   a. Dashboard (Lihat Statistik)
   b. Monitoring
      - Burnout Alerts
      - Burnout History
   c. User Management
      - Users
      - Demographic Data

### Detail Alur Setiap Menu:

#### A. Dashboard (Lihat Statistik):
- Admin melihat statistik sistem
- Statistik meliputi: jumlah user, jumlah assessment, distribusi burnout,
  rata-rata probabilitas, burnout alert terbaru
- Admin dapat memilih menu lain atau logout

#### B. Monitoring - Burnout Alerts:
- Admin melihat daftar user berisiko tinggi (High & Severe)
- Alert diurutkan berdasarkan severity (Severe paling atas)
- Admin dapat:
  - Cari user berdasarkan nama atau email
  - Lihat Detail User: Pilih user -> Tampilkan detail prediksi terbaru
  - Kembali ke menu utama

#### C. Monitoring - Burnout History:
- Admin melihat riwayat burnout semua user
- Admin dapat:
  - Cari user berdasarkan nama atau email
  - Pilih user -> Tampilkan semua assessment user dalam format accordion
  - Lihat Detail: Pilih record -> Tampilkan detail historis lengkap
  - Kembali ke menu utama

#### D. User Management - Users:
- Admin melihat daftar user dalam tabel
- Admin dapat:
  - Tambah User: Klik New User -> Form tambah user baru -> Simpan -> Sukses
  - Edit User: Pilih user -> Form edit -> Simpan -> Sukses
  - Hapus User: Pilih user -> Konfirmasi hapus -> Hapus -> Sukses
  - Lihat Detail: Pilih user -> Tampilkan detail user
- Admin dapat kembali ke menu utama

#### E. User Management - Demographic Data:
- Admin melihat daftar data demografis dalam tabel
- Admin dapat:
  - Tambah Data: Klik New Demographic Data -> Form tambah -> Simpan -> Sukses
  - Edit Data: Pilih data -> Form edit -> Simpan -> Sukses
  - Hapus Data: Pilih data -> Konfirmasi hapus -> Hapus -> Sukses
  - Lihat Detail: Pilih data -> Tampilkan detail lengkap
- Admin dapat kembali ke menu utama

### Simbol UML yang Digunakan:
- Initial Node: Black filled circle (titik awal)
- Activity: Rounded rectangle (aksi)
- Decision: Diamond (titik keputusan)
- Fork: Thick horizontal line (parallel loading)
- Join: Thick horizontal line (sinkronisasi)
- End Node: Black filled circle with border (titik akhir)
- Swimlane: Kotak horizontal dengan header

### Decision Points (Titik Keputusan):
1. Login berhasil/gagal?
2. Apakah ada Severe Alerts?
3. Pilih menu selanjutnya?
4. Employee memiliki assessment?
5. Kembali ke dashboard atau logout?

### Style Guidelines:
- Format: UML Activity Diagram dengan Swimlanes
- Background: White (#FFFFFF)
- Color: Black and white only
- Layout: Landscape, cukup luas untuk semua alur
- Font: Sans-serif, ukuran konsisten
- Resolution: High resolution, 16:9
```

---

## 3.4.2.2.2 ACTIVITY DIAGRAM USER

### Prompt Utama

```
Buatlah Activity Diagram untuk alur kerja User (Karyawan) dalam sistem BurnoutShield.
Activity Diagram harus menunjukkan proses dari awal mengakses sistem (landing page)
hingga menyelesaikan assessment burnout dan mendapatkan hasil prediksi.
Gunakan format flowchart yang jelas, friendly, dan mudah dipahami.

### Swimlanes (Wajib - 3 lanes):
1. Employee (User) - sebelah kiri
2. System (BurnoutShield) - tengah
3. External Services - sebelah kanan

### Alur Utama User:

1. START: User mengakses Landing Page BurnoutShield
2. User melihat informasi tentang sistem
3. User memilih untuk Login atau Register
4. Jika Register: Lengkapi form registrasi -> Verifikasi Email -> Login
5. Jika Login: Masukkan email & password -> Validasi -> Dashboard
6. Di Dashboard:
   - Jika profil belum lengkap: Arahkan ke Lengkapi Profil
   - Jika profil lengkap: User dapat menggunakan fitur
7. User dapat Buat Assessment, Lihat Riwayat, Kelola Profil, Integrasi Kalender
8. Selesai menggunakan fitur, User Logout

### Detail Alur Setiap Proses:

#### A. Registrasi:
- User mengisi form: nama lengkap, email, password
- Sistem memvalidasi input
- Jika valid: Simpan user -> Buat demographic record kosong -> Kirim email verifikasi
- Jika tidak valid: Tampilkan pesan error -> Kembali ke form
- Setelah registrasi berhasil -> Arahkan ke Verifikasi Email

#### B. Verifikasi Email:
- User membuka email dari sistem
- User mengklik link verifikasi
- Sistem memverifikasi token
- Jika berhasil: Aktifkan akun -> Arahkan ke Login
- Jika gagal: Tampilkan pesan error

#### C. Login:
- User memasukkan email dan password
- Sistem memvalidasi kredensial:
  - Jika gagal: Tampilkan error -> Kembali ke form login
  - Jika berhasil: Cek verifikasi email
    - Jika belum verifikasi: Arahkan ke halaman verifikasi
    - Jika sudah verifikasi: Arahkan ke Dashboard

#### D. Dashboard (Setelah Login Berhasil):
- Sistem menampilkan statistik personal
- Sistem memeriksa kelengkapan profil (13 fields):
  - age, gender, country, job_role, seniority_level, experience_years,
    years_at_company, company_size, industry, work_mode, salary_usd, team_size, therapy_access
  - Jika belum lengkap: Tampilkan notifikasi + indikator dot pada menu Profile
  - Jika lengkap: Tampilkan menu lengkap
- Menu yang tersedia:
  - Buat Assessment Baru
  - Lihat Riwayat Assessment
  - Lihat Detail Prediksi
  - Lihat/Rekomendasi
  - Edit Profil
  - Integrasi Google Calendar

#### E. Buat Assessment:
- User mengakses halaman Buat Assessment
- Pastikan middleware EnsureProfileCompleted passed
- Sistem menampilkan form assessment dengan 4 sections:
  - Section 1: Demographics (readonly, dari profil)
  - Section 2: Work Data (jam kerja, rapat, vacation, deadline, otonomi)
  - Section 3: Wellness & Lifestyle (tidur, olahraga, dukungan sosial, terapi)
  - Section 4: Psychological Indicators (stress score, PHQ-9, GAD-7)
- User menjawab semua pertanyaan
- Sistem menampilkan progress bar
- User submit -> Sistem validasi
- Jika submit valid:
  - Sistem Build 33-feature ML payload
  - Sistem panggil ML Engine API (POST /predict)
  - ML Engine return prediction result
  - Sistem panggil Gemini AI API (generate recommendations)
  - Gemini AI return 6 recommendations
  - Sistem simpan ke database
  - Arahkan ke halaman hasil prediksi
- Jika ML Engine unavailable: Gunakan fallback rule-based prediction

#### F. Lihat Hasil Prediksi:
- Sistem menampilkan hasil prediksi:
  - Kategori Risiko: Low, Moderate, High, Severe
  - Probabilitas burnout (%)
  - Grafik distribusi probabilitas
  - Feature importance / Top risk factors
  - Rekomendasi AI (6 rekomendasi dari Gemini)
- User dapat:
  - Lihat detail rekomendasi
  - Simpan ke Google Calendar
  - Kembali ke Dashboard

#### G. Integrasi Google Calendar:
- User mengakses halaman integrasi
- User dapat:
  - Hubungkan Akun: Redirect ke OAuth consent -> Authorize -> Simpan token
  - Sinkronkan Rekomendasi: Pilih rekomendasi -> Buat event di Calendar
  - Putuskan Koneksi: Konfirmasi -> Hapus token OAuth

### Simbol UML yang Digunakan:
- Initial Node: Black filled circle (titik awal)
- Activity: Rounded rectangle (aksi)
- Decision: Diamond dengan label Yes/No
- Fork/Join: Thick bar (untuk parallel activities)
- End Node: Black filled circle with border (bullseye)
- Swimlane: Kotak horizontal dengan header

### Decision Points (Titik Keputusan):
1. Pilih Login atau Register?
2. Email sudah diverifikasi atau belum?
3. Login berhasil atau gagal?
4. Profil sudah lengkap atau belum?
5. ML Engine available atau tidak?
6. Gemini API berhasil atau gagal?
7. Koneksi Google Calendar berhasil atau gagal?

### Style Guidelines:
- Format: UML Activity Diagram dengan Swimlanes
- Background: White (#FFFFFF)
- Color: Black and white only
- Layout: Landscape, cukup luas untuk semua alur
- Font: Sans-serif, ukuran konsisten
- Resolution: High resolution, 16:9
```

---

## 3.4.2.3 CLASS DIAGRAM

### Prompt Utama

```
Buatlah Class Diagram untuk sistem informasi BurnoutShield.
Class Diagram harus menunjukkan struktur kelas, atribut, method, dan relasi
antar entitas dalam sistem. Gunakan format UML Class Diagram yang standar.

### Kelas-Kelas Utama yang Harus Ada (8 Models):

#### 1. User (Model) - Authenticatable, FilamentUser, MustVerifyEmail
```
Atribut:
- id: bigint (PK)
- name: string
- email: string (unique)
- email_verified_at: timestamp (nullable)
- password: string
- role: enum ['admin', 'employee']
- is_active: boolean
- remember_token: string (nullable)
- created_at: timestamp
- updated_at: timestamp

Method:
+ canAccessPanel(): boolean
+ isAdmin(): boolean
+ hasCalendarConnected(): boolean
+ hasVerifiedEmail(): boolean
+ markEmailAsVerified(): boolean
+ latestPrediction(): PredictionResult
```

#### 2. DemographicData (Model) - belongsTo User
```
Atribut:
- id: bigint (PK)
- user_id: bigint (FK -> users.id)
- age: integer
- gender: string
- country: string
- job_role: string
- seniority_level: string
- experience_years: float
- years_at_company: float
- company_size: string
- industry: string
- work_mode: enum ['Hybrid', 'On-site', 'Remote']
- salary_usd: integer
- team_size: integer
- therapy_access: boolean
- created_at: timestamp
- updated_at: timestamp

Method:
+ toMLArray(): array
```

#### 3. Assessment (Model) - belongsTo User, hasOne PredictionResult
```
Atribut:
- id: bigint (PK)
- user_id: bigint (FK -> users.id)
- work_hours_per_week: float
- meetings_per_day: integer
- vacation_days_taken: float
- deadline_pressure_score: float
- autonomy_score: float
- job_satisfaction: integer
- manager_support: integer
- work_life_balance: integer
- sleep_hours: float
- physical_activity_days: integer
- social_support_score: integer
- uses_therapy: boolean
- seeks_mental_health_support: boolean
- job_change_intention: boolean
- ai_tools_daily: boolean
- stress_score: float
- phq9_score: integer
- gad7_score: integer
- created_at: timestamp
- updated_at: timestamp

Method:
+ toMLArray(DemographicData): array
```

#### 4. PredictionResult (Model) - belongsTo Assessment, belongsTo User, hasMany Recommendation
```
Atribut:
- id: bigint (PK)
- assessment_id: bigint (FK -> assessments.id)
- user_id: bigint (FK -> users.id)
- risk_level: enum ['Low', 'Moderate', 'High', 'Severe']
- burnout_probability: float (0-100)
- model_used: string
- probabilities: JSON
- feature_importance: JSON
- top_risk_factors: JSON
- created_at: timestamp
- updated_at: timestamp

Method:
+ riskColor(): string
```

#### 5. Recommendation (Model) - belongsTo PredictionResult, belongsTo User
```
Atribut:
- id: bigint (PK)
- prediction_id: bigint (FK -> prediction_results.id)
- user_id: bigint (FK -> users.id)
- title: string
- title_id: string (cached translation)
- description: text
- description_id: text (cached translation)
- category: enum ['sleep', 'exercise', 'work', 'mental', 'social', 'nutrition', 'general']
- priority: enum ['high', 'medium', 'low']
- is_completed: boolean
- gemini_context: text (nullable)
- created_at: timestamp
- updated_at: timestamp

Method:
+ categoryIcon(): string
+ completionStatus(): array
+ getTranslatedTitle(): string
+ getTranslatedDescription(): string
```

#### 6. CalendarEvent (Model) - belongsTo User, belongsTo Recommendation
```
Atribut:
- id: bigint (PK)
- user_id: bigint (FK -> users.id)
- recommendation_id: bigint (FK -> recommendations.id)
- google_event_id: string
- title: string
- description: text
- event_date: datetime
- status: enum ['synced', 'pending', 'completed', 'failed']
- created_at: timestamp
- updated_at: timestamp

Method:
+ getTranslatedTitle(): string
+ getTranslatedDescription(): string
```

#### 7. CalendarToken (Model) - belongsTo User
```
Atribut:
- id: bigint (PK)
- user_id: bigint (FK -> users.id, unique)
- access_token: text (encrypted)
- refresh_token: text (encrypted)
- expires_at: datetime
- scope: string
- created_at: timestamp
- updated_at: timestamp

Method:
+ isExpired(): boolean
+ isExpiringSoon(): boolean
```

#### 8. ModelPerformance (Model)
```
Atribut:
- id: bigint (PK)
- model_name: string
- accuracy: float
- precision_score: float
- recall_score: float
- f1_score: float
- roc_auc: float
- balancing_method: string
- is_best: boolean
- created_at: timestamp
- updated_at: timestamp
```

### Service Classes (5 Services):

#### 9. MLPredictionService
```
Atribut:
- baseUrl: string
- apiKey: string

Method:
+ predict(Assessment, User): PredictionResult
+ getModelPerformance(): array
+ isHealthy(): boolean
- fallbackPredict(array): array
```

#### 10. GeminiService
```
Atribut:
- apiKey: string
- model: string
- baseUrl: string

Method:
+ generateRecommendations(PredictionResult, User): array
- buildPrompt(PredictionResult, Assessment, DemographicData, User): string
- parseRecommendations(string, PredictionResult, User): array
- fallbackRecommendations(PredictionResult): array
```

#### 11. GoogleCalendarService
```
Atribut:
- clientId: string
- clientSecret: string
- redirectUri: string
- tokenUrl: string
- calendarUrl: string

Method:
+ isConfigured(): boolean
+ getAuthUrl(User): string
+ decodeState(string): array
+ exchangeCode(string, User): CalendarToken
+ refreshToken(CalendarToken): CalendarToken
+ syncRecommendation(Recommendation, User, Carbon): CalendarEvent
+ disconnect(User): void
```

#### 12. TranslationService
```
Atribut:
- apiKey: string
- model: string
- baseUrl: string

Method:
+ translate(string, string, string): string
+ translateMany(array, string, string): array
- callGeminiTranslate(string, string): string
+ isAvailable(): boolean
```

#### 13. EnsureProfileCompleted (Middleware)
```
Method:
+ handle(Request, Closure): Response
+ isProfileComplete(DemographicData): boolean
```

#### 14. BurnoutFeatures (Helper Class)
```
Constants:
- SELECTED_FEATURES: array (33 fitur)
- CLASS_ORDER: array
- CATEGORICAL_FEATURES: array
- GENDER_OPTIONS: array
- COUNTRY_OPTIONS: array
- JOB_ROLE_OPTIONS: array
- SENIORITY_OPTIONS: array
- COMPANY_SIZE_OPTIONS: array
- INDUSTRY_OPTIONS: array
- WORK_MODE_OPTIONS: array

Method:
+ phq9Category(int): string
+ gad7Category(int): string
+ riskColorKey(string): string
+ riskColorHex(string): string
+ translateRiskLevel(string): string
```

### Relasi (Relationships) - WAJIB IKUTI PERSIS:

1. **User -> DemographicData**: Composition (1..1)
   - Diamond solid (whole-part)
   - FK: demographic_data.user_id
   - Cascade delete

2. **User -> Assessment**: Aggregation (1..N)
   - Diamond hollow
   - FK: assessment.user_id

3. **User -> PredictionResult**: Aggregation (1..N)
   - Diamond hollow
   - FK: prediction_result.user_id

4. **User -> Recommendation**: Aggregation (1..N)
   - Diamond hollow
   - FK: recommendation.user_id

5. **User -> CalendarEvent**: Aggregation (1..N)
   - Diamond hollow
   - FK: calendar_event.user_id

6. **User -> CalendarToken**: Composition (1..1)
   - Diamond solid
   - FK: calendar_token.user_id
   - Cascade delete

7. **Assessment -> PredictionResult**: Composition (1..1)
   - Diamond solid
   - FK: prediction_result.assessment_id

8. **PredictionResult -> Recommendation**: Aggregation (1..N)
   - Diamond hollow
   - FK: recommendation.prediction_id

9. **Recommendation -> CalendarEvent**: Aggregation (0..1)
   - Diamond hollow
   - FK: calendar_event.recommendation_id

10. **Dependency Relationships** (dashed lines with arrow):
    - User ..> BurnoutFeatures
    - Assessment ..> BurnoutFeatures
    - MLPredictionService ..> Assessment
    - MLPredictionService ..> User
    - MLPredictionService ..> PredictionResult
    - GeminiService ..> PredictionResult
    - GeminiService ..> User
    - GeminiService ..> Recommendation
    - GoogleCalendarService ..> User
    - GoogleCalendarService ..> CalendarToken
    - GoogleCalendarService ..> Recommendation
    - GoogleCalendarService ..> CalendarEvent
    - TranslationService ..> Recommendation
    - EnsureProfileCompleted ..> DemographicData

### Style Guidelines:
- Format: UML Class Diagram
- Layout: Grid layout agar rapi
- Visibility: Tampilkan +/- untuk public/private
- Background: White (#FFFFFF)
- Color: Black and white only
- Stereotypes: <<Model>>, <<Service>>, <<Helper>>, <<Middleware>>
- Multiplicity: Tampilkan 1, *, 0..1, 1..N
- Line Style: Solid untuk association/aggregation/composition, dashed untuk dependency
- Resolution: High resolution, landscape, 16:9
```

---

## 3.4.2.4.1 STRUKTUR NAVIGASI ADMIN

### Prompt Utama

```
Buatlah Struktur Navigasi untuk panel Admin sistem BurnoutShield.
Struktur navigasi ini menggunakan format hierarki tree diagram.

### Jenis Navigasi: Hierarki (2 tingkat)

### Root Node:
BurnoutShield Admin Panel

### Navigation Groups (Level 1):

#### 1. Dashboard (/)
- Dashboard Overview
- Widgets: Stats Overview, Risk Distribution, Burnout Alerts

#### 2. Monitoring (group)
- Burnout Alerts (/burnout-alerts)
  - Badge: Severe Count
  - Filters: Risk Level, Employee, Date Range
- Burnout History (/burnout-history)
  - Per-Employee Accordion View
  - Assessment Details, Predictions, Recommendations

#### 3. User Management (group)
- Users (/users)
  - List Users
  - Create User
  - Edit User
  - Relations: Assessments, Avg Burnout
- Demographic Data (/demographic-data)
  - List Demographics
  - Create Demographic
  - Edit Demographic
  - View Detail (SlideOver)

### Hidden Resources (Accessible but not in Navigation):
- Assessment Resource (/assessments)
- Prediction Resource (/predictions)
- Recommendation Resource (/recommendations)

### Style Guidelines:
- Format: Hierarchical Navigation Tree
- Background: White (#FFFFFF)
- Color: Black and white only
- Node Format: Rounded rectangles
- Connectors: Solid lines with right-angle connectors
- Root: Double border
- Level 1: Single border, larger
- Level 2: Single border, smaller
- Font: Sans-serif, ukuran konsisten
- Resolution: High resolution, 16:9
```

---

## 3.4.2.4.2 STRUKTUR NAVIGASI USER

### Prompt Utama

```
Buatlah Struktur Navigasi untuk panel User sistem BurnoutShield.
Struktur navigasi ini merupakan navigasi komposit (Linear + Hierarchical).

### Jenis Navigasi: Komposit
- Linear pada Level 1 (sidebar tetap)
- Hierarchical pada Level 2 (sub-pages)

### Root: Fixed Sidebar Layout (240px width)

### SIDEBAR SECTIONS:

#### Brand Header:
- BurnoutShield Logo + "AI-Powered Wellness"

#### Main Navigation (Level 1 - Linear):
1. Dashboard (/user/dashboard)
   - Stats cards, charts, widgets
   - Recommendations widget
   - Upcoming events

2. New Assessment (/user/assessments/create)
   - Protected by middleware EnsureProfileCompleted
   - Jika profil belum lengkap: Redirect ke Edit Profile
   - Multi-step form (4 sections)
   - Result page (/user/predictions/{id})

3. History (/user/assessments/history)
   - Paginated assessment list
   - View individual assessment

4. Google Calendar (/user/calendar)
   - Connect/Disconnect
   - Recommendation list
   - Sync event form
   - Mark as completed

#### Account Section:
5. Profile (/user/profile)
   - View: /user/profile
   - Edit: /user/profile/edit
   - Indikator pulse dot jika profil belum lengkap

6. Logout (POST /logout)

#### Language Switcher (Top Right Header):
- EN (English)
- ID (Indonesian)

### PAGE HIERARCHIES (Level 2 - Hierarchical):

#### Dashboard Flow:
- Dashboard Overview
  - Stats Cards
  - Charts (Trend, Distribution)
  - Recommendations Widget
  - Upcoming Events Widget

#### Assessment Flow:
- Create Assessment Form
  - Section 1: Demographics (readonly, from profile)
  - Section 2: Work Data
  - Section 3: Wellness & Lifestyle
  - Section 4: Psychological Indicators
- Prediction Result Page (/user/predictions/{id})
  - Risk Level display
  - Probability chart
  - AI Recommendations list
  - Calendar sync buttons

#### History Flow:
- Assessment List (paginated)
- View Assessment Detail

#### Calendar Flow:
- Calendar Index
- Connect Google Calendar
- Sync Recommendations
- Upcoming Events List
- Mark as Completed

#### Profile Flow:
- View Profile
  - Account info
  - Demographics summary
  - Statistics
- Edit Profile
  - Account form
  - Demographics form (13 fields)
  - Currency converter for salary

### Style Guidelines:
- Format: Composite Navigation Structure
- Background: White (#FFFFFF)
- Color: Black and white only
- Sidebar: Fixed 240px width representation
- Node Format: Rounded rectangles
- Connectors: Solid lines
- Font: Sans-serif, ukuran konsisten
- Resolution: High resolution, 16:9
```

---

## PETUNJUK PENGGUNAAN PROMPTS

### Langkah-langkah Membuat Diagram:

1. **Persiapan**
   - Baca dan pahami deskripsi sistem BurnoutShield
   - Identifikasi komponen yang dibutuhkan
   - Pilih prompt yang sesuai dengan jenis diagram

2. **Eksekusi Prompt**
   - Copy prompt ke AI image generator
   - Untuk diagram UML, gunakan tools seperti:
     - Draw.io / Lucidchart
     - PlantUML
     - Mermaid.js
     - Microsoft Visio
     - StarUML

3. **Review Hasil**
   - Pastikan semua komponen yang disebutkan ada
   - Periksa relasi dan multiplicities
   - Pastikan tidak ada informasi yang hilang
   - Pastikan relationship include/extend sudah sesuai

4. **Revisi**
   - Sesuaikan layout jika perlu
   - Perbaiki warna jika kurang konsisten
   - Tambahkan detail jika ada yang kurang

### Tips Tambahan:

- **Use Case Diagram**: Fokus pada fungsionalitas dan relationship yang benar
- **Activity Diagram**: Gunakan swimlanes untuk memisahkan actor
- **Class Diagram**: Pastikan multiplicity dan relationship type benar
- **Navigation Structure**: Gunakan tree diagram yang sesuai

### Tool yang Direkomendasikan untuk Membuat Diagram:

1. **Draw.io / diagrams.net** - Gratis, online, banyak template
2. **Lucidchart** - Berbasis cloud, collaboration fitur
3. **PlantUML** - Text-based, bagus untuk version control
4. **Mermaid** - Markdown-based, bagus untuk dokumentasi
5. **Microsoft Visio** - Standar industri
6. **StarUML** - UML specialized tool
7. **Creately** - Collaboration, template banyak

---

## CATATAN PENTING

Dokumen ini dibuat untuk membantu pembuatan diagram UML pada BAB 3.4.2
Perancangan Website Sistem BurnoutShield. Semua prompt bersifat deskriptif dan
dapat disesuaikan berdasarkan kebutuhan spesifik.

Jika ada perubahan atau penambahan fitur pada sistem, prompt ini perlu
diperbarui sesuai dengan perubahan tersebut.

Semua relationship include/extend dalam Use Case Diagram murni berdasarkan
hasil reverse engineering terhadap kode sumber sistem dan tidak ada yang
dibuat-buat atau disederhanakan.
