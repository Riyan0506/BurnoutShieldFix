# TODO - Satukan Burnout History ke grup Monitoring

## Tujuan
Menjadikan Burnout History berada dalam grup navigasi "Monitoring" (_burnout monitoring_) yang sama dengan Burnout Alerts, untuk bahasa Inggris dan Indonesia.

## Langkah
- [x] 1. Analisis masalah & konfirmasi rencana dengan user
- [x] 2. Edit `app/Filament/Pages/BurnoutHistory.php`:
  - [x] `getTitle()` & `getNavigationLabel()`: `__('Riwayat Burnout')` -> `__('Burnout History')`
  - [x] `getNavigationGroup()`: `__('Pemantauan')` -> `__('Monitoring')`
- [x] 3. Verifikasi hasil (tidak perlu install dependency)
