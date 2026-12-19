# Laporan Tugas Mandiri 1 – HTTP Method

**Nama:** Mohammad Faruq
**NIM:** 2024520080
**Mata Kuliah:** Pemrograman Berbasis Platform
**Pertemuan:** 2
**Tugas:** Memahami HTTP Method

## 1. Tujuan

Memahami penggunaan HTTP Method GET dan POST menggunakan aplikasi Postman untuk mengirim permintaan ke server dan melihat response yang diterima.

## 2. Pengujian GET

- **HTTP Method:** GET
- **URL:** `https://httpbin.org/get?name=Umar&role=student`
- **Status Code:** `200 OK`
- **Response:** Server mengembalikan response dalam format JSON.
- **Parameter yang dikirim:**
  - `name`: Umar
  - `role`: student

**Hasil:** Pengujian GET berhasil. Server menerima parameter yang dikirim melalui URL dan menampilkannya kembali dalam response JSON.

![Hasil pengujian GET](../../kegiatan-praktikum/screenshots/api-lokal-get.png)

## 3. Pengujian POST

- **HTTP Method:** POST
- **URL:** `https://httpbin.org/post`
- **Status Code:** `200 OK`
- **Response:** Server mengembalikan response dalam format JSON.
- **Data yang dikirim:** Data JSON berisi nama dan informasi yang ditambahkan pada request body.

**Hasil:** Pengujian POST berhasil. Server menerima data yang dikirim melalui request body dan mengembalikannya dalam response JSON.

## 4. Kesimpulan

Berdasarkan pengujian menggunakan Postman, HTTP Method GET digunakan untuk mengambil atau membaca data melalui URL dan parameter, sedangkan POST digunakan untuk mengirimkan data melalui request body. Kedua pengujian mendapatkan status code `200 OK`, yang menunjukkan bahwa permintaan berhasil diproses oleh server.

## 5. Issue Terkait

Tidak ada.