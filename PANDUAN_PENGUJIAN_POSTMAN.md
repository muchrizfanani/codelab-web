# Panduan Pengujian Codelab Modul 5 dengan Postman

## 1. Menjalankan Laravel

Buka terminal pada folder proyek, kemudian jalankan:

```bash
php artisan serve
```

API akan tersedia pada:

```text
http://127.0.0.1:8000
```

## 2. Membuat Collection Postman

1. Buka Postman.
2. Klik **Collections**.
3. Pilih **Create Collection**.
4. Beri nama collection, misalnya `Codelab Modul 5`.

## 3. Pengujian Registrasi

### Request

- Method: `POST`
- URL:

```text
http://127.0.0.1:8000/api/auth/register
```

Pada tab **Body**:

1. Pilih **raw**.
2. Pilih format **JSON**.
3. Masukkan data berikut:

```json
{
  "name": "Codelab Test",
  "email": "codelabtest@example.com",
  "password": "password123"
}
```

Klik **Send**.

### Hasil yang Diharapkan

- Status: `201 Created`
- Pesan: `Registrasi berhasil`
- Data pengguna ditampilkan
- Password pengguna tersimpan dalam bentuk hash

---

## 4. Pengujian Route Publik

### Melihat Daftar Buku

- Method: `GET`
- URL:

```text
http://127.0.0.1:8000/api/books
```

Endpoint ini tidak memerlukan token.

### Hasil yang Diharapkan

- Status: `200 OK`
- Daftar buku ditampilkan

---

## 5. Pengujian Protected Route Tanpa Token

### Request

- Method: `GET`
- URL:

```text
http://127.0.0.1:8000/api/auth/me
```

Jangan tambahkan Bearer Token.

Klik **Send**.

### Hasil yang Diharapkan

- Status: `401 Unauthorized`
- Pesan: `Unauthenticated`

Uji juga endpoint berikut tanpa token:

```text
POST /api/books
PUT/PATCH /api/books/{id}
DELETE /api/books/{id}
POST /api/members
PUT/PATCH /api/members/{id}
DELETE /api/members/{id}
POST /api/members/{member}/borrow-book
PATCH /api/members/{member}/return-book/{book}
```

Semua endpoint tersebut harus ditolak dengan status `401 Unauthorized`.

---

## 6. Pengujian Login

### Request

- Method: `POST`
- URL:

```text
http://127.0.0.1:8000/api/auth/login
```

Pada tab **Body**:

1. Pilih **raw**.
2. Pilih format **JSON**.
3. Masukkan data berikut:

```json
{
  "email": "codelabtest@example.com",
  "password": "password123"
}
```

Klik **Send**.

### Hasil yang Diharapkan

- Status: `200 OK`
- Response berisi:
  - `message`
  - `user`
  - `token`
  - `token_type`

Salin nilai `token` pada response.

---

## 7. Menggunakan Bearer Token

Untuk setiap endpoint terlindungi:

1. Pilih tab **Authorization**.
2. Pilih type **Bearer Token**.
3. Tempelkan JWT pada kolom token.
4. Jangan menulis kata `Bearer` pada kolom token karena Postman menambahkannya secara otomatis.

Postman akan mengirim header:

```http
Authorization: Bearer <JWT_TOKEN>
```

---

## 8. Pengujian Endpoint `/api/auth/me`

### Request

- Method: `GET`
- URL:

```text
http://127.0.0.1:8000/api/auth/me
```

Tambahkan Bearer Token dari hasil login.

### Hasil yang Diharapkan

- Status: `200 OK`
- Data pengguna yang sedang login ditampilkan

---

## 9. Pengujian Membuat Buku dengan Upload File

### Request

- Method: `POST`
- URL:

```text
http://127.0.0.1:8000/api/books
```

Aktifkan Bearer Token.

Pada tab **Body**:

1. Pilih **form-data**.
2. Tambahkan field berikut:

| Key | Type | Value |
|---|---|---|
| `title` | Text | Buku Codelab |
| `author` | Text | Penulis Codelab |
| `file_path` | File | Pilih gambar JPG atau PNG |

Klik **Send**.

### Hasil yang Diharapkan

- Status: `201 Created`
- Response berisi:
  - `file_path`
  - `file_url`

Contoh:

```json
{
  "data": {
    "title": "Buku Codelab",
    "author": "Penulis Codelab",
    "file_path": "covers/nama-file.png",
    "file_url": "http://127.0.0.1:8000/storage/covers/nama-file.png"
  }
}
```

Buka `file_url` pada browser untuk memastikan file dapat diakses.

---

## 10. Pengujian Validasi File

Ulangi request POST buku dengan kondisi berikut.

### File dengan Tipe Tidak Diizinkan

Gunakan file PDF pada field `file_path`.

### File Melebihi Ukuran Maksimum

Gunakan file lebih besar dari 2 MB.

### File Tidak Dikirim

Kosongkan atau hapus field `file_path`.

### Hasil yang Diharapkan

- Status: `422 Unprocessable Entity`
- Pesan validasi tipe atau ukuran file ditampilkan

---

## 11. Pengujian Update Buku

### Request

- Method: `PATCH`
- URL:

```text
http://127.0.0.1:8000/api/books/{id}
```

Aktifkan Bearer Token.

Pada tab **Body**, pilih **form-data** dan tambahkan field yang ingin diubah:

| Key | Type | Value |
|---|---|---|
| `title` | Text | Judul Buku Baru |
| `file_path` | File | Gambar baru |

Klik **Send**.

### Hasil yang Diharapkan

- Status: `200 OK`
- Data buku berubah
- File lama telah diganti
- `file_url` menunjukkan lokasi file baru

---

## 12. Pengujian Peminjaman Buku

### Request

- Method: `POST`
- URL:

```text
http://127.0.0.1:8000/api/members/{member_id}/borrow-book
```

Contoh:

```text
http://127.0.0.1:8000/api/members/1/borrow-book
```

Aktifkan Bearer Token.

Body:

```json
{
  "book_id": 1
}
```

### Hasil yang Diharapkan

- Status: `200 OK`
- Pesan: `Buku berhasil dipinjam`
- Buku tidak lagi tersedia untuk dipinjam

Jika buku sudah dipinjam, sistem seharusnya mengembalikan status `409 Conflict`.

---

## 13. Pengujian Pengembalian Buku

### Request

- Method: `PATCH`
- URL:

```text
http://127.0.0.1:8000/api/members/{member_id}/return-book/{book_id}
```

Contoh:

```text
http://127.0.0.1:8000/api/members/1/return-book/1
```

Aktifkan Bearer Token.

### Hasil yang Diharapkan

- Status: `200 OK`
- Pesan: `Buku berhasil dikembalikan`
- Buku kembali tersedia

---

## 14. Pengujian Logout

### Request

- Method: `POST`
- URL:

```text
http://127.0.0.1:8000/api/auth/logout
```

Aktifkan Bearer Token.

Klik **Send**.

### Hasil yang Diharapkan

- Status: `200 OK`
- Pesan: `Logout berhasil`

Kemudian coba ulangi request `/api/auth/me` menggunakan token yang sama.

Hasilnya seharusnya:

- Status: `401 Unauthorized`
- Token sudah tidak dapat digunakan lagi

---

## 15. Menggunakan Token dari Collection

Untuk mengurangi pengulangan pengisian token:

1. Buka collection `Codelab Modul 5`.
2. Masuk ke tab **Authorization**.
3. Pilih type **Bearer Token**.
4. Tempelkan token hasil login.
5. Pada setiap protected request, pilih **Inherit auth from parent**.

Postman akan otomatis menggunakan token yang disimpan pada collection.

---

## 16. Daftar Status yang Wajib Teruji

| Pengujian | Status Diharapkan |
|---|---|
| Registrasi | `201 Created` |
| Login berhasil | `200 OK` |
| Login salah password | `401 Unauthorized` |
| `/auth/me` tanpa token | `401 Unauthorized` |
| `/auth/me` dengan token | `200 OK` |
| Daftar buku tanpa token | `200 OK` |
| Membuat, mengubah, atau menghapus buku tanpa token | `401 Unauthorized` |
| Upload gambar valid | `201 Created` |
| Upload PDF | `422 Unprocessable Entity` |
| Upload file lebih dari 2 MB | `422 Unprocessable Entity` |
| File dapat dibuka melalui browser | Berhasil |
| Peminjaman buku | `200 OK` |
| Pengembalian buku | `200 OK` |
| Logout | `200 OK` |
| Menggunakan token setelah logout | `401 Unauthorized` |

---

## 17. Pengujian Otomatis Laravel

Selain pengujian Postman, jalankan pengujian otomatis:

```bash
php artisan test
```

Pengujian proyek saat ini mencakup:

- Registrasi
- Login
- Hash password
- Protected route
- Route publik
- Upload gambar
- Penolakan tipe file PDF
