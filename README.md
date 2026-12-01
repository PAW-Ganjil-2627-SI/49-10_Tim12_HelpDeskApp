# Studi Kasus 12: Sistem IT Support / Helpdesk (Merged Group Repository)

Proyek gabungan dari 4 modul otonom untuk **Studi Kasus 12 — Sistem IT Support / Helpdesk**:

| Posisi | Anggota | Modul Individual | Route Utama |
| :--- | :--- | :--- | :--- |
| **Individu A** | Ozella | Modul Kategori Masalah IT (IssueCategory) | /categories, /pengaduan |
| **Individu B** | Chelsea | Modul Teknisi / Support Staff (Teknisi, Keahlian) | /dashboard, /teknisi, /keahlian |
| **Individu C** | Alam | Modul Knowledge Base / Ekspedisi (Ekspedisi) | /ekspedisi |
| **Individu D** | Athaya | Modul Departemen & Aset PC (PcAsset) + Middleware & Seeder | /pc-assets |

---

## Cara Menjalankan Proyek

1. Install dependensi:
   `ash
   composer install
   npm install
   `
2. Siapkan file .env (jika belum ada):
   `ash
   copy .env.example .env
   php artisan key:generate
   `
3. Jalankan migrasi & seeder gabungan:
   `ash
   php artisan migrate:fresh --seed
   `
4. Jalankan server lokal:
   `ash
   php artisan serve
   `

---

## Akun Pengujian (Hasil Seeder)

| Email | Password | Role |
| :--- | :--- | :--- |
| dmin@telkomuniversity.ac.id | password | dmin |
| user@telkomuniversity.ac.id | password | user |
| dmin@helpdesk.test | password123 | dmin |
| iewer@helpdesk.test | iewer123 | iewer |