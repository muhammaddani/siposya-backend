# Introduction

Dokumentasi resmi API SIPOSYA (Sistem Informasi Posyandu)

<aside>
    <strong>Base URL</strong>: <code>http://api-posyandu-ilp.test</code>
</aside>

    Selamat datang di dokumentasi API SIPOSYA. API ini dikunci menggunakan **Laravel Sanctum**.

    <aside>
    Untuk menggunakan API ini, Anda memerlukan Bearer Token. 
    Gunakan endpoint `POST /api/v1/auth/login` untuk mendapatkan token.
    </aside>

    ### Standar Kode Status HTTP (Global Responses)
    API ini menggunakan standar kode status HTTP berikut untuk mengindikasikan keberhasilan atau kegagalan sebuah permintaan:
    - **`200 OK` / `201 Created`**: Permintaan berhasil diproses.
    - **`401 Unauthorized`**: Kredensial tidak valid, token kedaluwarsa, atau Anda belum login.
    - **`403 Forbidden`**: Anda sudah login, tetapi peran (*Role*) Anda tidak memiliki akses untuk melakukan aksi ini atau mengakses data di luar wilayah Anda.
    - **`404 Not Found`**: Data atau sumber daya yang Anda minta (berdasarkan ID parameter) tidak ditemukan di database.
    - **`422 Unprocessable Entity`**: Permintaan ditolak karena gagal melewati validasi aturan form atau aturan bisnis spesifik.
    - **`500 Internal Server Error`**: Terjadi masalah di sisi *server* atau kesalahan eksekusi database.

