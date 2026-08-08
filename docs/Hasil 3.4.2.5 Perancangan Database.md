# Hasil 3.4.2.5 Perancangan Database

Perancangan database sistem BurnoutShield telah menghasilkan 8 tabel utama yang saling berelasi untuk mendukung seluruh kebutuhan fungsional sistem. Setiap tabel dirancang dengan memperhatikan tipe data yang tepat, primary key untuk identifikasi unik record, foreign key untuk relasi antar tabel, serta constraint yang memastikan integritas data. Struktur database final mencakup tabel untuk autentikasi pengguna, penyimpanan data demografis dan assessment burnout, penyimpanan hasil prediksi machine learning menggunakan Logistic Regression, pengelolaan rekomendasi personal, serta integrasi dengan Google Calendar API melalui tabel token dan events. Relasi antar tabel mengikuti pola one-to-one dan one-to-many sesuai dengan kebutuhan fungsional sistem.

## Hasil 3.4.2.5.1 Tabel Users

Tabel Users terdiri atas 11 kolom yang digunakan untuk menyimpan akun pengguna sistem BurnoutShield. Tabel ini merupakan tabel utama untuk autentikasi dan otorisasi pengguna, di mana setiap pengguna dapat memiliki role sebagai admin atau employee. Data dalam tabel ini digunakan untuk seluruh proses login, validasi sesi, dan pencatatan aktivitas pengguna dalam sistem. Kolom role dengan tipe ENUM menentukan hak akses pengguna, sementara kolom is_active dengan tipe BOOLEAN memungkinkan Administrator untuk menonaktifkan akun pengguna tanpa menghapusnya dari database.

Tabel Struktur Users

| Nama Field | Tipe Data | Key | Keterangan |
|------------|-----------|-----|------------|
| id | BIGINT UNSIGNED | Primary Key | ID pengguna unik, auto increment |
| name | VARCHAR(255) | - | Nama lengkap pengguna |
| email | VARCHAR(255) | Unique | Alamat email pengguna |
| email_verified_at | TIMESTAMP | Nullable | Timestamp verifikasi email |
| password | VARCHAR(255) | - | Password terenkripsi |
| role | ENUM('admin','employee') | Default: employee | Peran pengguna dalam sistem |
| is_active | BOOLEAN | Default: true | Status aktif pengguna |
| remember_token | VARCHAR(100) | Nullable | Token remember me |
| created_at | TIMESTAMP | - | Waktu pembuatan record |
| updated_at | TIMESTAMP | - | Waktu update record |

## Hasil 3.4.2.5.2 Tabel Demographic Data

Tabel Demographic Data terdiri atas 18 kolom yang digunakan untuk menyimpan profil demografis pengguna sistem. Data demografis ini merupakan bagian integral dari model machine learning karena mencakup 13 dari total 33 fitur yang digunakan oleh algoritma Logistic Regression untuk memprediksi tingkat burnout. Setiap pengguna hanya dapat memiliki satu record data demografis yang disimpan melalui constraint unique pada foreign key user_id. Atribut-atribut seperti salary_usd, team_size, dan therapy_access merupakan tambahan terbaru yang mendukung feature engineering model Logistic Regression.

Tabel Struktur Demographic Data

| Nama Field | Tipe Data | Key | Keterangan |
|------------|-----------|-----|------------|
| id | BIGINT UNSIGNED | Primary Key | ID record unik, auto increment |
| user_id | BIGINT UNSIGNED | Foreign Key, Unique | ID pengguna terkait |
| age | INT | Nullable | Usia pengguna |
| gender | ENUM('Male','Female','Non-binary','Prefer not to say') | Nullable | Jenis kelamin |
| country | VARCHAR(255) | Nullable | Negara domisili |
| job_role | VARCHAR(255) | Nullable | Peran atau jabatan pekerjaan |
| seniority_level | VARCHAR(255) | Nullable | Tingkat senioritas |
| experience_years | DECIMAL(4,1) | Nullable | Lama pengalaman kerja (tahun) |
| years_at_company | DECIMAL(4,1) | Nullable | Lama bekerja di perusahaan saat ini |
| company_size | VARCHAR(255) | Nullable | Ukuran perusahaan |
| industry | VARCHAR(255) | Nullable | Industri tempat bekerja |
| work_mode | VARCHAR(255) | Nullable | Mode kerja (Remote/Hybrid/Onsite) |
| salary_usd | INT | Nullable | Gaji dalam USD |
| team_size | INT | Nullable | Ukuran tim |
| therapy_access | BOOLEAN | Default: false | Akses terhadap terapi |
| created_at | TIMESTAMP | - | Waktu pembuatan record |
| updated_at | TIMESTAMP | - | Waktu update record |

## Hasil 3.4.2.5.3 Tabel Assessments

Tabel Assessments terdiri atas 32 kolom yang digunakan untuk menyimpan data assessment burnout pengguna. Assessment ini mencakup berbagai indikator yang mempengaruhi tingkat burnout mulai dari aspek pekerjaan hingga aspek gaya hidup dan kesehatan mental. Data dalam tabel ini menjadi dasar utama untuk prediksi burnout menggunakan model Logistic Regression dengan 20 fitur aktif yang diambil dari total 33 fitur model. Kolom-kolom legacy seperti stress_level, anxiety_score, dan depression_score dipertahankan untuk kompatibilitas data historis meskipun fitur aktif telah dimigrasikan ke kolom baru seperti phq9_score dan gad7_score.

Tabel Struktur Assessments

| Nama Field | Tipe Data | Key | Keterangan |
|------------|-----------|-----|------------|
| id | BIGINT UNSIGNED | Primary Key | ID assessment unik, auto increment |
| user_id | BIGINT UNSIGNED | Foreign Key | ID pengguna terkait |
| work_hours_per_week | DECIMAL(5,1) | Default: 40 | Jam kerja per minggu |
| overtime_hours | DECIMAL(5,1) | Default: 0 | Jam lembur per minggu |
| meetings_per_day | INT | Default: 0 | Jumlah meeting per hari |
| deadlines_missed | INT | Default: 0 | Jumlah deadline yang terlewat |
| vacation_days_taken | INT | Nullable, Default: 10 | Hari cuti yang diambil |
| deadline_pressure_score | DECIMAL(4,1) | Nullable, Default: 5 | Skor tekanan deadline (1-10) |
| autonomy_score | DECIMAL(4,1) | Nullable, Default: 5 | Skor otonomi kerja (1-10) |
| stress_score | DECIMAL(4,1) | Nullable, Default: 5 | Skor stres (1-10) |
| phq9_score | TINYINT UNSIGNED | Nullable, Default: 0 | Skor PHQ-9 (depresi, 0-27) |
| gad7_score | TINYINT UNSIGNED | Nullable, Default: 0 | Skor GAD-7 (kecemasan, 0-21) |
| uses_therapy | BOOLEAN | Default: false | Menggunakan terapi |
| seeks_mental_health_support | BOOLEAN | Default: false | Mencari bantuan kesehatan mental |
| job_change_intention | BOOLEAN | Default: false | Bermaksud ganti pekerjaan |
| ai_tools_daily | BOOLEAN | Default: false | Menggunakan AI tools harian |
| job_satisfaction | INT | Default: 5 | Kepuasan kerja (1-10) |
| manager_support | INT | Default: 5 | Dukungan atasan (1-10) |
| work_life_balance | INT | Default: 5 | Keseimbangan kerja-hidup (1-10) |
| sleep_hours | DECIMAL(4,1) | Default: 7 | Jam tidur per malam |
| physical_activity_days | INT | Default: 3 | Hari aktivitas fisik per minggu |
| screen_time_hours | DECIMAL(4,1) | Default: 8 | Waktu layar per hari |
| caffeine_intake | INT | Default: 2 | Konsumsi kafein (cangkir per hari) |
| social_support_score | INT | Default: 5 | Skor dukungan sosial (1-10) |
| has_therapy | BOOLEAN | Default: false | Memiliki terapi (legacy) |
| seeks_professional_help | BOOLEAN | Default: false | Mencari bantuan profesional (legacy) |
| stress_level | INT | Default: 5 | Tingkat stres (legacy, 1-10) |
| anxiety_score | INT | Default: 4 | Skor kecemasan (legacy, 1-10) |
| depression_score | INT | Default: 3 | Skor depresi (legacy, 1-10) |
| created_at | TIMESTAMP | - | Waktu pembuatan record |
| updated_at | TIMESTAMP | - | Waktu update record |

## Hasil 3.4.2.5.4 Tabel Prediction Results

Tabel Prediction Results terdiri atas 12 kolom yang digunakan untuk menyimpan hasil prediksi burnout dari model Logistic Regression. Setiap assessment hanya menghasilkan satu hasil prediksi yang disimpan dalam tabel ini untuk menjaga akurasi tracking history prediksi. Hasil prediksi mencakup tingkat risiko burnout dengan empat kategori yaitu Low, Moderate, High, dan Severe, probabilitas burnout dalam bentuk persentase, serta informasi faktor risiko teratas yang disimpan dalam format JSON untuk fleksibilitas analisis. Kolom probabilities, feature_importance, dan top_risk_factors memungkinkan administrator untuk menganalisis hasil prediksi secara mendalam.

Tabel Struktur Prediction Results

| Nama Field | Tipe Data | Key | Keterangan |
|------------|-----------|-----|------------|
| id | BIGINT UNSIGNED | Primary Key | ID hasil prediksi unik, auto increment |
| assessment_id | BIGINT UNSIGNED | Foreign Key | ID assessment terkait |
| user_id | BIGINT UNSIGNED | Foreign Key | ID pengguna terkait |
| risk_level | ENUM('Low','Moderate','High','Severe') | - | Tingkat risiko burnout |
| burnout_probability | DECIMAL(5,2) | Default: 0 | Probabilitas burnout (0-100%) |
| model_used | VARCHAR(255) | Default: 'Logistic Regression' | Model ML yang digunakan |
| probabilities | JSON | Nullable | Probabilitas setiap kelas |
| feature_importance | JSON | Nullable | Importance setiap fitur |
| top_risk_factors | JSON | Nullable | Faktor risiko teratas |
| created_at | TIMESTAMP | - | Waktu pembuatan record |
| updated_at | TIMESTAMP | - | Waktu update record |

## Hasil 3.4.2.5.5 Tabel Recommendations

Tabel Recommendations terdiri atas 14 kolom yang digunakan untuk menyimpan rekomendasi personal yang dihasilkan berdasarkan hasil prediksi burnout pengguna. Rekomendasi ini berisi saran-saran praktis yang disesuaikan dengan tingkat risiko burnout dan faktor risiko spesifik yang dialami pengguna. Tabel ini mendukung fitur translasi otomatis menggunakan Google Gemini API dengan menyimpan hasil translasi dalam kolom title_id dan description_id untuk mendukung antarmuka pengguna multibahasa. Index pada kolom title_id mengoptimalkan pencarian rekomendasi berbahasa Indonesia.

Tabel Struktur Recommendations

| Nama Field | Tipe Data | Key | Keterangan |
|------------|-----------|-----|------------|
| id | BIGINT UNSIGNED | Primary Key | ID rekomendasi unik, auto increment |
| prediction_id | BIGINT UNSIGNED | Foreign Key | ID hasil prediksi terkait |
| user_id | BIGINT UNSIGNED | Foreign Key | ID pengguna terkait |
| title | VARCHAR(255) | - | Judul rekomendasi (English) |
| title_id | VARCHAR(500) | Nullable, Index | Judul rekomendasi (Bahasa Indonesia) |
| description | TEXT | - | Deskripsi rekomendasi (English) |
| description_id | TEXT | Nullable | Deskripsi rekomendasi (Bahasa Indonesia) |
| category | ENUM('sleep','exercise','work','mental','social','nutrition','general') | Default: 'general' | Kategori rekomendasi |
| priority | ENUM('high','medium','low') | Default: 'medium' | Prioritas rekomendasi |
| is_completed | BOOLEAN | Default: false | Status penyelesaian |
| gemini_context | TEXT | Nullable | Konteks dari Gemini API |
| created_at | TIMESTAMP | - | Waktu pembuatan record |
| updated_at | TIMESTAMP | - | Waktu update record |

## Hasil 3.4.2.5.6 Tabel Calendar Events

Tabel Calendar Events terdiri atas 10 kolom yang digunakan untuk menyimpan jadwal acara yang disinkronkan dengan Google Calendar berdasarkan rekomendasi sistem. Setiap rekomendasi dapat dijadwalkan menjadi sebuah acara kalender yang membantu pengguna menerapkan saran dari sistem secara praktis. Kolom google_event_id menyimpan ID acara di Google Calendar setelah sinkronisasi berhasil, yang digunakan untuk operasi update dan delete acara di kemudian hari. Status acara dapat berubah sesuai alur sinkronisasi dari pending, synced, failed, hingga completed.

Tabel Struktur Calendar Events

| Nama Field | Tipe Data | Key | Keterangan |
|------------|-----------|-----|------------|
| id | BIGINT UNSIGNED | Primary Key | ID acara kalender unik, auto increment |
| user_id | BIGINT UNSIGNED | Foreign Key | ID pengguna terkait |
| recommendation_id | BIGINT UNSIGNED | Foreign Key | ID rekomendasi terkait |
| google_event_id | VARCHAR(255) | Nullable | ID acara di Google Calendar |
| title | VARCHAR(255) | - | Judul acara |
| description | TEXT | Nullable | Deskripsi acara |
| event_date | TIMESTAMP | - | Tanggal dan waktu acara |
| status | ENUM('pending','synced','failed','completed') | Default: 'pending' | Status sinkronisasi |
| created_at | TIMESTAMP | - | Waktu pembuatan record |
| updated_at | TIMESTAMP | - | Waktu update record |

## Hasil 3.4.2.5.7 Tabel Calendar Tokens

Tabel Calendar Tokens terdiri atas 8 kolom yang digunakan untuk menyimpan token autentikasi OAuth 2.0 untuk integrasi dengan Google Calendar API. Setiap pengguna yang menghubungkan akun Google mereka ke sistem akan memiliki satu record token yang digunakan untuk mengautentikasi setiap request ke Google Calendar API. Constraint unique pada user_id memastikan setiap pengguna hanya memiliki satu record token yang aktif. Kolom expires_at memungkinkan sistem untuk secara proaktif memperbarui token sebelum kedaluwarsa untuk menjaga konektivitas dengan Google Calendar.

Tabel Struktur Calendar Tokens

| Nama Field | Tipe Data | Key | Keterangan |
|------------|-----------|-----|------------|
| id | BIGINT UNSIGNED | Primary Key | ID token unik, auto increment |
| user_id | BIGINT UNSIGNED | Foreign Key, Unique | ID pengguna terkait |
| access_token | TEXT | - | Access token Google OAuth |
| refresh_token | TEXT | Nullable | Refresh token untuk renewal |
| expires_at | TIMESTAMP | Nullable | Waktu kedaluarsa token |
| scope | VARCHAR(255) | Nullable | Scope akses yang diberikan |
| created_at | TIMESTAMP | - | Waktu pembuatan record |
| updated_at | TIMESTAMP | - | Waktu update record |

## Hasil 3.4.2.5.8 Tabel Model Performances

Tabel Model Performances terdiri atas 11 kolom yang digunakan untuk menyimpan metrik evaluasi dari model Logistic Regression. Tabel ini menyimpan hasil benchmark model yang mencakup berbagai metrik akurasi klasifikasi meliputi accuracy, precision_score, recall_score, f1_score, dan roc_auc dengan presisi empat desimal. Kolom balancing_method menyimpan informasi tentang metode penyeimbangan data yang digunakan saat training model, sementara kolom is_best menandai model dengan kinerja terbaik yang digunakan untuk prediksi production. Tabel ini penting untuk dokumentasi dan analisis kinerja model machine learning yang digunakan dalam sistem.

Tabel Struktur Model Performances

| Nama Field | Tipe Data | Key | Keterangan |
|------------|-----------|-----|------------|
| id | BIGINT UNSIGNED | Primary Key | ID record unik, auto increment |
| model_name | VARCHAR(255) | - | Nama model machine learning |
| accuracy | DECIMAL(6,4) | Default: 0 | Nilai akurasi model |
| precision_score | DECIMAL(6,4) | Default: 0 | Nilai precision |
| recall_score | DECIMAL(6,4) | Default: 0 | Nilai recall |
| f1_score | DECIMAL(6,4) | Default: 0 | Nilai F1-score |
| roc_auc | DECIMAL(6,4) | Default: 0 | Nilai ROC-AUC |
| balancing_method | VARCHAR(255) | Default: 'Random Oversample' | Metode penyeimbangan data |
| is_best | BOOLEAN | Default: false | Penanda model terbaik |
| created_at | TIMESTAMP | - | Waktu pembuatan record |
| updated_at | TIMESTAMP | - | Waktu update record |
