# 7A: KONTRAK API (API-ENDPOINTS)
1. Standarisasi JSON Response (ApiResponseTrait)
2. Global Error Handling
3. Rate Limiting
4. dmin Authentication (Sanctum)

# Dokumentasi Kontrak REST API (v1)

Base URL Lokal (via Nginx): `http://localhost:8080/api/v1`

## Format Response Standar
Semua endpoint mengembalikan JSON dengan struktur konsisten:
```json
{
  "success": true,
  "message": "Deskripsi singkat hasil operasi",
  "data": {}
}
```
Jika terjadi error (validasi/auth/server), field `errors` akan disertakan dan `success` bernilai `false`.

---

## A. Autentikasi Admin (`/admin`)

| Method | Endpoint | Fungsi | Auth | Request Body | Response Utama |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `POST` | `/admin/login` | Login admin & terbitkan Bearer Token | Public *(Rate Limit: 5/menit)* | `{ email, password }` | `{ token, token_type, user }` |
| `GET` | `/admin/me` | Ambil data admin & profil aktif | Bearer Token | — | `{ id, name, email, profile }` |
| `POST` | `/admin/logout` | Hapus token sesi saat ini | Bearer Token | — | `{ message }` |

---

## B. Public Portfolio (`/public`)

| Method | Endpoint | Fungsi | Auth | Request Body / Query | Response Utama |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `GET` | `/public/home` | Data ringkasan Home (profil, stats, featured projects, highlight skills, services) | Public | — | `{ profile, stats, featured_projects, skill_categories, services }` |
| `GET` | `/public/about` | Profil detail, pendidikan, & pengalaman | Public | — | `{ profile, educations, experiences }` |
| `GET` | `/public/skills` | Daftar kategori keahlian beserta skill-nya | Public | — | `[ { id, name, slug, skills: [] } ]` |
| `GET` | `/public/projects` | Daftar proyek `published` | Public | Query: `?technology=slug&search=...` | `[ { id, title, slug, summary, technologies: [] } ]` |
| `GET` | `/public/projects/{slug}` | Detail proyek, galeri gambar, & teknologi | Public | — | `{ project, images, technologies }` |
| `GET` | `/public/certifications` | Daftar sertifikasi terbaru | Public | — | `[ { id, name, issuer, issue_date, file_url } ]` |
| `GET` | `/public/services` | Daftar layanan dengan `is_published = true` | Public | — | `[ { id, title, slug, description, icon } ]` |
| `POST` | `/public/contact` | Kirim pesan dari Contact Form ke Inbox | Public *(Rate Limit: 5/menit)* | `{ sender_name, sender_email, subject, body, category? }` | `{ id, created_at }` (`201 Created`) |
| `POST` | `/public/page-views` | Catat kunjungan halaman / detail proyek | Public *(Rate Limit: 30/menit)* | `{ path, project_slug? }` | `{ recorded: true }` |

---

## C. Admin CMS (`/admin/*` — Seluruhnya Wajib Bearer Token)

| Method | Endpoint | Fungsi | Request Body / Query | Response Utama |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/admin/dashboard` | Ringkasan statistik & aktivitas terbaru | — | `{ totals, unread_messages, recent_messages, top_projects }` |
| `GET` | `/admin/analytics` | Grafik kunjungan per periode | Query: `?days=30` | `{ daily_views, top_pages, top_projects }` |
| `GET/PUT` | `/admin/profile` | Lihat & ubah profil pemilik | `{ full_name, headline, short_bio, ... }` | `{ profile }` |
| `PUT` | `/admin/password` | Ubah password admin | `{ current_password, password, password_confirmation }` | `{ message }` |
| `GET/PUT` | `/admin/settings` | Lihat & ubah konfigurasi key-value website | `{ settings: { site_title, ... } }` | `{ settings }` |
| `CRUD` | `/admin/educations` | Kelola riwayat pendidikan (`GET, POST, PUT/{id}, DELETE/{id}`) | `{ institution, degree, field_of_study, ... }` | `{ education }` |
| `CRUD` | `/admin/experiences` | Kelola pengalaman kerja/magang/organisasi | `{ title, organization, type, ... }` | `{ experience }` |
| `CRUD` | `/admin/skill-categories` | Kelola kategori keahlian | `{ name, sort_order }` | `{ category }` |
| `CRUD` | `/admin/skills` | Kelola item keahlian | `{ skill_category_id, name, proficiency }` | `{ skill }` |
| `CRUD` | `/admin/technologies` | Kelola tag teknologi proyek | `{ name }` | `{ technology }` |
| `CRUD` | `/admin/projects` | Kelola proyek + sinkronisasi teknologi & galeri | `{ title, summary, description, technology_ids[], ... }` | `{ project }` |
| `CRUD` | `/admin/certifications` | Kelola sertifikasi | `{ name, issuer, issue_date, ... }` | `{ certification }` |
| `CRUD` | `/admin/services` | Kelola layanan & status publikasi | `{ title, description, is_published, ... }` | `{ service }` |
| `GET/PATCH/DEL` | `/admin/messages` | Inbox (filter `?category=&search=&is_read=`, tandai baca, hapus) | `{ is_read?, category? }` | `{ messages (paginated) }` |
| `CRUD` | `/admin/schedules` | Kelola jadwal & toggle selesai (`?month=YYYY-MM`) | `{ title, scheduled_date, is_completed, ... }` | `{ schedule }` |
| `GET/POST/DEL` | `/admin/media` | Upload gambar (`multipart/form-data`), lihat daftar, hapus | `file` (jpg/png/webp/pdf, max 5MB) | `{ id, file_url, mime_type, file_size }` |

# 7B: PUBLIC PORTFOLIO API
# 7C: ADMIN CMS API