# Bagian Denis — REST API SIPENA

Dokumen ini merangkum bagian yang saya kerjakan: **JSON sebagai format pertukaran data** dan **alur komunikasi frontend, backend, dan database**. Implementasinya ada di REST API SIPENA.

## 1. Inti bagian

- **JSON** adalah format pertukaran data antara client dan API.
- **Alur komunikasi** adalah perjalanan request dari client ke backend, lalu ke database, dan response kembali ke client.
- JSON bukan database. Data tetap disimpan di MySQL/MariaDB; JSON hanya format pengiriman datanya.

## 2. Implementasi

File utama: `SIPENA/api/index.php`

REST API menyediakan 12 endpoint:

| Kelompok | Endpoint |
|---|---|
| Autentikasi | `POST /api/register`, `POST /api/login`, `POST /api/logout` |
| Seminar | `GET /api/seminars`, `GET /api/seminars/{id}`, `POST /api/seminars`, `PUT /api/seminars/{id}`, `DELETE /api/seminars/{id}` |
| Peserta | `GET /api/seminars/{id}/participants` |
| Pendaftaran | `POST /api/registrations`, `GET /api/registrations/my`, `PUT /api/registrations/{id}/status` |

Karakteristik API:

- Request dan response memakai JSON.
- Autentikasi memakai session cookie PHP.
- Endpoint pengelolaan dibatasi berdasarkan role dan pemilik seminar.
- Validasi input dan status HTTP: 200, 201, 401, 403, 404, 409, 422, 500.

## 3. Alur komunikasi

Alur API:

```text
Client (curl/Postman/frontend)
  -> Apache + .htaccess
  -> api/index.php
  -> Model (User/Seminar/Registration)
  -> PDO prepared statement
  -> MySQL/MariaDB
  -> Model
  -> api/index.php
  -> response JSON
  -> Client
```

Alur halaman web biasa:

```text
Browser
  -> index.php
  -> Controller
  -> Model
  -> PDO
  -> MySQL/MariaDB
  -> View
  -> HTML
  -> Browser
```

Perbedaan utama:

- API membalas **JSON**.
- Halaman web membalas **HTML**.
- Keduanya memakai Model dan database yang sama.

## 4. Contoh JSON

Request login:

```json
{
  "email": "panitia@sipena.test",
  "password": "password"
}
```

Response berhasil:

```json
{
  "status": "success",
  "message": "Login berhasil",
  "data": {
    "id_user": 1,
    "nama": "Panitia SIPENA",
    "role": "penyelenggara"
  }
}
```

Di kode:

- Request dibaca dengan `json_decode(file_get_contents("php://input"), true)`.
- Response dibuat dengan `json_encode($data)`.
- Header: `Content-Type: application/json; charset=utf-8`.

## 5. File yang dikerjakan

| File | Peran |
|---|---|
| `SIPENA/api/index.php` | Implementasi 12 endpoint REST API |
| `SIPENA/.htaccess` | Rewrite `/api/...` dan proteksi folder sensitif |
| `SIPENA/docs/SIPENA.postman_collection.json` | Koleksi uji API (49 request) |
| `SIPENA/docs/hasil-uji-api.md` | Dokumentasi hasil uji (46 skenario) |
| `SIPENA/app/Views/organizers/data_peserta.php` | Halaman Data Peserta |
| `SIPENA/public/css/data_peserta.css` | Styling halaman Data Peserta |
| `SIPENA/index.php` | Route `?page=data_peserta` |
| `SIPENA/config/database.php` | Koneksi DB via environment variable |
| `SIPENA/database/seed_demo.sql` | Data demo idempoten |
| `SIPENA/database/sipena_db.infinityfree.sql` | Dump SQL untuk InfinityFree |

## 6. Uji API dengan curl

Base URL lokal:

```text
http://localhost/seminar-information-website/SIPENA/api
```

Base URL deployment:

```text
https://sipena.freepage.cc/api
```

### Langkah cepat

1. Tes endpoint publik:

```bash
curl -i http://localhost/seminar-information-website/SIPENA/api/seminars
```

2. Login dan simpan cookie:

```bash
curl -i -c cookies.txt \
  -H "Content-Type: application/json" \
  -d "{\"email\":\"panitia@sipena.test\",\"password\":\"password\"}" \
  http://localhost/seminar-information-website/SIPENA/api/login
```

3. Ambil peserta dengan cookie:

```bash
curl -i -b cookies.txt \
  http://localhost/seminar-information-website/SIPENA/api/seminars/1/participants
```

4. Tes tanpa login (harus 401):

```bash
curl -i http://localhost/seminar-information-website/SIPENA/api/seminars/1/participants
```

5. Logout:

```bash
curl -i -b cookies.txt -X POST \
  http://localhost/seminar-information-website/SIPENA/api/logout
```

### Catatan InfinityFree

Kalau curl ke `sipena.freepage.cc` mengembalikan HTML berisi `aes.js`, itu proteksi anti-bot InfinityFree, bukan error API. Untuk pengujian API yang stabil, gunakan localhost/XAMPP. Untuk demo deployment, buka lewat browser yang sudah melewati challenge.

## 7. Apa itu `SIPENA.postman_collection.json`?

File itu adalah koleksi request API untuk Postman. Isinya daftar endpoint, contoh body JSON, variable `base_url`, dan assertion. File ini **bukan bagian aplikasi yang berjalan**; hanya alat bantu pengujian dan dokumentasi.

Karena belum memakai Postman, file ini cukup ditunjukkan sebagai bukti pengujian. Untuk tes manual, curl sudah cukup.

## 8. Hasil uji

- Uji curl: 46 skenario, 46 lulus.
- Postman/Newman: 49 request, 60 assertion, 0 gagal.
- Seed demo: aman dijalankan ulang.

## 9. Kendala dan tindak lanjut

- `.htaccess` hanya diproses Apache; `php -S` butuh router sementara.
- InfinityFree punya anti-bot challenge yang bisa menghalangi curl.
- Frontend web masih memakai MVC server-side; API belum dipanggil lewat `fetch`.
- CSRF dan token API bisa menjadi pengembangan berikutnya.

## 10. Kalimat presentasi

> Bagian saya adalah JSON sebagai format pertukaran data dan alur komunikasi frontend, backend, dan database. Implementasinya ada di REST API SIPENA. Client mengirim request, Apache meneruskan ke `api/index.php`, backend memvalidasi dan memanggil Model, Model menjalankan query ke database lewat PDO, lalu hasilnya diubah menjadi JSON dan dikirim balik ke client. Untuk halaman web biasa, alurnya mirip, tetapi response-nya berupa HTML dari view.
