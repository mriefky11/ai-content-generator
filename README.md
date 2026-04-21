## AI Content Generator (Laravel)

Web app untuk generate konten tulisan dengan bantuan AI, sesuai requirement tugas:

- Auth user (register, login, logout) via Laravel Breeze
- Form generate konten: content type, topic, keywords, audience, tone, word limit (opsional)
- Integrasi AI gratis via OpenRouter API (free model)
- Simpan history hasil generate per user
- Search, delete, copy, dan export `.txt` dari history
- Loading state + error handling saat generate

## Setup

1. Install dependency:
   - `composer install`
   - `npm install`
2. Copy env:
   - `cp .env.example .env`
   - `php artisan key:generate`
3. Isi koneksi database di `.env`
4. Isi API gratis OpenRouter di `.env`:
   - `OPENROUTER_API_KEY=sk-or-v1-xxx`
   - Optional model: `OPENROUTER_MODEL=openrouter/auto`
   - Batas aman app-side (agar tidak mudah over limit):
     - `OPENROUTER_DAILY_LIMIT=45`
     - `OPENROUTER_MINUTE_LIMIT=15`
5. Migrasi database:
   - `php artisan migrate`
6. Jalankan aplikasi:
   - `php artisan serve`
   - `npm run dev`

## Halaman Utama

- `/generate` untuk generate konten
- `/history` untuk lihat dan kelola riwayat

## Catatan API Gratis

Gunakan akun OpenRouter free tier untuk token API gratis.

- Buat akun di [https://openrouter.ai](https://openrouter.ai)
- Generate API key
- Simpan key ke `OPENROUTER_API_KEY`
- App sudah dipasang "safe guard" agar lebih kecil kemungkinan kena limit harian/menit
