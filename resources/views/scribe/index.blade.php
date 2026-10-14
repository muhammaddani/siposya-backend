<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>SIPOSYA API Documentation</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.style.css") }}" media="screen">
    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.print.css") }}" media="print">

    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.10/lodash.min.js"></script>

    <link rel="stylesheet"
          href="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/styles/obsidian.min.css">
    <script src="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/highlight.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jets/0.14.1/jets.min.js"></script>

    <style id="language-style">
        /* starts out as display none and is replaced with js later  */
                    body .content .bash-example code { display: none; }
                    body .content .javascript-example code { display: none; }
            </style>

    <script>
        var tryItOutBaseUrl = "http://api-posyandu-ilp.test";
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-5.11.0.js") }}"></script>

    <script src="{{ asset("/vendor/scribe/js/theme-default-5.11.0.js") }}"></script>

</head>

<body data-languages="[&quot;bash&quot;,&quot;javascript&quot;]">

<a href="#" id="nav-button">
    <span>
        MENU
        <img src="{{ asset("/vendor/scribe/images/navbar.png") }}" alt="navbar-image"/>
    </span>
</a>
<div class="tocify-wrapper">
    
            <div class="lang-selector">
                                            <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                            <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                    </div>
    
    <div class="search">
        <input type="text" class="search" id="input-search" placeholder="Search">
    </div>

    <div id="toc">
                    <ul id="tocify-header-introduction" class="tocify-header">
                <li class="tocify-item level-1" data-unique="introduction">
                    <a href="#introduction">Introduction</a>
                </li>
                            </ul>
                    <ul id="tocify-header-authenticating-requests" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authenticating-requests">
                    <a href="#authenticating-requests">Authenticating requests</a>
                </li>
                            </ul>
                    <ul id="tocify-header-1-autentikasi-profil" class="tocify-header">
                <li class="tocify-item level-1" data-unique="1-autentikasi-profil">
                    <a href="#1-autentikasi-profil">1. Autentikasi & Profil</a>
                </li>
                                    <ul id="tocify-subheader-1-autentikasi-profil" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="1-autentikasi-profil-POSTapi-v1-auth-login">
                                <a href="#1-autentikasi-profil-POSTapi-v1-auth-login">Login Pengguna</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="1-autentikasi-profil-GETapi-v1-auth-me">
                                <a href="#1-autentikasi-profil-GETapi-v1-auth-me">Cek Profil (Me)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="1-autentikasi-profil-POSTapi-v1-auth-logout">
                                <a href="#1-autentikasi-profil-POSTapi-v1-auth-logout">Logout (Keluar)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="1-autentikasi-profil-POSTapi-v1-auth-logout-all">
                                <a href="#1-autentikasi-profil-POSTapi-v1-auth-logout-all">Logout Semua Perangkat</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="1-autentikasi-profil-PUTapi-v1-auth-profile">
                                <a href="#1-autentikasi-profil-PUTapi-v1-auth-profile">Ubah Profil</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="1-autentikasi-profil-PUTapi-v1-auth-password">
                                <a href="#1-autentikasi-profil-PUTapi-v1-auth-password">Ubah Kata Sandi</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-2-master-data" class="tocify-header">
                <li class="tocify-item level-1" data-unique="2-master-data">
                    <a href="#2-master-data">2. Master Data</a>
                </li>
                                    <ul id="tocify-subheader-2-master-data" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="2-master-data-GETapi-v1-master-nagari">
                                <a href="#2-master-data-GETapi-v1-master-nagari">Daftar Nagari / Desa</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="2-master-data-POSTapi-v1-master-nagari">
                                <a href="#2-master-data-POSTapi-v1-master-nagari">Tambah Nagari</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="2-master-data-PUTapi-v1-master-nagari--id-">
                                <a href="#2-master-data-PUTapi-v1-master-nagari--id-">Ubah Nagari</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="2-master-data-DELETEapi-v1-master-nagari--id-">
                                <a href="#2-master-data-DELETEapi-v1-master-nagari--id-">Hapus Nagari</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="2-master-data-GETapi-v1-master-posyandu">
                                <a href="#2-master-data-GETapi-v1-master-posyandu">Daftar Seluruh Posyandu</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="2-master-data-GETapi-v1-master-posyandu--id-">
                                <a href="#2-master-data-GETapi-v1-master-posyandu--id-">Detail Posyandu</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="2-master-data-POSTapi-v1-master-posyandu">
                                <a href="#2-master-data-POSTapi-v1-master-posyandu">Tambah Posyandu Baru</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="2-master-data-PUTapi-v1-master-posyandu--id-">
                                <a href="#2-master-data-PUTapi-v1-master-posyandu--id-">Ubah Posyandu</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="2-master-data-DELETEapi-v1-master-posyandu--id-">
                                <a href="#2-master-data-DELETEapi-v1-master-posyandu--id-">Hapus Posyandu</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="2-master-data-GETapi-v1-master-user">
                                <a href="#2-master-data-GETapi-v1-master-user">Daftar Akun Petugas</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="2-master-data-POSTapi-v1-master-user">
                                <a href="#2-master-data-POSTapi-v1-master-user">Registrasi Akun Petugas Baru</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="2-master-data-GETapi-v1-master-user--id-">
                                <a href="#2-master-data-GETapi-v1-master-user--id-">Detail Akun Petugas</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="2-master-data-PUTapi-v1-master-user--id-">
                                <a href="#2-master-data-PUTapi-v1-master-user--id-">Revisi Akun Petugas</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="2-master-data-DELETEapi-v1-master-user--id-">
                                <a href="#2-master-data-DELETEapi-v1-master-user--id-">Hapus Akun Petugas</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-3-dasbor" class="tocify-header">
                <li class="tocify-item level-1" data-unique="3-dasbor">
                    <a href="#3-dasbor">3. Dasbor</a>
                </li>
                                    <ul id="tocify-subheader-3-dasbor" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="3-dasbor-GETapi-v1-dashboard-statistik-sasaran">
                                <a href="#3-dasbor-GETapi-v1-dashboard-statistik-sasaran">Statistik Total Sasaran</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="3-dasbor-GETapi-v1-dashboard-kinerja-posyandu">
                                <a href="#3-dasbor-GETapi-v1-dashboard-kinerja-posyandu">Kinerja Posyandu (D/S)</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-4-kelola-sasaran" class="tocify-header">
                <li class="tocify-item level-1" data-unique="4-kelola-sasaran">
                    <a href="#4-kelola-sasaran">4. Kelola Sasaran</a>
                </li>
                                    <ul id="tocify-subheader-4-kelola-sasaran" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="4-kelola-sasaran-GETapi-v1-sasaran-check-nik--nik-">
                                <a href="#4-kelola-sasaran-GETapi-v1-sasaran-check-nik--nik-">Cek Ketersediaan NIK Sasaran</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="4-kelola-sasaran-GETapi-v1-sasaran-balita">
                                <a href="#4-kelola-sasaran-GETapi-v1-sasaran-balita">Lihat Daftar Balita</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="4-kelola-sasaran-GETapi-v1-sasaran-balita--id-">
                                <a href="#4-kelola-sasaran-GETapi-v1-sasaran-balita--id-">Detail Profil Balita</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="4-kelola-sasaran-GETapi-v1-sasaran-balita--id--riwayat">
                                <a href="#4-kelola-sasaran-GETapi-v1-sasaran-balita--id--riwayat">Riwayat Tumbuh Kembang (Buku KIA Balita)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="4-kelola-sasaran-POSTapi-v1-sasaran-balita-restore-mutasi">
                                <a href="#4-kelola-sasaran-POSTapi-v1-sasaran-balita-restore-mutasi">Pulihkan & Mutasi Balita (Restore)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="4-kelola-sasaran-POSTapi-v1-sasaran-balita">
                                <a href="#4-kelola-sasaran-POSTapi-v1-sasaran-balita">Tambah Sasaran Balita</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="4-kelola-sasaran-PUTapi-v1-sasaran-balita--id-">
                                <a href="#4-kelola-sasaran-PUTapi-v1-sasaran-balita--id-">Revisi Identitas Balita</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="4-kelola-sasaran-DELETEapi-v1-sasaran-balita--id-">
                                <a href="#4-kelola-sasaran-DELETEapi-v1-sasaran-balita--id-">Hapus Sasaran Balita</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="4-kelola-sasaran-GETapi-v1-sasaran-bumil">
                                <a href="#4-kelola-sasaran-GETapi-v1-sasaran-bumil">Lihat Daftar Ibu Hamil</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="4-kelola-sasaran-GETapi-v1-sasaran-bumil-overdue">
                                <a href="#4-kelola-sasaran-GETapi-v1-sasaran-bumil-overdue">Daftar Kehamilan Lewat Bulan (Overdue)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="4-kelola-sasaran-GETapi-v1-sasaran-bumil--id-">
                                <a href="#4-kelola-sasaran-GETapi-v1-sasaran-bumil--id-">Detail Ibu Hamil</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="4-kelola-sasaran-GETapi-v1-sasaran-bumil--id--riwayat">
                                <a href="#4-kelola-sasaran-GETapi-v1-sasaran-bumil--id--riwayat">Riwayat Pemeriksaan Kehamilan (Buku KIA)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="4-kelola-sasaran-POSTapi-v1-sasaran-bumil-restore-mutasi">
                                <a href="#4-kelola-sasaran-POSTapi-v1-sasaran-bumil-restore-mutasi">Pulihkan & Mutasi Ibu Hamil (Restore)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="4-kelola-sasaran-POSTapi-v1-sasaran-bumil">
                                <a href="#4-kelola-sasaran-POSTapi-v1-sasaran-bumil">Tambah Sasaran Ibu Hamil</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="4-kelola-sasaran-PUTapi-v1-sasaran-bumil--id-">
                                <a href="#4-kelola-sasaran-PUTapi-v1-sasaran-bumil--id-">Revisi Identitas Ibu Hamil</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="4-kelola-sasaran-POSTapi-v1-sasaran-bumil--id--kehamilan">
                                <a href="#4-kelola-sasaran-POSTapi-v1-sasaran-bumil--id--kehamilan">Tambah Kehamilan Baru</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="4-kelola-sasaran-PUTapi-v1-sasaran-bumil--id--tutup-kehamilan">
                                <a href="#4-kelola-sasaran-PUTapi-v1-sasaran-bumil--id--tutup-kehamilan">Tutup Kehamilan</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="4-kelola-sasaran-DELETEapi-v1-sasaran-bumil--id-">
                                <a href="#4-kelola-sasaran-DELETEapi-v1-sasaran-bumil--id-">Hapus Sasaran Ibu Hamil</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-5-jadwal-operasional" class="tocify-header">
                <li class="tocify-item level-1" data-unique="5-jadwal-operasional">
                    <a href="#5-jadwal-operasional">5. Jadwal & Operasional</a>
                </li>
                                    <ul id="tocify-subheader-5-jadwal-operasional" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="5-jadwal-operasional-GETapi-v1-jadwal-posyandu">
                                <a href="#5-jadwal-operasional-GETapi-v1-jadwal-posyandu">Lihat Semua Jadwal Posyandu</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="5-jadwal-operasional-GETapi-v1-jadwal-posyandu-current">
                                <a href="#5-jadwal-operasional-GETapi-v1-jadwal-posyandu-current">Cek Sesi Posyandu Aktif (Hari Ini)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="5-jadwal-operasional-POSTapi-v1-jadwal-posyandu-start">
                                <a href="#5-jadwal-operasional-POSTapi-v1-jadwal-posyandu-start">Buka Sesi Pelayanan (Start)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="5-jadwal-operasional-POSTapi-v1-jadwal-posyandu-close">
                                <a href="#5-jadwal-operasional-POSTapi-v1-jadwal-posyandu-close">Tutup Sesi Pelayanan (Close)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="5-jadwal-operasional-POSTapi-v1-jadwal-posyandu">
                                <a href="#5-jadwal-operasional-POSTapi-v1-jadwal-posyandu">Buat Jadwal Posyandu Baru</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="5-jadwal-operasional-PUTapi-v1-jadwal-posyandu--id-">
                                <a href="#5-jadwal-operasional-PUTapi-v1-jadwal-posyandu--id-">Ubah Jadwal Posyandu</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="5-jadwal-operasional-DELETEapi-v1-jadwal-posyandu--id-">
                                <a href="#5-jadwal-operasional-DELETEapi-v1-jadwal-posyandu--id-">Hapus Jadwal Posyandu</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="5-jadwal-operasional-PATCHapi-v1-jadwal-posyandu--id--approve">
                                <a href="#5-jadwal-operasional-PATCHapi-v1-jadwal-posyandu--id--approve">Persetujuan (Approval) Jadwal</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="5-jadwal-operasional-GETapi-v1-jadwal-mpasi">
                                <a href="#5-jadwal-operasional-GETapi-v1-jadwal-mpasi">Lihat Semua Jadwal Gizi/MPASI</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="5-jadwal-operasional-POSTapi-v1-jadwal-mpasi">
                                <a href="#5-jadwal-operasional-POSTapi-v1-jadwal-mpasi">Buat Jadwal MPASI Baru</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="5-jadwal-operasional-PUTapi-v1-jadwal-mpasi--id-">
                                <a href="#5-jadwal-operasional-PUTapi-v1-jadwal-mpasi--id-">Ubah Penugasan Petugas Gizi</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="5-jadwal-operasional-DELETEapi-v1-jadwal-mpasi--id-">
                                <a href="#5-jadwal-operasional-DELETEapi-v1-jadwal-mpasi--id-">Hapus Jadwal MPASI</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="5-jadwal-operasional-PATCHapi-v1-jadwal-mpasi--id--approve">
                                <a href="#5-jadwal-operasional-PATCHapi-v1-jadwal-mpasi--id--approve">Persetujuan (Approval) Jadwal MPASI</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-6-pelayanan-kunjungan" class="tocify-header">
                <li class="tocify-item level-1" data-unique="6-pelayanan-kunjungan">
                    <a href="#6-pelayanan-kunjungan">6. Pelayanan & Kunjungan</a>
                </li>
                                    <ul id="tocify-subheader-6-pelayanan-kunjungan" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-GETapi-v1-monitoring-mpasi-balita--id-">
                                <a href="#6-pelayanan-kunjungan-GETapi-v1-monitoring-mpasi-balita--id-">Lihat Riwayat Evaluasi MPASI</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-POSTapi-v1-monitoring-mpasi">
                                <a href="#6-pelayanan-kunjungan-POSTapi-v1-monitoring-mpasi">Catat Evaluasi MPASI Baru</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-PUTapi-v1-monitoring-mpasi--id-">
                                <a href="#6-pelayanan-kunjungan-PUTapi-v1-monitoring-mpasi--id-">Perbarui Evaluasi MPASI</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-DELETEapi-v1-monitoring-mpasi--id-">
                                <a href="#6-pelayanan-kunjungan-DELETEapi-v1-monitoring-mpasi--id-">Hapus Evaluasi MPASI</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-GETapi-v1-antrean-hari-ini">
                                <a href="#6-pelayanan-kunjungan-GETapi-v1-antrean-hari-ini">Semua Antrean (Hari Ini)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-GETapi-v1-antrean-mangkir">
                                <a href="#6-pelayanan-kunjungan-GETapi-v1-antrean-mangkir">Daftar Sasaran Mangkir</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-GETapi-v1-kunjungan-balita--id-">
                                <a href="#6-pelayanan-kunjungan-GETapi-v1-kunjungan-balita--id-">Detail Kunjungan Balita</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-POSTapi-v1-kunjungan-balita-check-in">
                                <a href="#6-pelayanan-kunjungan-POSTapi-v1-kunjungan-balita-check-in">Langkah 1: Pendaftaran (Check-in)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-DELETEapi-v1-kunjungan-balita--id-">
                                <a href="#6-pelayanan-kunjungan-DELETEapi-v1-kunjungan-balita--id-">Membatalkan Pendaftaran Kunjungan (Hapus Check-in)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-balita--id--ukur">
                                <a href="#6-pelayanan-kunjungan-PUTapi-v1-kunjungan-balita--id--ukur">Langkah 2: Pengukuran Antropometri</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-balita--id--catat">
                                <a href="#6-pelayanan-kunjungan-PUTapi-v1-kunjungan-balita--id--catat">Langkah 3: Pencatatan Buku KIA / KMS</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-balita--id--tindakan">
                                <a href="#6-pelayanan-kunjungan-PUTapi-v1-kunjungan-balita--id--tindakan">Langkah 4: Pelayanan Kesehatan (Tindakan Medis)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-balita--id--edukasi">
                                <a href="#6-pelayanan-kunjungan-PUTapi-v1-kunjungan-balita--id--edukasi">Langkah 5: Edukasi & Penyuluhan</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-balita--id--mulai-sweeping">
                                <a href="#6-pelayanan-kunjungan-PUTapi-v1-kunjungan-balita--id--mulai-sweeping">Memulai Kunjungan Rumah / Sweeping</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-GETapi-v1-kunjungan-bumil--id-">
                                <a href="#6-pelayanan-kunjungan-GETapi-v1-kunjungan-bumil--id-">Detail Kunjungan Ibu Hamil (ANC)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-POSTapi-v1-kunjungan-bumil-check-in">
                                <a href="#6-pelayanan-kunjungan-POSTapi-v1-kunjungan-bumil-check-in">Langkah 1: Pendaftaran (Check-in)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-DELETEapi-v1-kunjungan-bumil--id-">
                                <a href="#6-pelayanan-kunjungan-DELETEapi-v1-kunjungan-bumil--id-">Membatalkan Pendaftaran Kunjungan (Hapus Check-in)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-bumil--id--ukur">
                                <a href="#6-pelayanan-kunjungan-PUTapi-v1-kunjungan-bumil--id--ukur">Langkah 2: Pengukuran Antropometri</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-bumil--id--catat">
                                <a href="#6-pelayanan-kunjungan-PUTapi-v1-kunjungan-bumil--id--catat">Langkah 3: Pencatatan Buku KIA / KMS</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-bumil--id--tindakan">
                                <a href="#6-pelayanan-kunjungan-PUTapi-v1-kunjungan-bumil--id--tindakan">Langkah 4: Pelayanan Kesehatan (Tindakan Medis)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-bumil--id--edukasi">
                                <a href="#6-pelayanan-kunjungan-PUTapi-v1-kunjungan-bumil--id--edukasi">Langkah 5: Edukasi & Penyuluhan</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-bumil--id--mulai-sweeping">
                                <a href="#6-pelayanan-kunjungan-PUTapi-v1-kunjungan-bumil--id--mulai-sweeping">Memulai Kunjungan Rumah / Sweeping</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-GETapi-v1-kunjungan-nifas--id-">
                                <a href="#6-pelayanan-kunjungan-GETapi-v1-kunjungan-nifas--id-">Detail Kunjungan Nifas</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-POSTapi-v1-kunjungan-nifas-check-in">
                                <a href="#6-pelayanan-kunjungan-POSTapi-v1-kunjungan-nifas-check-in">Langkah 1: Pendaftaran (Check-in)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-DELETEapi-v1-kunjungan-nifas--id-">
                                <a href="#6-pelayanan-kunjungan-DELETEapi-v1-kunjungan-nifas--id-">Membatalkan Pendaftaran Kunjungan (Hapus Check-in)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-nifas--id--ukur">
                                <a href="#6-pelayanan-kunjungan-PUTapi-v1-kunjungan-nifas--id--ukur">Langkah 2: Pengukuran Antropometri</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-nifas--id--catat">
                                <a href="#6-pelayanan-kunjungan-PUTapi-v1-kunjungan-nifas--id--catat">Langkah 3: Pencatatan Buku KIA / KMS</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-nifas--id--tindakan">
                                <a href="#6-pelayanan-kunjungan-PUTapi-v1-kunjungan-nifas--id--tindakan">Langkah 4: Pelayanan Kesehatan (Tindakan Medis)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-nifas--id--edukasi">
                                <a href="#6-pelayanan-kunjungan-PUTapi-v1-kunjungan-nifas--id--edukasi">Langkah 5: Edukasi & Penyuluhan</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-nifas--id--mulai-sweeping">
                                <a href="#6-pelayanan-kunjungan-PUTapi-v1-kunjungan-nifas--id--mulai-sweeping">Memulai Kunjungan Rumah / Sweeping</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-7-ekspor" class="tocify-header">
                <li class="tocify-item level-1" data-unique="7-ekspor">
                    <a href="#7-ekspor">7. Ekspor</a>
                </li>
                                    <ul id="tocify-subheader-7-ekspor" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="7-ekspor-GETapi-v1-export-eppgbm-format-1-balita-identitas">
                                <a href="#7-ekspor-GETapi-v1-export-eppgbm-format-1-balita-identitas">Format 1: Registrasi Balita</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="7-ekspor-GETapi-v1-export-eppgbm-format-2-balita-ukur">
                                <a href="#7-ekspor-GETapi-v1-export-eppgbm-format-2-balita-ukur">Format 2: Pengukuran Balita</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="7-ekspor-GETapi-v1-export-eppgbm-format-3-balita-mpasi">
                                <a href="#7-ekspor-GETapi-v1-export-eppgbm-format-3-balita-mpasi">Format 4: Intervensi/MPASI Balita</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="7-ekspor-GETapi-v1-export-eppgbm-format-4-bumil-identitas">
                                <a href="#7-ekspor-GETapi-v1-export-eppgbm-format-4-bumil-identitas">Format 5: Identitas Bumil</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="7-ekspor-GETapi-v1-export-eppgbm-format-5-bumil-anc">
                                <a href="#7-ekspor-GETapi-v1-export-eppgbm-format-5-bumil-anc">Format 3: Kunjungan ANC Bumil</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="7-ekspor-GETapi-v1-export-eppgbm-format-6-nifas">
                                <a href="#7-ekspor-GETapi-v1-export-eppgbm-format-6-nifas">Format 6: Kunjungan Nifas / PNC</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-8-riwayat-aktivitas" class="tocify-header">
                <li class="tocify-item level-1" data-unique="8-riwayat-aktivitas">
                    <a href="#8-riwayat-aktivitas">8. Riwayat Aktivitas</a>
                </li>
                                    <ul id="tocify-subheader-8-riwayat-aktivitas" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="8-riwayat-aktivitas-GETapi-v1-audit-log">
                                <a href="#8-riwayat-aktivitas-GETapi-v1-audit-log">Lihat Semua Log Aktivitas</a>
                            </li>
                                                                        </ul>
                            </ul>
            </div>

    <ul class="toc-footer" id="toc-footer">
                    <li style="padding-bottom: 5px;"><a href="{{ route("scribe.postman") }}">View Postman collection</a></li>
                            <li style="padding-bottom: 5px;"><a href="{{ route("scribe.openapi") }}">View OpenAPI spec</a></li>
                <li><a href="http://github.com/knuckleswtf/scribe">Documentation powered by Scribe ✍</a></li>
    </ul>

    <ul class="toc-footer" id="last-updated">
        <li>Last updated: October 6, 2026</li>
    </ul>
</div>

<div class="page-wrapper">
    <div class="dark-box"></div>
    <div class="content">
        <h1 id="introduction">Introduction</h1>
<p>Dokumentasi resmi API SIPOSYA (Sistem Informasi Posyandu)</p>
<aside>
    <strong>Base URL</strong>: <code>http://api-posyandu-ilp.test</code>
</aside>
<pre><code>Selamat datang di dokumentasi API SIPOSYA. API ini dikunci menggunakan **Laravel Sanctum**.

&lt;aside&gt;
Untuk menggunakan API ini, Anda memerlukan Bearer Token. 
Gunakan endpoint `POST /api/v1/auth/login` untuk mendapatkan token.
&lt;/aside&gt;

### Standar Kode Status HTTP (Global Responses)
API ini menggunakan standar kode status HTTP berikut untuk mengindikasikan keberhasilan atau kegagalan sebuah permintaan:
- **`200 OK` / `201 Created`**: Permintaan berhasil diproses.
- **`401 Unauthorized`**: Kredensial tidak valid, token kedaluwarsa, atau Anda belum login.
- **`403 Forbidden`**: Anda sudah login, tetapi peran (*Role*) Anda tidak memiliki akses untuk melakukan aksi ini atau mengakses data di luar wilayah Anda.
- **`404 Not Found`**: Data atau sumber daya yang Anda minta (berdasarkan ID parameter) tidak ditemukan di database.
- **`422 Unprocessable Entity`**: Permintaan ditolak karena gagal melewati validasi aturan form atau aturan bisnis spesifik.
- **`500 Internal Server Error`**: Terjadi masalah di sisi *server* atau kesalahan eksekusi database.</code></pre>

        <h1 id="authenticating-requests">Authenticating requests</h1>
<p>To authenticate requests, include an <strong><code>Authorization</code></strong> header with the value <strong><code>"Bearer {YOUR_AUTH_KEY}"</code></strong>.</p>
<p>All authenticated endpoints are marked with a <code>requires authentication</code> badge in the documentation below.</p>
<p>You can retrieve your token by visiting your dashboard and clicking <b>Generate API token</b>.</p>

        <h1 id="1-autentikasi-profil">1. Autentikasi & Profil</h1>

    <p>Endpoint dasar untuk proses otentikasi (login/logout) dan manajemen sesi pengguna.</p>

                                <h2 id="1-autentikasi-profil-POSTapi-v1-auth-login">Login Pengguna</h2>

<p>
</p>

<aside class="notice">Hak Akses: <b>Publik (Tanpa Token)</b></aside>
<p>Autentikasi pengguna menggunakan kredensial (Username &amp; Password).
Endpoint ini tidak memerlukan token (Public). Mengembalikan Bearer Token untuk akses selanjutnya.</p>

<span id="example-requests-POSTapi-v1-auth-login">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://api-posyandu-ilp.test/api/v1/auth/login" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"username\": \"bidan_rani\",
    \"password\": \"secret123\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/auth/login"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "username": "bidan_rani",
    "password": "secret123"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-auth-login">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Login berhasil.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Username atau password salah.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-auth-login" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-auth-login"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-auth-login"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-auth-login" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-auth-login">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-auth-login" data-method="POST"
      data-path="api/v1/auth/login"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-auth-login', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-auth-login"
                    onclick="tryItOut('POSTapi-v1-auth-login');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-auth-login"
                    onclick="cancelTryOut('POSTapi-v1-auth-login');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-auth-login"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/auth/login</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-auth-login"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-auth-login"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>username</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="username"                data-endpoint="POSTapi-v1-auth-login"
               value="bidan_rani"
               data-component="body">
    <br>
<p>Username kader/bidan/nakes/admin. Example: <code>bidan_rani</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-v1-auth-login"
               value="secret123"
               data-component="body">
    <br>
<p>Kata sandi pengguna. Example: <code>secret123</code></p>
        </div>
        </form>

                    <h2 id="1-autentikasi-profil-GETapi-v1-auth-me">Cek Profil (Me)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Semua Role</b></aside>
<p>Mengambil informasi lengkap profil pengguna yang sedang login saat ini.
Sudah termasuk relasi Posyandu dan Nagari tempat petugas ditugaskan.</p>

<span id="example-requests-GETapi-v1-auth-me">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/auth/me" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/auth/me"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-auth-me">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;data&quot;: {}
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-auth-me" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-auth-me"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-auth-me"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-auth-me" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-auth-me">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-auth-me" data-method="GET"
      data-path="api/v1/auth/me"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-auth-me', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-auth-me"
                    onclick="tryItOut('GETapi-v1-auth-me');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-auth-me"
                    onclick="cancelTryOut('GETapi-v1-auth-me');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-auth-me"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/auth/me</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-auth-me"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-auth-me"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-auth-me"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="1-autentikasi-profil-POSTapi-v1-auth-logout">Logout (Keluar)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Semua Role</b></aside>
<p>Menghancurkan token pengguna saat ini. Pengguna harus login ulang setelah memanggil endpoint ini.</p>

<span id="example-requests-POSTapi-v1-auth-logout">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://api-posyandu-ilp.test/api/v1/auth/logout" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"reason\": \"manual\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/auth/logout"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "reason": "manual"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-auth-logout">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Logout berhasil.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-auth-logout" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-auth-logout"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-auth-logout"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-auth-logout" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-auth-logout">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-auth-logout" data-method="POST"
      data-path="api/v1/auth/logout"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-auth-logout', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-auth-logout"
                    onclick="tryItOut('POSTapi-v1-auth-logout');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-auth-logout"
                    onclick="cancelTryOut('POSTapi-v1-auth-logout');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-auth-logout"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/auth/logout</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-auth-logout"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-auth-logout"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-auth-logout"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>reason</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="reason"                data-endpoint="POSTapi-v1-auth-logout"
               value="manual"
               data-component="body">
    <br>
<p>nullable Alasan logout (manual/idle_timeout). Default: manual. Example: <code>manual</code></p>
        </div>
        </form>

                    <h2 id="1-autentikasi-profil-POSTapi-v1-auth-logout-all">Logout Semua Perangkat</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Semua Role</b></aside>
<p>Menghancurkan seluruh token pengguna yang aktif di semua perangkat.</p>

<span id="example-requests-POSTapi-v1-auth-logout-all">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://api-posyandu-ilp.test/api/v1/auth/logout-all" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/auth/logout-all"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-auth-logout-all">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Berhasil keluar dari semua perangkat.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-auth-logout-all" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-auth-logout-all"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-auth-logout-all"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-auth-logout-all" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-auth-logout-all">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-auth-logout-all" data-method="POST"
      data-path="api/v1/auth/logout-all"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-auth-logout-all', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-auth-logout-all"
                    onclick="tryItOut('POSTapi-v1-auth-logout-all');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-auth-logout-all"
                    onclick="cancelTryOut('POSTapi-v1-auth-logout-all');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-auth-logout-all"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/auth/logout-all</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-auth-logout-all"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-auth-logout-all"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-auth-logout-all"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="1-autentikasi-profil-PUTapi-v1-auth-profile">Ubah Profil</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Semua Role</b></aside>
<p>Memperbarui profil pengguna yang sedang login.</p>

<span id="example-requests-PUTapi-v1-auth-profile">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/auth/profile" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"nama_lengkap\": \"Bidan Rani\",
    \"username\": \"bidan_rani\",
    \"nip\": \"198001012005012001\",
    \"jenis_kelamin\": \"P\",
    \"no_hp\": \"081234567890\",
    \"alamat_lengkap\": \"architecto\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/auth/profile"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "nama_lengkap": "Bidan Rani",
    "username": "bidan_rani",
    "nip": "198001012005012001",
    "jenis_kelamin": "P",
    "no_hp": "081234567890",
    "alamat_lengkap": "architecto"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-auth-profile">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Profil berhasil diperbarui.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data tidak valid.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-auth-profile" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-auth-profile"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-auth-profile"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-auth-profile" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-auth-profile">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-auth-profile" data-method="PUT"
      data-path="api/v1/auth/profile"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-auth-profile', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-auth-profile"
                    onclick="tryItOut('PUTapi-v1-auth-profile');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-auth-profile"
                    onclick="cancelTryOut('PUTapi-v1-auth-profile');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-auth-profile"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/auth/profile</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-auth-profile"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-auth-profile"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-auth-profile"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nama_lengkap</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nama_lengkap"                data-endpoint="PUTapi-v1-auth-profile"
               value="Bidan Rani"
               data-component="body">
    <br>
<p>Nama lengkap pengguna. Example: <code>Bidan Rani</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>username</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="username"                data-endpoint="PUTapi-v1-auth-profile"
               value="bidan_rani"
               data-component="body">
    <br>
<p>Username untuk login. Harus unik. Example: <code>bidan_rani</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nip</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nip"                data-endpoint="PUTapi-v1-auth-profile"
               value="198001012005012001"
               data-component="body">
    <br>
<p>nullable NIP pegawai jika ada. Example: <code>198001012005012001</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>jenis_kelamin</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="jenis_kelamin"                data-endpoint="PUTapi-v1-auth-profile"
               value="P"
               data-component="body">
    <br>
<p>nullable Jenis kelamin (L/P). Example: <code>P</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>no_hp</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="no_hp"                data-endpoint="PUTapi-v1-auth-profile"
               value="081234567890"
               data-component="body">
    <br>
<p>nullable Nomor handphone. Example: <code>081234567890</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>alamat_lengkap</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="alamat_lengkap"                data-endpoint="PUTapi-v1-auth-profile"
               value="architecto"
               data-component="body">
    <br>
<p>nullable Alamat tempat tinggal. Example: <code>architecto</code></p>
        </div>
        </form>

                    <h2 id="1-autentikasi-profil-PUTapi-v1-auth-password">Ubah Kata Sandi</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Semua Role</b></aside>
<p>Mengganti kata sandi pengguna yang sedang login.
Diperlukan konfirmasi kata sandi baru (<code>new_password_confirmation</code>).</p>

<span id="example-requests-PUTapi-v1-auth-password">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/auth/password" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"current_password\": \"secret123\",
    \"new_password\": \"newsecret123\",
    \"new_password_confirmation\": \"newsecret123\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/auth/password"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "current_password": "secret123",
    "new_password": "newsecret123",
    "new_password_confirmation": "newsecret123"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-auth-password">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Password berhasil diubah.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Password lama salah.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-auth-password" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-auth-password"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-auth-password"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-auth-password" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-auth-password">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-auth-password" data-method="PUT"
      data-path="api/v1/auth/password"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-auth-password', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-auth-password"
                    onclick="tryItOut('PUTapi-v1-auth-password');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-auth-password"
                    onclick="cancelTryOut('PUTapi-v1-auth-password');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-auth-password"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/auth/password</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-auth-password"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-auth-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-auth-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>current_password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="current_password"                data-endpoint="PUTapi-v1-auth-password"
               value="secret123"
               data-component="body">
    <br>
<p>Kata sandi saat ini. Example: <code>secret123</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>new_password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="new_password"                data-endpoint="PUTapi-v1-auth-password"
               value="newsecret123"
               data-component="body">
    <br>
<p>Kata sandi baru (min 6 karakter). Example: <code>newsecret123</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>new_password_confirmation</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="new_password_confirmation"                data-endpoint="PUTapi-v1-auth-password"
               value="newsecret123"
               data-component="body">
    <br>
<p>Konfirmasi kata sandi baru. Example: <code>newsecret123</code></p>
        </div>
        </form>

                <h1 id="2-master-data">2. Master Data</h1>

    <p>Endpoint tertutup khusus Admin untuk mengelola data wilayah administratif Posyandu.</p>

                                <h2 id="2-master-data-GETapi-v1-master-nagari">Daftar Nagari / Desa</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Semua Role</b></aside>
<p>Menampilkan daftar Nagari beserta jumlah Posyandu yang ada di dalamnya.</p>

<span id="example-requests-GETapi-v1-master-nagari">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/master/nagari" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/master/nagari"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-master-nagari">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Data nagari berhasil dimuat.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-master-nagari" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-master-nagari"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-master-nagari"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-master-nagari" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-master-nagari">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-master-nagari" data-method="GET"
      data-path="api/v1/master/nagari"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-master-nagari', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-master-nagari"
                    onclick="tryItOut('GETapi-v1-master-nagari');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-master-nagari"
                    onclick="cancelTryOut('GETapi-v1-master-nagari');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-master-nagari"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/master/nagari</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-master-nagari"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-master-nagari"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-master-nagari"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="2-master-data-POSTapi-v1-master-nagari">Tambah Nagari</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="warning">Hak Akses: <b>Admin Mutlak</b></aside>

<span id="example-requests-POSTapi-v1-master-nagari">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://api-posyandu-ilp.test/api/v1/master/nagari" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"nama_nagari\": \"Sukamaju\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/master/nagari"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "nama_nagari": "Sukamaju"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-master-nagari">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Data Nagari berhasil ditambahkan.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Nama nagari sudah ada.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-master-nagari" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-master-nagari"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-master-nagari"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-master-nagari" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-master-nagari">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-master-nagari" data-method="POST"
      data-path="api/v1/master/nagari"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-master-nagari', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-master-nagari"
                    onclick="tryItOut('POSTapi-v1-master-nagari');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-master-nagari"
                    onclick="cancelTryOut('POSTapi-v1-master-nagari');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-master-nagari"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/master/nagari</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-master-nagari"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-master-nagari"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-master-nagari"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nama_nagari</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nama_nagari"                data-endpoint="POSTapi-v1-master-nagari"
               value="Sukamaju"
               data-component="body">
    <br>
<p>Nama Nagari. Example: <code>Sukamaju</code></p>
        </div>
        </form>

                    <h2 id="2-master-data-PUTapi-v1-master-nagari--id-">Ubah Nagari</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="warning">Hak Akses: <b>Admin Mutlak</b></aside>

<span id="example-requests-PUTapi-v1-master-nagari--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/master/nagari/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"nama_nagari\": \"Sukamaju Baru\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/master/nagari/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "nama_nagari": "Sukamaju Baru"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-master-nagari--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Data Nagari berhasil diperbarui.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Nama nagari sudah ada.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-master-nagari--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-master-nagari--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-master-nagari--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-master-nagari--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-master-nagari--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-master-nagari--id-" data-method="PUT"
      data-path="api/v1/master/nagari/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-master-nagari--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-master-nagari--id-"
                    onclick="tryItOut('PUTapi-v1-master-nagari--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-master-nagari--id-"
                    onclick="cancelTryOut('PUTapi-v1-master-nagari--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-master-nagari--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/master/nagari/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-master-nagari--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-master-nagari--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-master-nagari--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-v1-master-nagari--id-"
               value="1"
               data-component="url">
    <br>
<p>ID Nagari. Example: <code>1</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nama_nagari</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nama_nagari"                data-endpoint="PUTapi-v1-master-nagari--id-"
               value="Sukamaju Baru"
               data-component="body">
    <br>
<p>Nama Nagari baru. Example: <code>Sukamaju Baru</code></p>
        </div>
        </form>

                    <h2 id="2-master-data-DELETEapi-v1-master-nagari--id-">Hapus Nagari</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="warning">Hak Akses: <b>Admin Mutlak</b></aside>

<span id="example-requests-DELETEapi-v1-master-nagari--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://api-posyandu-ilp.test/api/v1/master/nagari/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/master/nagari/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-master-nagari--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Data Nagari berhasil dihapus.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (400):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Gagal menghapus Nagari karena masih terdapat Posyandu terkait.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-master-nagari--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-master-nagari--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-master-nagari--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-master-nagari--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-master-nagari--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-master-nagari--id-" data-method="DELETE"
      data-path="api/v1/master/nagari/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-master-nagari--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-master-nagari--id-"
                    onclick="tryItOut('DELETEapi-v1-master-nagari--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-master-nagari--id-"
                    onclick="cancelTryOut('DELETEapi-v1-master-nagari--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-master-nagari--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/master/nagari/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-master-nagari--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-master-nagari--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-master-nagari--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="DELETEapi-v1-master-nagari--id-"
               value="1"
               data-component="url">
    <br>
<p>ID Nagari. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="2-master-data-GETapi-v1-master-posyandu">Daftar Seluruh Posyandu</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Semua Role</b></aside>
<p>Menampilkan daftar posyandu yang ada di seluruh kecamatan (bersifat global dan terbuka).</p>

<span id="example-requests-GETapi-v1-master-posyandu">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/master/posyandu?search=Mawar&amp;nagari_id=1&amp;page=1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/master/posyandu"
);

const params = {
    "search": "Mawar",
    "nagari_id": "1",
    "page": "1",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-master-posyandu">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Data posyandu berhasil dimuat.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-master-posyandu" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-master-posyandu"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-master-posyandu"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-master-posyandu" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-master-posyandu">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-master-posyandu" data-method="GET"
      data-path="api/v1/master/posyandu"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-master-posyandu', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-master-posyandu"
                    onclick="tryItOut('GETapi-v1-master-posyandu');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-master-posyandu"
                    onclick="cancelTryOut('GETapi-v1-master-posyandu');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-master-posyandu"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/master/posyandu</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-master-posyandu"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-master-posyandu"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-master-posyandu"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>search</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="search"                data-endpoint="GETapi-v1-master-posyandu"
               value="Mawar"
               data-component="query">
    <br>
<p>nullable Pencarian nama posyandu. Example: <code>Mawar</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>nagari_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="nagari_id"                data-endpoint="GETapi-v1-master-posyandu"
               value="1"
               data-component="query">
    <br>
<p>nullable Filter berdasarkan ID Nagari. Example: <code>1</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="page"                data-endpoint="GETapi-v1-master-posyandu"
               value="1"
               data-component="query">
    <br>
<p>nullable Halaman data (untuk pagination). Example: <code>1</code></p>
            </div>
                </form>

                    <h2 id="2-master-data-GETapi-v1-master-posyandu--id-">Detail Posyandu</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Semua Role</b></aside>

<span id="example-requests-GETapi-v1-master-posyandu--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/master/posyandu/16" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/master/posyandu/16"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-master-posyandu--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Data posyandu berhasil dimuat.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-master-posyandu--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-master-posyandu--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-master-posyandu--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-master-posyandu--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-master-posyandu--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-master-posyandu--id-" data-method="GET"
      data-path="api/v1/master/posyandu/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-master-posyandu--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-master-posyandu--id-"
                    onclick="tryItOut('GETapi-v1-master-posyandu--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-master-posyandu--id-"
                    onclick="cancelTryOut('GETapi-v1-master-posyandu--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-master-posyandu--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/master/posyandu/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-master-posyandu--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-master-posyandu--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-master-posyandu--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-v1-master-posyandu--id-"
               value="16"
               data-component="url">
    <br>
<p>ID Posyandu. Example: <code>16</code></p>
            </div>
                    </form>

                    <h2 id="2-master-data-POSTapi-v1-master-posyandu">Tambah Posyandu Baru</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="warning">Hak Akses: <b>Admin Mutlak</b></aside>

<span id="example-requests-POSTapi-v1-master-posyandu">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://api-posyandu-ilp.test/api/v1/master/posyandu" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"nama_posyandu\": \"architecto\",
    \"alamat_lengkap\": \"architecto\",
    \"nagari_id\": 16
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/master/posyandu"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "nama_posyandu": "architecto",
    "alamat_lengkap": "architecto",
    "nagari_id": 16
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-master-posyandu">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Posyandu berhasil ditambahkan.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data tidak valid.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-master-posyandu" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-master-posyandu"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-master-posyandu"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-master-posyandu" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-master-posyandu">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-master-posyandu" data-method="POST"
      data-path="api/v1/master/posyandu"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-master-posyandu', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-master-posyandu"
                    onclick="tryItOut('POSTapi-v1-master-posyandu');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-master-posyandu"
                    onclick="cancelTryOut('POSTapi-v1-master-posyandu');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-master-posyandu"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/master/posyandu</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-master-posyandu"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-master-posyandu"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-master-posyandu"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nama_posyandu</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nama_posyandu"                data-endpoint="POSTapi-v1-master-posyandu"
               value="architecto"
               data-component="body">
    <br>
<p>Nama posyandu. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>alamat_lengkap</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="alamat_lengkap"                data-endpoint="POSTapi-v1-master-posyandu"
               value="architecto"
               data-component="body">
    <br>
<p>Alamat lengkap atau jorong posyandu. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nagari_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="nagari_id"                data-endpoint="POSTapi-v1-master-posyandu"
               value="16"
               data-component="body">
    <br>
<p>ID Nagari tempat Posyandu berada. Example: <code>16</code></p>
        </div>
        </form>

                    <h2 id="2-master-data-PUTapi-v1-master-posyandu--id-">Ubah Posyandu</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="warning">Hak Akses: <b>Admin Mutlak</b></aside>

<span id="example-requests-PUTapi-v1-master-posyandu--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/master/posyandu/16" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"nama_posyandu\": \"architecto\",
    \"alamat_lengkap\": \"architecto\",
    \"nagari_id\": 16
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/master/posyandu/16"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "nama_posyandu": "architecto",
    "alamat_lengkap": "architecto",
    "nagari_id": 16
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-master-posyandu--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Posyandu berhasil diubah.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data tidak valid.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-master-posyandu--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-master-posyandu--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-master-posyandu--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-master-posyandu--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-master-posyandu--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-master-posyandu--id-" data-method="PUT"
      data-path="api/v1/master/posyandu/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-master-posyandu--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-master-posyandu--id-"
                    onclick="tryItOut('PUTapi-v1-master-posyandu--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-master-posyandu--id-"
                    onclick="cancelTryOut('PUTapi-v1-master-posyandu--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-master-posyandu--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/master/posyandu/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-master-posyandu--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-master-posyandu--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-master-posyandu--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-v1-master-posyandu--id-"
               value="16"
               data-component="url">
    <br>
<p>ID Posyandu. Example: <code>16</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nama_posyandu</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nama_posyandu"                data-endpoint="PUTapi-v1-master-posyandu--id-"
               value="architecto"
               data-component="body">
    <br>
<p>Nama posyandu. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>alamat_lengkap</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="alamat_lengkap"                data-endpoint="PUTapi-v1-master-posyandu--id-"
               value="architecto"
               data-component="body">
    <br>
<p>Alamat lengkap posyandu. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nagari_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="nagari_id"                data-endpoint="PUTapi-v1-master-posyandu--id-"
               value="16"
               data-component="body">
    <br>
<p>ID Nagari tempat Posyandu berada. Example: <code>16</code></p>
        </div>
        </form>

                    <h2 id="2-master-data-DELETEapi-v1-master-posyandu--id-">Hapus Posyandu</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="warning">Hak Akses: <b>Admin Mutlak</b></aside>
Posyandu tidak bisa dihapus jika masih ada petugas atau data yang terikat.

<span id="example-requests-DELETEapi-v1-master-posyandu--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://api-posyandu-ilp.test/api/v1/master/posyandu/16" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/master/posyandu/16"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-master-posyandu--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Posyandu berhasil dihapus.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Gagal menghapus. Masih ada data sasaran Balita/Ibu Hamil atau Petugas yang terdaftar di Posyandu ini.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-master-posyandu--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-master-posyandu--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-master-posyandu--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-master-posyandu--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-master-posyandu--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-master-posyandu--id-" data-method="DELETE"
      data-path="api/v1/master/posyandu/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-master-posyandu--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-master-posyandu--id-"
                    onclick="tryItOut('DELETEapi-v1-master-posyandu--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-master-posyandu--id-"
                    onclick="cancelTryOut('DELETEapi-v1-master-posyandu--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-master-posyandu--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/master/posyandu/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-master-posyandu--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-master-posyandu--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-master-posyandu--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="DELETEapi-v1-master-posyandu--id-"
               value="16"
               data-component="url">
    <br>
<p>ID Posyandu. Example: <code>16</code></p>
            </div>
                    </form>

                    <h2 id="2-master-data-GETapi-v1-master-user">Daftar Akun Petugas</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Admin, Koordinator</b></aside>
Menampilkan daftar seluruh akun petugas posyandu.

<span id="example-requests-GETapi-v1-master-user">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/master/user?search=Bidan&amp;role=kader&amp;posyandu_id=1&amp;limit=15" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/master/user"
);

const params = {
    "search": "Bidan",
    "role": "kader",
    "posyandu_id": "1",
    "limit": "15",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-master-user">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Daftar pengguna berhasil dimuat.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-master-user" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-master-user"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-master-user"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-master-user" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-master-user">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-master-user" data-method="GET"
      data-path="api/v1/master/user"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-master-user', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-master-user"
                    onclick="tryItOut('GETapi-v1-master-user');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-master-user"
                    onclick="cancelTryOut('GETapi-v1-master-user');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-master-user"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/master/user</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-master-user"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-master-user"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-master-user"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>search</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="search"                data-endpoint="GETapi-v1-master-user"
               value="Bidan"
               data-component="query">
    <br>
<p>nullable Pencarian berdasarkan nama atau username. Example: <code>Bidan</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>role</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="role"                data-endpoint="GETapi-v1-master-user"
               value="kader"
               data-component="query">
    <br>
<p>nullable Filter berdasarkan role petugas. Example: <code>kader</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>posyandu_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="posyandu_id"                data-endpoint="GETapi-v1-master-user"
               value="1"
               data-component="query">
    <br>
<p>nullable Filter berdasarkan penugasan Posyandu. Example: <code>1</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>limit</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="limit"                data-endpoint="GETapi-v1-master-user"
               value="15"
               data-component="query">
    <br>
<p>nullable Batasan jumlah data per halaman. Example: <code>15</code></p>
            </div>
                </form>

                    <h2 id="2-master-data-POSTapi-v1-master-user">Registrasi Akun Petugas Baru</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="warning">Hak Akses: <b>Admin Mutlak</b></aside>
Membuat akun baru dan mengaitkannya dengan Posyandu tertentu.

<span id="example-requests-POSTapi-v1-master-user">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://api-posyandu-ilp.test/api/v1/master/user" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"nip\": \"architecto\",
    \"username\": \"architecto\",
    \"password\": \"|]|{+-\",
    \"nama_lengkap\": \"architecto\",
    \"jenis_kelamin\": \"architecto\",
    \"no_hp\": \"architecto\",
    \"alamat_lengkap\": \"architecto\",
    \"role\": \"architecto\",
    \"posyandu_ids\": [
        1,
        2
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/master/user"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "nip": "architecto",
    "username": "architecto",
    "password": "|]|{+-",
    "nama_lengkap": "architecto",
    "jenis_kelamin": "architecto",
    "no_hp": "architecto",
    "alamat_lengkap": "architecto",
    "role": "architecto",
    "posyandu_ids": [
        1,
        2
    ]
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-master-user">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Akun berhasil dibuat.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data tidak valid.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-master-user" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-master-user"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-master-user"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-master-user" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-master-user">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-master-user" data-method="POST"
      data-path="api/v1/master/user"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-master-user', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-master-user"
                    onclick="tryItOut('POSTapi-v1-master-user');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-master-user"
                    onclick="cancelTryOut('POSTapi-v1-master-user');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-master-user"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/master/user</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-master-user"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-master-user"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-master-user"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nip</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nip"                data-endpoint="POSTapi-v1-master-user"
               value="architecto"
               data-component="body">
    <br>
<p>nullable NIP Pegawai. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>username</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="username"                data-endpoint="POSTapi-v1-master-user"
               value="architecto"
               data-component="body">
    <br>
<p>Username unik untuk login. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-v1-master-user"
               value="|]|{+-"
               data-component="body">
    <br>
<p>Kata sandi minimal 6 karakter. Example: <code>|]|{+-</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nama_lengkap</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nama_lengkap"                data-endpoint="POSTapi-v1-master-user"
               value="architecto"
               data-component="body">
    <br>
<p>Nama lengkap petugas. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>jenis_kelamin</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="jenis_kelamin"                data-endpoint="POSTapi-v1-master-user"
               value="architecto"
               data-component="body">
    <br>
<p>Jenis kelamin (L/P). Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>no_hp</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="no_hp"                data-endpoint="POSTapi-v1-master-user"
               value="architecto"
               data-component="body">
    <br>
<p>nullable Nomor handphone aktif. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>alamat_lengkap</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="alamat_lengkap"                data-endpoint="POSTapi-v1-master-user"
               value="architecto"
               data-component="body">
    <br>
<p>nullable Alamat lengkap tinggal. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>role</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="role"                data-endpoint="POSTapi-v1-master-user"
               value="architecto"
               data-component="body">
    <br>
<p>Peran petugas (admin/kader/nakes/bidan/petugas_gizi/dll). Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>posyandu_ids</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="posyandu_ids[0]"                data-endpoint="POSTapi-v1-master-user"
               data-component="body">
        <input type="text" style="display: none"
               name="posyandu_ids[1]"                data-endpoint="POSTapi-v1-master-user"
               data-component="body">
    <br>
<p>nullable Array ID Posyandu tempat bertugas (wajib bagi kader &amp; bidan).</p>
        </div>
        </form>

                    <h2 id="2-master-data-GETapi-v1-master-user--id-">Detail Akun Petugas</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="warning">Hak Akses: <b>Admin Mutlak</b></aside>

<span id="example-requests-GETapi-v1-master-user--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/master/user/16" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/master/user/16"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-master-user--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Detail pengguna berhasil dimuat.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-master-user--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-master-user--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-master-user--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-master-user--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-master-user--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-master-user--id-" data-method="GET"
      data-path="api/v1/master/user/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-master-user--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-master-user--id-"
                    onclick="tryItOut('GETapi-v1-master-user--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-master-user--id-"
                    onclick="cancelTryOut('GETapi-v1-master-user--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-master-user--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/master/user/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-master-user--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-master-user--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-master-user--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-v1-master-user--id-"
               value="16"
               data-component="url">
    <br>
<p>ID Pengguna. Example: <code>16</code></p>
            </div>
                    </form>

                    <h2 id="2-master-data-PUTapi-v1-master-user--id-">Revisi Akun Petugas</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="warning">Hak Akses: <b>Admin Mutlak</b></aside>
Dapat mengubah role dan memindahkan penempatan Posyandu petugas.

<span id="example-requests-PUTapi-v1-master-user--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/master/user/16" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"nip\": \"architecto\",
    \"username\": \"architecto\",
    \"password\": \"|]|{+-\",
    \"nama_lengkap\": \"architecto\",
    \"jenis_kelamin\": \"architecto\",
    \"no_hp\": \"architecto\",
    \"alamat_lengkap\": \"architecto\",
    \"role\": \"architecto\",
    \"posyandu_ids\": [
        \"architecto\"
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/master/user/16"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "nip": "architecto",
    "username": "architecto",
    "password": "|]|{+-",
    "nama_lengkap": "architecto",
    "jenis_kelamin": "architecto",
    "no_hp": "architecto",
    "alamat_lengkap": "architecto",
    "role": "architecto",
    "posyandu_ids": [
        "architecto"
    ]
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-master-user--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Akun berhasil diperbarui.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data tidak valid.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-master-user--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-master-user--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-master-user--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-master-user--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-master-user--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-master-user--id-" data-method="PUT"
      data-path="api/v1/master/user/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-master-user--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-master-user--id-"
                    onclick="tryItOut('PUTapi-v1-master-user--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-master-user--id-"
                    onclick="cancelTryOut('PUTapi-v1-master-user--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-master-user--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/master/user/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-master-user--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-master-user--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-master-user--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-v1-master-user--id-"
               value="16"
               data-component="url">
    <br>
<p>ID Pengguna. Example: <code>16</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nip</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nip"                data-endpoint="PUTapi-v1-master-user--id-"
               value="architecto"
               data-component="body">
    <br>
<p>nullable NIP Pegawai. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>username</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="username"                data-endpoint="PUTapi-v1-master-user--id-"
               value="architecto"
               data-component="body">
    <br>
<p>Username unik untuk login. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="PUTapi-v1-master-user--id-"
               value="|]|{+-"
               data-component="body">
    <br>
<p>nullable Kosongkan jika tidak ingin ganti password. Example: <code>|]|{+-</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nama_lengkap</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nama_lengkap"                data-endpoint="PUTapi-v1-master-user--id-"
               value="architecto"
               data-component="body">
    <br>
<p>Nama lengkap petugas. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>jenis_kelamin</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="jenis_kelamin"                data-endpoint="PUTapi-v1-master-user--id-"
               value="architecto"
               data-component="body">
    <br>
<p>Jenis kelamin (L/P). Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>no_hp</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="no_hp"                data-endpoint="PUTapi-v1-master-user--id-"
               value="architecto"
               data-component="body">
    <br>
<p>nullable Nomor handphone aktif. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>alamat_lengkap</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="alamat_lengkap"                data-endpoint="PUTapi-v1-master-user--id-"
               value="architecto"
               data-component="body">
    <br>
<p>nullable Alamat lengkap tinggal. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>role</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="role"                data-endpoint="PUTapi-v1-master-user--id-"
               value="architecto"
               data-component="body">
    <br>
<p>Peran petugas. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>posyandu_ids</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="posyandu_ids[0]"                data-endpoint="PUTapi-v1-master-user--id-"
               data-component="body">
        <input type="text" style="display: none"
               name="posyandu_ids[1]"                data-endpoint="PUTapi-v1-master-user--id-"
               data-component="body">
    <br>
<p>nullable Array ID Posyandu tempat bertugas.</p>
        </div>
        </form>

                    <h2 id="2-master-data-DELETEapi-v1-master-user--id-">Hapus Akun Petugas</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="warning">Hak Akses: <b>Admin Mutlak</b></aside>

<span id="example-requests-DELETEapi-v1-master-user--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://api-posyandu-ilp.test/api/v1/master/user/16" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/master/user/16"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-master-user--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Akun pengguna berhasil dihapus.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-master-user--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-master-user--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-master-user--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-master-user--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-master-user--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-master-user--id-" data-method="DELETE"
      data-path="api/v1/master/user/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-master-user--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-master-user--id-"
                    onclick="tryItOut('DELETEapi-v1-master-user--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-master-user--id-"
                    onclick="cancelTryOut('DELETEapi-v1-master-user--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-master-user--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/master/user/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-master-user--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-master-user--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-master-user--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="DELETEapi-v1-master-user--id-"
               value="16"
               data-component="url">
    <br>
<p>ID Pengguna. Example: <code>16</code></p>
            </div>
                    </form>

                <h1 id="3-dasbor">3. Dasbor</h1>

    <p>Endpoint untuk melihat ringkasan statistik dan metrik kinerja (D/S) Posyandu.</p>

                                <h2 id="3-dasbor-GETapi-v1-dashboard-statistik-sasaran">Statistik Total Sasaran</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Kepala Puskesmas, Koordinator (Global), Bidan (Lokal)</b></aside>
<p>Mengembalikan agregat total populasi balita &amp; bumil per Nagari.
Bidan hanya dapat melihat statistik Nagari di mana mereka ditugaskan.
Kepala Puskesmas dan Koordinator dapat melihat seluruh data agregat se-Kecamatan (Tingkat Puskesmas).</p>

<span id="example-requests-GETapi-v1-dashboard-statistik-sasaran">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/dashboard/statistik-sasaran?bulan=6&amp;tahun=2026" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"bulan\": 4,
    \"tahun\": 22
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/dashboard/statistik-sasaran"
);

const params = {
    "bulan": "6",
    "tahun": "2026",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "bulan": 4,
    "tahun": 22
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-dashboard-statistik-sasaran">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Statistik populasi sasaran berhasil dimuat.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-dashboard-statistik-sasaran" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-dashboard-statistik-sasaran"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-dashboard-statistik-sasaran"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-dashboard-statistik-sasaran" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-dashboard-statistik-sasaran">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-dashboard-statistik-sasaran" data-method="GET"
      data-path="api/v1/dashboard/statistik-sasaran"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-dashboard-statistik-sasaran', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-dashboard-statistik-sasaran"
                    onclick="tryItOut('GETapi-v1-dashboard-statistik-sasaran');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-dashboard-statistik-sasaran"
                    onclick="cancelTryOut('GETapi-v1-dashboard-statistik-sasaran');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-dashboard-statistik-sasaran"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/dashboard/statistik-sasaran</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-dashboard-statistik-sasaran"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-dashboard-statistik-sasaran"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-dashboard-statistik-sasaran"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>bulan</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="bulan"                data-endpoint="GETapi-v1-dashboard-statistik-sasaran"
               value="6"
               data-component="query">
    <br>
<p>nullable Filter bulan (1-12). Example: <code>6</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>tahun</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="tahun"                data-endpoint="GETapi-v1-dashboard-statistik-sasaran"
               value="2026"
               data-component="query">
    <br>
<p>nullable Filter tahun (YYYY). Example: <code>2026</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>bulan</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="bulan"                data-endpoint="GETapi-v1-dashboard-statistik-sasaran"
               value="4"
               data-component="body">
    <br>
<p>Must be at least 1. Must not be greater than 12. Example: <code>4</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tahun</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="tahun"                data-endpoint="GETapi-v1-dashboard-statistik-sasaran"
               value="22"
               data-component="body">
    <br>
<p>Must be at least 2000. Must not be greater than 2050. Example: <code>22</code></p>
        </div>
        </form>

                    <h2 id="3-dasbor-GETapi-v1-dashboard-kinerja-posyandu">Kinerja Posyandu (D/S)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Kepala Puskesmas, Koordinator (Global), Bidan (Lokal)</b></aside>
<p>Menghitung indikator keberhasilan Posyandu: D/S (Datang / Sasaran).
Menerima parameter query string opsional untuk melihat data historis.</p>

<span id="example-requests-GETapi-v1-dashboard-kinerja-posyandu">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/dashboard/kinerja-posyandu?bulan=6&amp;tahun=2026" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"bulan\": 4,
    \"tahun\": 22
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/dashboard/kinerja-posyandu"
);

const params = {
    "bulan": "6",
    "tahun": "2026",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "bulan": 4,
    "tahun": 22
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-dashboard-kinerja-posyandu">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Kinerja tingkat kehadiran (D/S) berhasil dimuat.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data tidak valid.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-dashboard-kinerja-posyandu" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-dashboard-kinerja-posyandu"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-dashboard-kinerja-posyandu"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-dashboard-kinerja-posyandu" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-dashboard-kinerja-posyandu">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-dashboard-kinerja-posyandu" data-method="GET"
      data-path="api/v1/dashboard/kinerja-posyandu"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-dashboard-kinerja-posyandu', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-dashboard-kinerja-posyandu"
                    onclick="tryItOut('GETapi-v1-dashboard-kinerja-posyandu');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-dashboard-kinerja-posyandu"
                    onclick="cancelTryOut('GETapi-v1-dashboard-kinerja-posyandu');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-dashboard-kinerja-posyandu"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/dashboard/kinerja-posyandu</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-dashboard-kinerja-posyandu"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-dashboard-kinerja-posyandu"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-dashboard-kinerja-posyandu"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>bulan</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="bulan"                data-endpoint="GETapi-v1-dashboard-kinerja-posyandu"
               value="6"
               data-component="query">
    <br>
<p>nullable Bulan kunjungan (1-12). Jika kosong, menggunakan bulan saat ini. Example: <code>6</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>tahun</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="tahun"                data-endpoint="GETapi-v1-dashboard-kinerja-posyandu"
               value="2026"
               data-component="query">
    <br>
<p>nullable Tahun kunjungan. Jika kosong, menggunakan tahun saat ini. Example: <code>2026</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>bulan</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="bulan"                data-endpoint="GETapi-v1-dashboard-kinerja-posyandu"
               value="4"
               data-component="body">
    <br>
<p>Must be at least 1. Must not be greater than 12. Example: <code>4</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tahun</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="tahun"                data-endpoint="GETapi-v1-dashboard-kinerja-posyandu"
               value="22"
               data-component="body">
    <br>
<p>Must be at least 2000. Must not be greater than 2050. Example: <code>22</code></p>
        </div>
        </form>

                <h1 id="4-kelola-sasaran">4. Kelola Sasaran</h1>

    <p>Endpoint pembantu (helper) untuk validasi sasaran.</p>

                                <h2 id="4-kelola-sasaran-GETapi-v1-sasaran-check-nik--nik-">Cek Ketersediaan NIK Sasaran</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Bidan, Kader</b></aside>
<p>Digunakan secara realtime oleh Frontend untuk mendeteksi apakah NIK sudah digunakan,
dan apakah statusnya aktif atau terhapus (soft-deleted).</p>

<span id="example-requests-GETapi-v1-sasaran-check-nik--nik-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/sasaran/check-nik/1301021234567890" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/sasaran/check-nik/1301021234567890"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-sasaran-check-nik--nik-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;data&quot;: {
        &quot;is_exists&quot;: true,
        &quot;tipe_sasaran&quot;: &quot;balita&quot;,
        &quot;status&quot;: &quot;soft_deleted&quot;,
        &quot;nama&quot;: &quot;Budi&quot;,
        &quot;posyandu_id&quot;: 2
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (400):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;NIK tidak valid, harus 16 digit angka.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-sasaran-check-nik--nik-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-sasaran-check-nik--nik-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-sasaran-check-nik--nik-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-sasaran-check-nik--nik-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-sasaran-check-nik--nik-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-sasaran-check-nik--nik-" data-method="GET"
      data-path="api/v1/sasaran/check-nik/{nik}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-sasaran-check-nik--nik-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-sasaran-check-nik--nik-"
                    onclick="tryItOut('GETapi-v1-sasaran-check-nik--nik-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-sasaran-check-nik--nik-"
                    onclick="cancelTryOut('GETapi-v1-sasaran-check-nik--nik-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-sasaran-check-nik--nik-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/sasaran/check-nik/{nik}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-sasaran-check-nik--nik-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-sasaran-check-nik--nik-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-sasaran-check-nik--nik-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>nik</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nik"                data-endpoint="GETapi-v1-sasaran-check-nik--nik-"
               value="1301021234567890"
               data-component="url">
    <br>
<p>NIK 16 digit yang ingin dicek. Example: <code>1301021234567890</code></p>
            </div>
                    </form>

                    <h2 id="4-kelola-sasaran-GETapi-v1-sasaran-balita">Lihat Daftar Balita</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Semua Role</b></aside>
<p>Menampilkan daftar balita yang terdaftar di sistem.
Kader, Bidan, dan Nakes hanya melihat balita di Posyandu mereka.
Admin melihat seluruh balita.</p>

<span id="example-requests-GETapi-v1-sasaran-balita">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/sasaran/balita?search=Budi&amp;posyandu_id=1&amp;age_range=6-23&amp;include_mpasi=1&amp;sort_by=nama_anak&amp;sort_dir=asc" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/sasaran/balita"
);

const params = {
    "search": "Budi",
    "posyandu_id": "1",
    "age_range": "6-23",
    "include_mpasi": "1",
    "sort_by": "nama_anak",
    "sort_dir": "asc",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-sasaran-balita">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Data sasaran balita berhasil dimuat.&quot;,
    &quot;data&quot;: {
        &quot;current_page&quot;: 1,
        &quot;data&quot;: [
            {
                &quot;nik&quot;: &quot;1301021234567890&quot;,
                &quot;nama_anak&quot;: &quot;Budi&quot;,
                &quot;posyandu_id&quot;: 1
            }
        ],
        &quot;total&quot;: 10
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-sasaran-balita" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-sasaran-balita"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-sasaran-balita"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-sasaran-balita" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-sasaran-balita">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-sasaran-balita" data-method="GET"
      data-path="api/v1/sasaran/balita"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-sasaran-balita', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-sasaran-balita"
                    onclick="tryItOut('GETapi-v1-sasaran-balita');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-sasaran-balita"
                    onclick="cancelTryOut('GETapi-v1-sasaran-balita');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-sasaran-balita"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/sasaran/balita</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-sasaran-balita"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-sasaran-balita"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-sasaran-balita"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>search</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="search"                data-endpoint="GETapi-v1-sasaran-balita"
               value="Budi"
               data-component="query">
    <br>
<p>nullable Pencarian nama, NIK anak, NIK ortu, atau nama ortu. Example: <code>Budi</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>posyandu_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="posyandu_id"                data-endpoint="GETapi-v1-sasaran-balita"
               value="1"
               data-component="query">
    <br>
<p>nullable Filter berdasarkan ID Posyandu (berguna untuk Admin). Example: <code>1</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>age_range</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="age_range"                data-endpoint="GETapi-v1-sasaran-balita"
               value="6-23"
               data-component="query">
    <br>
<p>nullable Filter umur spesifik ('6-23', '12-23', '&gt;23', '0-5'). Example: <code>6-23</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>include_mpasi</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="GETapi-v1-sasaran-balita" style="display: none">
            <input type="radio" name="include_mpasi"
                   value="1"
                   data-endpoint="GETapi-v1-sasaran-balita"
                   data-component="query"             >
            <code>true</code>
        </label>
        <label data-endpoint="GETapi-v1-sasaran-balita" style="display: none">
            <input type="radio" name="include_mpasi"
                   value="0"
                   data-endpoint="GETapi-v1-sasaran-balita"
                   data-component="query"             >
            <code>false</code>
        </label>
    <br>
<p>nullable Sertakan data evaluasi MPASI. Example: <code>true</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sort_by</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="sort_by"                data-endpoint="GETapi-v1-sasaran-balita"
               value="nama_anak"
               data-component="query">
    <br>
<p>nullable Urutkan berdasarkan kolom (nama_anak, tgl_lahir, dll). Default: created_at. Example: <code>nama_anak</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sort_dir</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="sort_dir"                data-endpoint="GETapi-v1-sasaran-balita"
               value="asc"
               data-component="query">
    <br>
<p>nullable Arah urutan (asc/desc). Default: desc. Example: <code>asc</code></p>
            </div>
                </form>

                    <h2 id="4-kelola-sasaran-GETapi-v1-sasaran-balita--id-">Detail Profil Balita</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Semua Role</b></aside>
<p>Menampilkan detail satu balita beserta relasi posyandu.</p>

<span id="example-requests-GETapi-v1-sasaran-balita--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/sasaran/balita/16" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/sasaran/balita/16"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-sasaran-balita--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Detail balita berhasil dimuat.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-sasaran-balita--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-sasaran-balita--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-sasaran-balita--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-sasaran-balita--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-sasaran-balita--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-sasaran-balita--id-" data-method="GET"
      data-path="api/v1/sasaran/balita/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-sasaran-balita--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-sasaran-balita--id-"
                    onclick="tryItOut('GETapi-v1-sasaran-balita--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-sasaran-balita--id-"
                    onclick="cancelTryOut('GETapi-v1-sasaran-balita--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-sasaran-balita--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/sasaran/balita/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-sasaran-balita--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-sasaran-balita--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-sasaran-balita--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-v1-sasaran-balita--id-"
               value="16"
               data-component="url">
    <br>
<p>ID Balita. Example: <code>16</code></p>
            </div>
                    </form>

                    <h2 id="4-kelola-sasaran-GETapi-v1-sasaran-balita--id--riwayat">Riwayat Tumbuh Kembang (Buku KIA Balita)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">
Hak Akses: <b>Read-Only</b>
<ul>
<li><b>Kader & Bidan:</b> Lokal (Hanya balita di wilayah tugasnya)</li>
<li><b>Nakes, Petugas Gizi, Kapus, Koordinator:</b> Global (Semua balita)</li>
</ul>
</aside>
<p>Menampilkan riwayat penimbangan, tindakan, dan edukasi balita spesifik.</p>

<span id="example-requests-GETapi-v1-sasaran-balita--id--riwayat">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/sasaran/balita/16/riwayat" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/sasaran/balita/16/riwayat"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-sasaran-balita--id--riwayat">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Riwayat kunjungan balita berhasil dimuat.&quot;,
    &quot;data&quot;: []
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-sasaran-balita--id--riwayat" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-sasaran-balita--id--riwayat"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-sasaran-balita--id--riwayat"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-sasaran-balita--id--riwayat" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-sasaran-balita--id--riwayat">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-sasaran-balita--id--riwayat" data-method="GET"
      data-path="api/v1/sasaran/balita/{id}/riwayat"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-sasaran-balita--id--riwayat', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-sasaran-balita--id--riwayat"
                    onclick="tryItOut('GETapi-v1-sasaran-balita--id--riwayat');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-sasaran-balita--id--riwayat"
                    onclick="cancelTryOut('GETapi-v1-sasaran-balita--id--riwayat');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-sasaran-balita--id--riwayat"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/sasaran/balita/{id}/riwayat</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-sasaran-balita--id--riwayat"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-sasaran-balita--id--riwayat"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-sasaran-balita--id--riwayat"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-v1-sasaran-balita--id--riwayat"
               value="16"
               data-component="url">
    <br>
<p>ID balita. Example: <code>16</code></p>
            </div>
                    </form>

                    <h2 id="4-kelola-sasaran-POSTapi-v1-sasaran-balita-restore-mutasi">Pulihkan &amp; Mutasi Balita (Restore)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Bidan, Kader</b></aside>
<p>Mengembalikan data balita yang sebelumnya dihapus (soft delete) untuk didaftarkan ke Posyandu baru.
Berguna untuk kasus balita yang pindah domisili antar posyandu dalam satu aplikasi.</p>

<span id="example-requests-POSTapi-v1-sasaran-balita-restore-mutasi">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://api-posyandu-ilp.test/api/v1/sasaran/balita/restore-mutasi" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"nik\": \"1301021234567890\",
    \"posyandu_id\": 2
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/sasaran/balita/restore-mutasi"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "nik": "1301021234567890",
    "posyandu_id": 2
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-sasaran-balita-restore-mutasi">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Data balita berhasil diaktifkan kembali dan dipindahkan.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (403):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Akses ditolak. Anda tidak terdaftar di Posyandu tujuan.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Validasi gagal.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-sasaran-balita-restore-mutasi" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-sasaran-balita-restore-mutasi"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-sasaran-balita-restore-mutasi"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-sasaran-balita-restore-mutasi" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-sasaran-balita-restore-mutasi">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-sasaran-balita-restore-mutasi" data-method="POST"
      data-path="api/v1/sasaran/balita/restore-mutasi"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-sasaran-balita-restore-mutasi', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-sasaran-balita-restore-mutasi"
                    onclick="tryItOut('POSTapi-v1-sasaran-balita-restore-mutasi');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-sasaran-balita-restore-mutasi"
                    onclick="cancelTryOut('POSTapi-v1-sasaran-balita-restore-mutasi');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-sasaran-balita-restore-mutasi"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/sasaran/balita/restore-mutasi</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-sasaran-balita-restore-mutasi"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-sasaran-balita-restore-mutasi"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-sasaran-balita-restore-mutasi"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nik</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nik"                data-endpoint="POSTapi-v1-sasaran-balita-restore-mutasi"
               value="1301021234567890"
               data-component="body">
    <br>
<p>NIK Balita (16 digit) yang sudah ada di database namun non-aktif. Example: <code>1301021234567890</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>posyandu_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="posyandu_id"                data-endpoint="POSTapi-v1-sasaran-balita-restore-mutasi"
               value="2"
               data-component="body">
    <br>
<p>ID Posyandu tujuan yang baru. Example: <code>2</code></p>
        </div>
        </form>

                    <h2 id="4-kelola-sasaran-POSTapi-v1-sasaran-balita">Tambah Sasaran Balita</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Bidan, Kader</b></aside>
<p>Mendaftarkan Balita baru ke dalam Posyandu. Hanya Kader dan Bidan yang dapat mengakses ini.
Dibatasi batas usia maksimal 59 bulan (-60 months).</p>

<span id="example-requests-POSTapi-v1-sasaran-balita">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://api-posyandu-ilp.test/api/v1/sasaran/balita" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"nik\": \"1301021234567890\",
    \"nomor_kk\": \"1301021234567891\",
    \"nama_anak\": \"Budi Susanto\",
    \"anak_ke\": 2,
    \"tgl_lahir\": \"2023-05-14\",
    \"jenis_kelamin\": \"L\",
    \"usia_hamil\": 38,
    \"berat_lahir\": 3.2,
    \"panjang_lahir\": 50,
    \"lingkar_kepala_lahir\": 34,
    \"punya_buku_kia\": true,
    \"kia_bayi_kecil\": false,
    \"imd\": true,
    \"nama_ortu\": \"Siti Aminah\",
    \"nik_ortu\": \"1301021122334455\",
    \"hp_ortu\": \"081234567890\",
    \"alamat_lengkap\": \"Jl. Mawar No. 10, RT 01\\/RW 02\",
    \"nagari_id\": 1,
    \"posyandu_id\": 1
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/sasaran/balita"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "nik": "1301021234567890",
    "nomor_kk": "1301021234567891",
    "nama_anak": "Budi Susanto",
    "anak_ke": 2,
    "tgl_lahir": "2023-05-14",
    "jenis_kelamin": "L",
    "usia_hamil": 38,
    "berat_lahir": 3.2,
    "panjang_lahir": 50,
    "lingkar_kepala_lahir": 34,
    "punya_buku_kia": true,
    "kia_bayi_kecil": false,
    "imd": true,
    "nama_ortu": "Siti Aminah",
    "nik_ortu": "1301021122334455",
    "hp_ortu": "081234567890",
    "alamat_lengkap": "Jl. Mawar No. 10, RT 01\/RW 02",
    "nagari_id": 1,
    "posyandu_id": 1
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-sasaran-balita">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Data Balita berhasil didaftarkan.&quot;,
    &quot;data&quot;: {
        &quot;nik&quot;: &quot;1301021234567890&quot;,
        &quot;nama_anak&quot;: &quot;Budi&quot;,
        &quot;jenis_kelamin&quot;: &quot;L&quot;,
        &quot;tgl_lahir&quot;: &quot;2023-01-01&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data tidak valid.&quot;,
    &quot;errors&quot;: {
        &quot;tgl_lahir&quot;: [
            &quot;Tanggal lahir tidak boleh lebih dari 60 bulan yang lalu.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-sasaran-balita" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-sasaran-balita"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-sasaran-balita"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-sasaran-balita" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-sasaran-balita">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-sasaran-balita" data-method="POST"
      data-path="api/v1/sasaran/balita"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-sasaran-balita', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-sasaran-balita"
                    onclick="tryItOut('POSTapi-v1-sasaran-balita');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-sasaran-balita"
                    onclick="cancelTryOut('POSTapi-v1-sasaran-balita');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-sasaran-balita"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/sasaran/balita</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-sasaran-balita"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-sasaran-balita"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-sasaran-balita"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nik</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nik"                data-endpoint="POSTapi-v1-sasaran-balita"
               value="1301021234567890"
               data-component="body">
    <br>
<p>NIK (Nomor Induk Kependudukan) anak. Terdiri dari 16 digit. Must be 16 digits. Example: <code>1301021234567890</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nomor_kk</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nomor_kk"                data-endpoint="POSTapi-v1-sasaran-balita"
               value="1301021234567891"
               data-component="body">
    <br>
<p>Nomor Kartu Keluarga. Opsional, 16 digit. Must be 16 digits. Example: <code>1301021234567891</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nama_anak</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nama_anak"                data-endpoint="POSTapi-v1-sasaran-balita"
               value="Budi Susanto"
               data-component="body">
    <br>
<p>Nama lengkap anak balita. Must not be greater than 255 characters. Example: <code>Budi Susanto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>anak_ke</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="anak_ke"                data-endpoint="POSTapi-v1-sasaran-balita"
               value="2"
               data-component="body">
    <br>
<p>Merupakan anak ke berapa dalam keluarga. Must be at least 1. Example: <code>2</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tgl_lahir</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tgl_lahir"                data-endpoint="POSTapi-v1-sasaran-balita"
               value="2023-05-14"
               data-component="body">
    <br>
<p>Tanggal lahir balita (Format: YYYY-MM-DD). Must be a valid date. Must be a date before or equal to <code>today</code>. Must be a date after or equal to <code>-60 months</code>. Example: <code>2023-05-14</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>jenis_kelamin</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="jenis_kelamin"                data-endpoint="POSTapi-v1-sasaran-balita"
               value="L"
               data-component="body">
    <br>
<p>Jenis kelamin balita (L = Laki-laki, P = Perempuan). Example: <code>L</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>L</code></li> <li><code>P</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>usia_hamil</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="usia_hamil"                data-endpoint="POSTapi-v1-sasaran-balita"
               value="38"
               data-component="body">
    <br>
<p>Usia kehamilan saat ibu melahirkan anak ini (dalam minggu). Must be at least 20. Must not be greater than 45. Example: <code>38</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>berat_lahir</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="berat_lahir"                data-endpoint="POSTapi-v1-sasaran-balita"
               value="3.2"
               data-component="body">
    <br>
<p>Berat badan saat lahir (dalam KG). Must be at least 0.5. Must not be greater than 10.0. Example: <code>3.2</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>panjang_lahir</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="panjang_lahir"                data-endpoint="POSTapi-v1-sasaran-balita"
               value="50"
               data-component="body">
    <br>
<p>Panjang badan saat lahir (dalam CM). Must be at least 20.0. Must not be greater than 80.0. Example: <code>50</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>lingkar_kepala_lahir</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="lingkar_kepala_lahir"                data-endpoint="POSTapi-v1-sasaran-balita"
               value="34"
               data-component="body">
    <br>
<p>Lingkar kepala saat lahir (dalam CM). Must be at least 20.0. Must not be greater than 60.0. Example: <code>34</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>punya_buku_kia</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
 &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v1-sasaran-balita" style="display: none">
            <input type="radio" name="punya_buku_kia"
                   value="true"
                   data-endpoint="POSTapi-v1-sasaran-balita"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-sasaran-balita" style="display: none">
            <input type="radio" name="punya_buku_kia"
                   value="false"
                   data-endpoint="POSTapi-v1-sasaran-balita"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Status kepemilikan Buku KIA (1 = Ya, 0 = Tidak). Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>kia_bayi_kecil</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
 &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v1-sasaran-balita" style="display: none">
            <input type="radio" name="kia_bayi_kecil"
                   value="true"
                   data-endpoint="POSTapi-v1-sasaran-balita"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-sasaran-balita" style="display: none">
            <input type="radio" name="kia_bayi_kecil"
                   value="false"
                   data-endpoint="POSTapi-v1-sasaran-balita"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Apakah KIA menggunakan format bayi kecil? (1 = Ya, 0 = Tidak). Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>imd</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
 &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v1-sasaran-balita" style="display: none">
            <input type="radio" name="imd"
                   value="true"
                   data-endpoint="POSTapi-v1-sasaran-balita"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-sasaran-balita" style="display: none">
            <input type="radio" name="imd"
                   value="false"
                   data-endpoint="POSTapi-v1-sasaran-balita"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Inisiasi Menyusu Dini (1 = Ya, 0 = Tidak). Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nama_ortu</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nama_ortu"                data-endpoint="POSTapi-v1-sasaran-balita"
               value="Siti Aminah"
               data-component="body">
    <br>
<p>Nama lengkap orang tua (Ibu/Ayah). Must not be greater than 255 characters. Example: <code>Siti Aminah</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nik_ortu</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nik_ortu"                data-endpoint="POSTapi-v1-sasaran-balita"
               value="1301021122334455"
               data-component="body">
    <br>
<p>NIK orang tua. Must be 16 digits. Example: <code>1301021122334455</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hp_ortu</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="hp_ortu"                data-endpoint="POSTapi-v1-sasaran-balita"
               value="081234567890"
               data-component="body">
    <br>
<p>Nomor HP orang tua yang bisa dihubungi. Must not be greater than 20 characters. Example: <code>081234567890</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>alamat_lengkap</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="alamat_lengkap"                data-endpoint="POSTapi-v1-sasaran-balita"
               value="Jl. Mawar No. 10, RT 01/RW 02"
               data-component="body">
    <br>
<p>Alamat tempat tinggal saat ini. Example: <code>Jl. Mawar No. 10, RT 01/RW 02</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nagari_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nagari_id"                data-endpoint="POSTapi-v1-sasaran-balita"
               value="1"
               data-component="body">
    <br>
<p>ID Nagari/Kelurahan tempat tinggal. Must match an existing stored value. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>posyandu_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="posyandu_id"                data-endpoint="POSTapi-v1-sasaran-balita"
               value="1"
               data-component="body">
    <br>
<p>ID Posyandu tempat anak didaftarkan. Must match an existing stored value. Example: <code>1</code></p>
        </div>
        </form>

                    <h2 id="4-kelola-sasaran-PUTapi-v1-sasaran-balita--id-">Revisi Identitas Balita</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Bidan, Kader</b></aside>
<p>Memperbarui data sasaran balita (Menggunakan UpdateBalitaRequest).</p>

<span id="example-requests-PUTapi-v1-sasaran-balita--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/sasaran/balita/16" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"nik\": \"1301021234567890\",
    \"nomor_kk\": \"1301021234567891\",
    \"nama_anak\": \"Budi Susanto\",
    \"anak_ke\": 2,
    \"tgl_lahir\": \"2023-05-14\",
    \"jenis_kelamin\": \"L\",
    \"usia_hamil\": 38,
    \"berat_lahir\": 3.2,
    \"panjang_lahir\": 50,
    \"lingkar_kepala_lahir\": 34,
    \"punya_buku_kia\": true,
    \"kia_bayi_kecil\": false,
    \"imd\": true,
    \"nama_ortu\": \"Siti Aminah\",
    \"nik_ortu\": \"1301021122334455\",
    \"hp_ortu\": \"081234567890\",
    \"alamat_lengkap\": \"Jl. Mawar No. 10, RT 01\\/RW 02\",
    \"nagari_id\": 1,
    \"posyandu_id\": 1
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/sasaran/balita/16"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "nik": "1301021234567890",
    "nomor_kk": "1301021234567891",
    "nama_anak": "Budi Susanto",
    "anak_ke": 2,
    "tgl_lahir": "2023-05-14",
    "jenis_kelamin": "L",
    "usia_hamil": 38,
    "berat_lahir": 3.2,
    "panjang_lahir": 50,
    "lingkar_kepala_lahir": 34,
    "punya_buku_kia": true,
    "kia_bayi_kecil": false,
    "imd": true,
    "nama_ortu": "Siti Aminah",
    "nik_ortu": "1301021122334455",
    "hp_ortu": "081234567890",
    "alamat_lengkap": "Jl. Mawar No. 10, RT 01\/RW 02",
    "nagari_id": 1,
    "posyandu_id": 1
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-sasaran-balita--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Data Balita berhasil diperbarui.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data tidak valid.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-sasaran-balita--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-sasaran-balita--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-sasaran-balita--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-sasaran-balita--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-sasaran-balita--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-sasaran-balita--id-" data-method="PUT"
      data-path="api/v1/sasaran/balita/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-sasaran-balita--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-sasaran-balita--id-"
                    onclick="tryItOut('PUTapi-v1-sasaran-balita--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-sasaran-balita--id-"
                    onclick="cancelTryOut('PUTapi-v1-sasaran-balita--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-sasaran-balita--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/sasaran/balita/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-sasaran-balita--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-sasaran-balita--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-sasaran-balita--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-v1-sasaran-balita--id-"
               value="16"
               data-component="url">
    <br>
<p>ID asli balita yang mau diedit. Example: <code>16</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nik</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nik"                data-endpoint="PUTapi-v1-sasaran-balita--id-"
               value="1301021234567890"
               data-component="body">
    <br>
<p>NIK (Nomor Induk Kependudukan) anak. Terdiri dari 16 digit. Must be 16 digits. Example: <code>1301021234567890</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nomor_kk</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nomor_kk"                data-endpoint="PUTapi-v1-sasaran-balita--id-"
               value="1301021234567891"
               data-component="body">
    <br>
<p>Nomor Kartu Keluarga. Opsional, 16 digit. Must be 16 digits. Example: <code>1301021234567891</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nama_anak</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nama_anak"                data-endpoint="PUTapi-v1-sasaran-balita--id-"
               value="Budi Susanto"
               data-component="body">
    <br>
<p>Nama lengkap anak balita. Must not be greater than 255 characters. Example: <code>Budi Susanto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>anak_ke</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="anak_ke"                data-endpoint="PUTapi-v1-sasaran-balita--id-"
               value="2"
               data-component="body">
    <br>
<p>Merupakan anak ke berapa dalam keluarga. Must be at least 1. Example: <code>2</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tgl_lahir</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tgl_lahir"                data-endpoint="PUTapi-v1-sasaran-balita--id-"
               value="2023-05-14"
               data-component="body">
    <br>
<p>Tanggal lahir balita (Format: YYYY-MM-DD). Must be a valid date. Must be a date before or equal to <code>today</code>. Must be a date after or equal to <code>-60 months</code>. Example: <code>2023-05-14</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>jenis_kelamin</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="jenis_kelamin"                data-endpoint="PUTapi-v1-sasaran-balita--id-"
               value="L"
               data-component="body">
    <br>
<p>Jenis kelamin balita (L = Laki-laki, P = Perempuan). Example: <code>L</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>L</code></li> <li><code>P</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>usia_hamil</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="usia_hamil"                data-endpoint="PUTapi-v1-sasaran-balita--id-"
               value="38"
               data-component="body">
    <br>
<p>Usia kehamilan saat ibu melahirkan anak ini (dalam minggu). Must be at least 20. Must not be greater than 45. Example: <code>38</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>berat_lahir</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="berat_lahir"                data-endpoint="PUTapi-v1-sasaran-balita--id-"
               value="3.2"
               data-component="body">
    <br>
<p>Berat badan saat lahir (dalam KG). Must be at least 0.5. Must not be greater than 10.0. Example: <code>3.2</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>panjang_lahir</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="panjang_lahir"                data-endpoint="PUTapi-v1-sasaran-balita--id-"
               value="50"
               data-component="body">
    <br>
<p>Panjang badan saat lahir (dalam CM). Must be at least 20.0. Must not be greater than 80.0. Example: <code>50</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>lingkar_kepala_lahir</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="lingkar_kepala_lahir"                data-endpoint="PUTapi-v1-sasaran-balita--id-"
               value="34"
               data-component="body">
    <br>
<p>Lingkar kepala saat lahir (dalam CM). Must be at least 20.0. Must not be greater than 60.0. Example: <code>34</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>punya_buku_kia</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
 &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-sasaran-balita--id-" style="display: none">
            <input type="radio" name="punya_buku_kia"
                   value="true"
                   data-endpoint="PUTapi-v1-sasaran-balita--id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-sasaran-balita--id-" style="display: none">
            <input type="radio" name="punya_buku_kia"
                   value="false"
                   data-endpoint="PUTapi-v1-sasaran-balita--id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Status kepemilikan Buku KIA (1 = Ya, 0 = Tidak). Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>kia_bayi_kecil</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
 &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-sasaran-balita--id-" style="display: none">
            <input type="radio" name="kia_bayi_kecil"
                   value="true"
                   data-endpoint="PUTapi-v1-sasaran-balita--id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-sasaran-balita--id-" style="display: none">
            <input type="radio" name="kia_bayi_kecil"
                   value="false"
                   data-endpoint="PUTapi-v1-sasaran-balita--id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Apakah KIA menggunakan format bayi kecil? (1 = Ya, 0 = Tidak). Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>imd</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
 &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-sasaran-balita--id-" style="display: none">
            <input type="radio" name="imd"
                   value="true"
                   data-endpoint="PUTapi-v1-sasaran-balita--id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-sasaran-balita--id-" style="display: none">
            <input type="radio" name="imd"
                   value="false"
                   data-endpoint="PUTapi-v1-sasaran-balita--id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Inisiasi Menyusu Dini (1 = Ya, 0 = Tidak). Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nama_ortu</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nama_ortu"                data-endpoint="PUTapi-v1-sasaran-balita--id-"
               value="Siti Aminah"
               data-component="body">
    <br>
<p>Nama lengkap orang tua (Ibu/Ayah). Must not be greater than 255 characters. Example: <code>Siti Aminah</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nik_ortu</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nik_ortu"                data-endpoint="PUTapi-v1-sasaran-balita--id-"
               value="1301021122334455"
               data-component="body">
    <br>
<p>NIK orang tua. Must be 16 digits. Example: <code>1301021122334455</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hp_ortu</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="hp_ortu"                data-endpoint="PUTapi-v1-sasaran-balita--id-"
               value="081234567890"
               data-component="body">
    <br>
<p>Nomor HP orang tua yang bisa dihubungi. Must not be greater than 20 characters. Example: <code>081234567890</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>alamat_lengkap</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="alamat_lengkap"                data-endpoint="PUTapi-v1-sasaran-balita--id-"
               value="Jl. Mawar No. 10, RT 01/RW 02"
               data-component="body">
    <br>
<p>Alamat tempat tinggal saat ini. Example: <code>Jl. Mawar No. 10, RT 01/RW 02</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nagari_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nagari_id"                data-endpoint="PUTapi-v1-sasaran-balita--id-"
               value="1"
               data-component="body">
    <br>
<p>ID Nagari/Kelurahan tempat tinggal. Must match an existing stored value. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>posyandu_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="posyandu_id"                data-endpoint="PUTapi-v1-sasaran-balita--id-"
               value="1"
               data-component="body">
    <br>
<p>ID Posyandu tempat anak didaftarkan. Must match an existing stored value. Example: <code>1</code></p>
        </div>
        </form>

                    <h2 id="4-kelola-sasaran-DELETEapi-v1-sasaran-balita--id-">Hapus Sasaran Balita</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="warning">Hak Akses: <b>Bidan</b></aside>
<p>Melakukan Soft Delete jika balita pindah, wafat, atau salah input fatal.
Hanya Bidan yang diizinkan menghapus.</p>

<span id="example-requests-DELETEapi-v1-sasaran-balita--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://api-posyandu-ilp.test/api/v1/sasaran/balita/16" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/sasaran/balita/16"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-sasaran-balita--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Data Balita berhasil dihapus.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Akses ditolak. Hanya Bidan yang dapat menghapus data.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-sasaran-balita--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-sasaran-balita--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-sasaran-balita--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-sasaran-balita--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-sasaran-balita--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-sasaran-balita--id-" data-method="DELETE"
      data-path="api/v1/sasaran/balita/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-sasaran-balita--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-sasaran-balita--id-"
                    onclick="tryItOut('DELETEapi-v1-sasaran-balita--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-sasaran-balita--id-"
                    onclick="cancelTryOut('DELETEapi-v1-sasaran-balita--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-sasaran-balita--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/sasaran/balita/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-sasaran-balita--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-sasaran-balita--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-sasaran-balita--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="DELETEapi-v1-sasaran-balita--id-"
               value="16"
               data-component="url">
    <br>
<p>ID balita. Example: <code>16</code></p>
            </div>
                    </form>

                    <h2 id="4-kelola-sasaran-GETapi-v1-sasaran-bumil">Lihat Daftar Ibu Hamil</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Semua Role</b></aside>
<p>Menampilkan daftar ibu hamil yang terdaftar.</p>

<span id="example-requests-GETapi-v1-sasaran-bumil">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/sasaran/bumil?search=Siti&amp;posyandu_id=1&amp;sort_by=nama_ibu&amp;sort_dir=asc" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/sasaran/bumil"
);

const params = {
    "search": "Siti",
    "posyandu_id": "1",
    "sort_by": "nama_ibu",
    "sort_dir": "asc",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-sasaran-bumil">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Data sasaran ibu hamil berhasil dimuat.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-sasaran-bumil" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-sasaran-bumil"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-sasaran-bumil"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-sasaran-bumil" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-sasaran-bumil">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-sasaran-bumil" data-method="GET"
      data-path="api/v1/sasaran/bumil"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-sasaran-bumil', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-sasaran-bumil"
                    onclick="tryItOut('GETapi-v1-sasaran-bumil');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-sasaran-bumil"
                    onclick="cancelTryOut('GETapi-v1-sasaran-bumil');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-sasaran-bumil"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/sasaran/bumil</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-sasaran-bumil"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-sasaran-bumil"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-sasaran-bumil"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>search</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="search"                data-endpoint="GETapi-v1-sasaran-bumil"
               value="Siti"
               data-component="query">
    <br>
<p>nullable Pencarian nama ibu, NIK, nama suami, atau NIK suami. Example: <code>Siti</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>posyandu_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="posyandu_id"                data-endpoint="GETapi-v1-sasaran-bumil"
               value="1"
               data-component="query">
    <br>
<p>nullable Filter berdasarkan ID Posyandu (berguna untuk Admin). Example: <code>1</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sort_by</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="sort_by"                data-endpoint="GETapi-v1-sasaran-bumil"
               value="nama_ibu"
               data-component="query">
    <br>
<p>nullable Urutkan berdasarkan kolom (nama_ibu, nik, nama_suami, kehamilan_ke, hpht, dll). Default: created_at. Example: <code>nama_ibu</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sort_dir</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="sort_dir"                data-endpoint="GETapi-v1-sasaran-bumil"
               value="asc"
               data-component="query">
    <br>
<p>nullable Arah urutan (asc/desc). Default: desc. Example: <code>asc</code></p>
            </div>
                </form>

                    <h2 id="4-kelola-sasaran-GETapi-v1-sasaran-bumil-overdue">Daftar Kehamilan Lewat Bulan (Overdue)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Bidan</b></aside>
<p>Dapatkan daftar ibu hamil yang sudah melebihi HPL (Overdue).
Untuk peringatan di dasbor (Sticky Banner).
Kriteria: usia kehamilan &gt;= 9.5 bulan dan &lt; 12 bulan.</p>

<span id="example-requests-GETapi-v1-sasaran-bumil-overdue">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/sasaran/bumil/overdue" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/sasaran/bumil/overdue"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-sasaran-bumil-overdue">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Berhasil memuat daftar peringatan kehamilan overdue.&quot;,
    &quot;data&quot;: []
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-sasaran-bumil-overdue" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-sasaran-bumil-overdue"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-sasaran-bumil-overdue"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-sasaran-bumil-overdue" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-sasaran-bumil-overdue">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-sasaran-bumil-overdue" data-method="GET"
      data-path="api/v1/sasaran/bumil/overdue"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-sasaran-bumil-overdue', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-sasaran-bumil-overdue"
                    onclick="tryItOut('GETapi-v1-sasaran-bumil-overdue');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-sasaran-bumil-overdue"
                    onclick="cancelTryOut('GETapi-v1-sasaran-bumil-overdue');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-sasaran-bumil-overdue"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/sasaran/bumil/overdue</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-sasaran-bumil-overdue"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-sasaran-bumil-overdue"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-sasaran-bumil-overdue"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="4-kelola-sasaran-GETapi-v1-sasaran-bumil--id-">Detail Ibu Hamil</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Semua Role</b></aside>
<p>Menampilkan detail satu ibu hamil.</p>

<span id="example-requests-GETapi-v1-sasaran-bumil--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/sasaran/bumil/16" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/sasaran/bumil/16"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-sasaran-bumil--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Detail ibu hamil berhasil dimuat.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-sasaran-bumil--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-sasaran-bumil--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-sasaran-bumil--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-sasaran-bumil--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-sasaran-bumil--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-sasaran-bumil--id-" data-method="GET"
      data-path="api/v1/sasaran/bumil/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-sasaran-bumil--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-sasaran-bumil--id-"
                    onclick="tryItOut('GETapi-v1-sasaran-bumil--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-sasaran-bumil--id-"
                    onclick="cancelTryOut('GETapi-v1-sasaran-bumil--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-sasaran-bumil--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/sasaran/bumil/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-sasaran-bumil--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-sasaran-bumil--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-sasaran-bumil--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-v1-sasaran-bumil--id-"
               value="16"
               data-component="url">
    <br>
<p>ID Bumil. Example: <code>16</code></p>
            </div>
                    </form>

                    <h2 id="4-kelola-sasaran-GETapi-v1-sasaran-bumil--id--riwayat">Riwayat Pemeriksaan Kehamilan (Buku KIA)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">
Hak Akses: <b>Read-Only</b>
<ul>
<li><b>Kader & Bidan:</b> Lokal (Hanya ibu hamil di wilayah tugasnya)</li>
<li><b>Nakes, Petugas Gizi, Kapus, Koordinator:</b> Global (Semua ibu hamil)</li>
</ul>
</aside>
<p>Menampilkan riwayat ANC bulanan.</p>

<span id="example-requests-GETapi-v1-sasaran-bumil--id--riwayat">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/sasaran/bumil/16/riwayat" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/sasaran/bumil/16/riwayat"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-sasaran-bumil--id--riwayat">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Riwayat kunjungan ibu hamil berhasil dimuat.&quot;,
    &quot;data&quot;: []
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-sasaran-bumil--id--riwayat" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-sasaran-bumil--id--riwayat"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-sasaran-bumil--id--riwayat"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-sasaran-bumil--id--riwayat" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-sasaran-bumil--id--riwayat">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-sasaran-bumil--id--riwayat" data-method="GET"
      data-path="api/v1/sasaran/bumil/{id}/riwayat"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-sasaran-bumil--id--riwayat', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-sasaran-bumil--id--riwayat"
                    onclick="tryItOut('GETapi-v1-sasaran-bumil--id--riwayat');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-sasaran-bumil--id--riwayat"
                    onclick="cancelTryOut('GETapi-v1-sasaran-bumil--id--riwayat');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-sasaran-bumil--id--riwayat"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/sasaran/bumil/{id}/riwayat</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-sasaran-bumil--id--riwayat"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-sasaran-bumil--id--riwayat"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-sasaran-bumil--id--riwayat"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-v1-sasaran-bumil--id--riwayat"
               value="16"
               data-component="url">
    <br>
<p>ID ibu hamil. Example: <code>16</code></p>
            </div>
                    </form>

                    <h2 id="4-kelola-sasaran-POSTapi-v1-sasaran-bumil-restore-mutasi">Pulihkan &amp; Mutasi Ibu Hamil (Restore)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Bidan, Kader</b></aside>
<p>Mengembalikan data ibu hamil yang sudah dihapus/pindah dan memasukkannya ke Posyandu baru.</p>

<span id="example-requests-POSTapi-v1-sasaran-bumil-restore-mutasi">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://api-posyandu-ilp.test/api/v1/sasaran/bumil/restore-mutasi" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"nik\": \"1301020000000001\",
    \"posyandu_id\": 2
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/sasaran/bumil/restore-mutasi"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "nik": "1301020000000001",
    "posyandu_id": 2
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-sasaran-bumil-restore-mutasi">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Data ibu hamil berhasil diaktifkan kembali dan dipindahkan.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data tidak ditemukan atau belum dihapus.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-sasaran-bumil-restore-mutasi" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-sasaran-bumil-restore-mutasi"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-sasaran-bumil-restore-mutasi"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-sasaran-bumil-restore-mutasi" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-sasaran-bumil-restore-mutasi">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-sasaran-bumil-restore-mutasi" data-method="POST"
      data-path="api/v1/sasaran/bumil/restore-mutasi"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-sasaran-bumil-restore-mutasi', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-sasaran-bumil-restore-mutasi"
                    onclick="tryItOut('POSTapi-v1-sasaran-bumil-restore-mutasi');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-sasaran-bumil-restore-mutasi"
                    onclick="cancelTryOut('POSTapi-v1-sasaran-bumil-restore-mutasi');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-sasaran-bumil-restore-mutasi"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/sasaran/bumil/restore-mutasi</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-sasaran-bumil-restore-mutasi"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-sasaran-bumil-restore-mutasi"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-sasaran-bumil-restore-mutasi"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nik</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nik"                data-endpoint="POSTapi-v1-sasaran-bumil-restore-mutasi"
               value="1301020000000001"
               data-component="body">
    <br>
<p>NIK 16 digit. Example: <code>1301020000000001</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>posyandu_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="posyandu_id"                data-endpoint="POSTapi-v1-sasaran-bumil-restore-mutasi"
               value="2"
               data-component="body">
    <br>
<p>ID Posyandu tujuan. Example: <code>2</code></p>
        </div>
        </form>

                    <h2 id="4-kelola-sasaran-POSTapi-v1-sasaran-bumil">Tambah Sasaran Ibu Hamil</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Bidan, Kader</b></aside>
<p>Mendaftarkan ibu hamil baru. Hanya Kader dan Bidan yang dapat mengakses.
Limitasi umur minimal 10 tahun.</p>

<span id="example-requests-POSTapi-v1-sasaran-bumil">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://api-posyandu-ilp.test/api/v1/sasaran/bumil" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"nik\": \"1301020000000001\",
    \"no_kk\": \"1301020000000002\",
    \"nama_ibu\": \"Ny. Fitri\",
    \"tanggal_lahir\": \"1995-08-17\",
    \"kehamilan_ke\": 2,
    \"jarak_tahun\": 3,
    \"jarak_bulan\": 5,
    \"berat_badan_sebelum_hamil\": 55.5,
    \"tinggi_badan\": 160,
    \"lila_baseline\": 25.5,
    \"hpht_pendaftaran\": \"2023-09-01\",
    \"riwayat_penyakit\": \"Hipertensi\",
    \"alergi\": \"Paracetamol\",
    \"kepemilikan_buku_kia\": 1,
    \"nama_suami\": \"Tn. Joko\",
    \"nik_suami\": \"1301020000000003\",
    \"no_telp\": \"08123456789\",
    \"alamat_lengkap\": \"Jl. Kebenaran No 1\",
    \"nagari_id\": 1,
    \"posyandu_id\": 1
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/sasaran/bumil"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "nik": "1301020000000001",
    "no_kk": "1301020000000002",
    "nama_ibu": "Ny. Fitri",
    "tanggal_lahir": "1995-08-17",
    "kehamilan_ke": 2,
    "jarak_tahun": 3,
    "jarak_bulan": 5,
    "berat_badan_sebelum_hamil": 55.5,
    "tinggi_badan": 160,
    "lila_baseline": 25.5,
    "hpht_pendaftaran": "2023-09-01",
    "riwayat_penyakit": "Hipertensi",
    "alergi": "Paracetamol",
    "kepemilikan_buku_kia": 1,
    "nama_suami": "Tn. Joko",
    "nik_suami": "1301020000000003",
    "no_telp": "08123456789",
    "alamat_lengkap": "Jl. Kebenaran No 1",
    "nagari_id": 1,
    "posyandu_id": 1
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-sasaran-bumil">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Data Ibu Hamil berhasil didaftarkan.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data tidak valid.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-sasaran-bumil" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-sasaran-bumil"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-sasaran-bumil"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-sasaran-bumil" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-sasaran-bumil">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-sasaran-bumil" data-method="POST"
      data-path="api/v1/sasaran/bumil"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-sasaran-bumil', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-sasaran-bumil"
                    onclick="tryItOut('POSTapi-v1-sasaran-bumil');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-sasaran-bumil"
                    onclick="cancelTryOut('POSTapi-v1-sasaran-bumil');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-sasaran-bumil"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/sasaran/bumil</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-sasaran-bumil"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-sasaran-bumil"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-sasaran-bumil"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nik</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nik"                data-endpoint="POSTapi-v1-sasaran-bumil"
               value="1301020000000001"
               data-component="body">
    <br>
<p>NIK Ibu Hamil. Must be 16 digits. Example: <code>1301020000000001</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>no_kk</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="no_kk"                data-endpoint="POSTapi-v1-sasaran-bumil"
               value="1301020000000002"
               data-component="body">
    <br>
<p>Nomor KK. Must be 16 digits. Example: <code>1301020000000002</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nama_ibu</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nama_ibu"                data-endpoint="POSTapi-v1-sasaran-bumil"
               value="Ny. Fitri"
               data-component="body">
    <br>
<p>Nama lengkap Ibu. Must not be greater than 255 characters. Example: <code>Ny. Fitri</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tanggal_lahir</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tanggal_lahir"                data-endpoint="POSTapi-v1-sasaran-bumil"
               value="1995-08-17"
               data-component="body">
    <br>
<p>Tanggal Lahir. Must be a valid date. Must be a date before or equal to <code>today</code>. Must be a date before or equal to <code>-10 years</code>. Example: <code>1995-08-17</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>kehamilan_ke</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="kehamilan_ke"                data-endpoint="POSTapi-v1-sasaran-bumil"
               value="2"
               data-component="body">
    <br>
<p>Kehamilan anak ke berapa. Must be at least 1. Example: <code>2</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>jarak_tahun</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="jarak_tahun"                data-endpoint="POSTapi-v1-sasaran-bumil"
               value="3"
               data-component="body">
    <br>
<p>Jarak kehamilan sebelumnya dalam tahun (0 jika anak pertama). Must be at least 0. Example: <code>3</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>jarak_bulan</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="jarak_bulan"                data-endpoint="POSTapi-v1-sasaran-bumil"
               value="5"
               data-component="body">
    <br>
<p>Jarak kehamilan sebelumnya dalam bulan tambahan. Must be at least 0. Must not be greater than 11. Example: <code>5</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>berat_badan_sebelum_hamil</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="berat_badan_sebelum_hamil"                data-endpoint="POSTapi-v1-sasaran-bumil"
               value="55.5"
               data-component="body">
    <br>
<p>Berat badan dasar sebelum hamil (KG). Must be at least 30.0. Must not be greater than 150.0. Example: <code>55.5</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tinggi_badan</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="tinggi_badan"                data-endpoint="POSTapi-v1-sasaran-bumil"
               value="160"
               data-component="body">
    <br>
<p>Tinggi badan Ibu (CM). Must be at least 100.0. Must not be greater than 200.0. Example: <code>160</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>lila_baseline</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="lila_baseline"                data-endpoint="POSTapi-v1-sasaran-bumil"
               value="25.5"
               data-component="body">
    <br>
<p>Lingkar Lengan Atas dasar (CM). Must be at least 15.0. Must not be greater than 50.0. Example: <code>25.5</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hpht_pendaftaran</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="hpht_pendaftaran"                data-endpoint="POSTapi-v1-sasaran-bumil"
               value="2023-09-01"
               data-component="body">
    <br>
<p>Hari Pertama Haid Terakhir. Must be a valid date. Must be a date before or equal to <code>today</code>. Must be a date after or equal to <code>-11 months</code>. Example: <code>2023-09-01</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>riwayat_penyakit</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="riwayat_penyakit"                data-endpoint="POSTapi-v1-sasaran-bumil"
               value="Hipertensi"
               data-component="body">
    <br>
<p>Riwayat penyakit medis. Example: <code>Hipertensi</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>alergi</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="alergi"                data-endpoint="POSTapi-v1-sasaran-bumil"
               value="Paracetamol"
               data-component="body">
    <br>
<p>Alergi obat atau makanan. Example: <code>Paracetamol</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>kepemilikan_buku_kia</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="kepemilikan_buku_kia"                data-endpoint="POSTapi-v1-sasaran-bumil"
               value="1"
               data-component="body">
    <br>
<p>Memiliki buku KIA (1=Ya, 0=Tidak). Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nama_suami</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nama_suami"                data-endpoint="POSTapi-v1-sasaran-bumil"
               value="Tn. Joko"
               data-component="body">
    <br>
<p>Nama Suami. Must not be greater than 255 characters. Example: <code>Tn. Joko</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nik_suami</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nik_suami"                data-endpoint="POSTapi-v1-sasaran-bumil"
               value="1301020000000003"
               data-component="body">
    <br>
<p>NIK Suami. Must be 16 digits. Example: <code>1301020000000003</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>no_telp</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="no_telp"                data-endpoint="POSTapi-v1-sasaran-bumil"
               value="08123456789"
               data-component="body">
    <br>
<p>Nomor WhatsApp / HP. Must not be greater than 20 characters. Example: <code>08123456789</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>alamat_lengkap</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="alamat_lengkap"                data-endpoint="POSTapi-v1-sasaran-bumil"
               value="Jl. Kebenaran No 1"
               data-component="body">
    <br>
<p>Alamat lengkap. Example: <code>Jl. Kebenaran No 1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nagari_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nagari_id"                data-endpoint="POSTapi-v1-sasaran-bumil"
               value="1"
               data-component="body">
    <br>
<p>ID Nagari / Desa. Must match an existing stored value. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>posyandu_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="posyandu_id"                data-endpoint="POSTapi-v1-sasaran-bumil"
               value="1"
               data-component="body">
    <br>
<p>ID Posyandu tempat berobat. Must match an existing stored value. Example: <code>1</code></p>
        </div>
        </form>

                    <h2 id="4-kelola-sasaran-PUTapi-v1-sasaran-bumil--id-">Revisi Identitas Ibu Hamil</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Bidan, Kader</b></aside>
<p>Memperbarui data sasaran bumil (Menggunakan UpdateIbuHamilRequest).</p>

<span id="example-requests-PUTapi-v1-sasaran-bumil--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/sasaran/bumil/16" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"nik\": \"1301020000000001\",
    \"no_kk\": \"1301020000000002\",
    \"nama_ibu\": \"Ny. Fitri\",
    \"tanggal_lahir\": \"1995-08-17\",
    \"kehamilan_ke\": 2,
    \"jarak_tahun\": 3,
    \"jarak_bulan\": 5,
    \"berat_badan_sebelum_hamil\": 55.5,
    \"tinggi_badan\": 160,
    \"lila_baseline\": 25.5,
    \"hpht_pendaftaran\": \"2023-09-01\",
    \"riwayat_penyakit\": \"Hipertensi\",
    \"alergi\": \"Paracetamol\",
    \"kepemilikan_buku_kia\": 1,
    \"nama_suami\": \"Tn. Joko\",
    \"nik_suami\": \"1301020000000003\",
    \"no_telp\": \"08123456789\",
    \"alamat_lengkap\": \"Jl. Kebenaran No 1\",
    \"nagari_id\": 1,
    \"posyandu_id\": 1
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/sasaran/bumil/16"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "nik": "1301020000000001",
    "no_kk": "1301020000000002",
    "nama_ibu": "Ny. Fitri",
    "tanggal_lahir": "1995-08-17",
    "kehamilan_ke": 2,
    "jarak_tahun": 3,
    "jarak_bulan": 5,
    "berat_badan_sebelum_hamil": 55.5,
    "tinggi_badan": 160,
    "lila_baseline": 25.5,
    "hpht_pendaftaran": "2023-09-01",
    "riwayat_penyakit": "Hipertensi",
    "alergi": "Paracetamol",
    "kepemilikan_buku_kia": 1,
    "nama_suami": "Tn. Joko",
    "nik_suami": "1301020000000003",
    "no_telp": "08123456789",
    "alamat_lengkap": "Jl. Kebenaran No 1",
    "nagari_id": 1,
    "posyandu_id": 1
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-sasaran-bumil--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Identitas ibu hamil berhasil diperbarui.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data tidak valid.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-sasaran-bumil--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-sasaran-bumil--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-sasaran-bumil--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-sasaran-bumil--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-sasaran-bumil--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-sasaran-bumil--id-" data-method="PUT"
      data-path="api/v1/sasaran/bumil/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-sasaran-bumil--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-sasaran-bumil--id-"
                    onclick="tryItOut('PUTapi-v1-sasaran-bumil--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-sasaran-bumil--id-"
                    onclick="cancelTryOut('PUTapi-v1-sasaran-bumil--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-sasaran-bumil--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/sasaran/bumil/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="16"
               data-component="url">
    <br>
<p>ID asli bumil yang mau diedit. Example: <code>16</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nik</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nik"                data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="1301020000000001"
               data-component="body">
    <br>
<p>NIK Ibu Hamil. Must be 16 digits. Example: <code>1301020000000001</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>no_kk</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="no_kk"                data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="1301020000000002"
               data-component="body">
    <br>
<p>Nomor KK. Must be 16 digits. Example: <code>1301020000000002</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nama_ibu</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nama_ibu"                data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="Ny. Fitri"
               data-component="body">
    <br>
<p>Nama lengkap Ibu. Must not be greater than 255 characters. Example: <code>Ny. Fitri</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tanggal_lahir</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tanggal_lahir"                data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="1995-08-17"
               data-component="body">
    <br>
<p>Tanggal Lahir. Must be a valid date. Must be a date before or equal to <code>today</code>. Must be a date before or equal to <code>-10 years</code>. Example: <code>1995-08-17</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>kehamilan_ke</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="kehamilan_ke"                data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="2"
               data-component="body">
    <br>
<p>Kehamilan anak ke berapa. Must be at least 1. Example: <code>2</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>jarak_tahun</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="jarak_tahun"                data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="3"
               data-component="body">
    <br>
<p>Jarak kehamilan sebelumnya dalam tahun (0 jika anak pertama). Must be at least 0. Example: <code>3</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>jarak_bulan</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="jarak_bulan"                data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="5"
               data-component="body">
    <br>
<p>Jarak kehamilan sebelumnya dalam bulan tambahan. Must be at least 0. Must not be greater than 11. Example: <code>5</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>berat_badan_sebelum_hamil</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="berat_badan_sebelum_hamil"                data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="55.5"
               data-component="body">
    <br>
<p>Berat badan dasar sebelum hamil (KG). Must be at least 30.0. Must not be greater than 150.0. Example: <code>55.5</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tinggi_badan</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="tinggi_badan"                data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="160"
               data-component="body">
    <br>
<p>Tinggi badan Ibu (CM). Must be at least 100.0. Must not be greater than 200.0. Example: <code>160</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>lila_baseline</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="lila_baseline"                data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="25.5"
               data-component="body">
    <br>
<p>Lingkar Lengan Atas dasar (CM). Must be at least 15.0. Must not be greater than 50.0. Example: <code>25.5</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hpht_pendaftaran</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="hpht_pendaftaran"                data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="2023-09-01"
               data-component="body">
    <br>
<p>Hari Pertama Haid Terakhir. Must be a valid date. Must be a date before or equal to <code>today</code>. Must be a date after or equal to <code>-11 months</code>. Example: <code>2023-09-01</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>riwayat_penyakit</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="riwayat_penyakit"                data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="Hipertensi"
               data-component="body">
    <br>
<p>Riwayat penyakit medis. Example: <code>Hipertensi</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>alergi</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="alergi"                data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="Paracetamol"
               data-component="body">
    <br>
<p>Alergi obat atau makanan. Example: <code>Paracetamol</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>kepemilikan_buku_kia</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="kepemilikan_buku_kia"                data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="1"
               data-component="body">
    <br>
<p>Memiliki buku KIA (1=Ya, 0=Tidak). Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nama_suami</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nama_suami"                data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="Tn. Joko"
               data-component="body">
    <br>
<p>Nama Suami. Must not be greater than 255 characters. Example: <code>Tn. Joko</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nik_suami</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nik_suami"                data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="1301020000000003"
               data-component="body">
    <br>
<p>NIK Suami. Must be 16 digits. Example: <code>1301020000000003</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>no_telp</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="no_telp"                data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="08123456789"
               data-component="body">
    <br>
<p>Nomor WhatsApp / HP. Must not be greater than 20 characters. Example: <code>08123456789</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>alamat_lengkap</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="alamat_lengkap"                data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="Jl. Kebenaran No 1"
               data-component="body">
    <br>
<p>Alamat lengkap. Example: <code>Jl. Kebenaran No 1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nagari_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nagari_id"                data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="1"
               data-component="body">
    <br>
<p>ID Nagari / Desa. Must match an existing stored value. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>posyandu_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="posyandu_id"                data-endpoint="PUTapi-v1-sasaran-bumil--id-"
               value="1"
               data-component="body">
    <br>
<p>ID Posyandu tempat berobat. Must match an existing stored value. Example: <code>1</code></p>
        </div>
        </form>

                    <h2 id="4-kelola-sasaran-POSTapi-v1-sasaran-bumil--id--kehamilan">Tambah Kehamilan Baru</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Bidan, Kader</b></aside>

<span id="example-requests-POSTapi-v1-sasaran-bumil--id--kehamilan">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://api-posyandu-ilp.test/api/v1/sasaran/bumil/16/kehamilan" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"kehamilan_ke\": 2,
    \"jarak_tahun\": 2,
    \"jarak_bulan\": 3,
    \"berat_badan_sebelum_hamil\": \"55.5\",
    \"tinggi_sebelum_hamil\": \"160.0\",
    \"lila_baseline\": \"24.5\",
    \"hpht_pendaftaran\": \"2024-01-01\",
    \"kepemilikan_buku_kia\": 1
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/sasaran/bumil/16/kehamilan"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "kehamilan_ke": 2,
    "jarak_tahun": 2,
    "jarak_bulan": 3,
    "berat_badan_sebelum_hamil": "55.5",
    "tinggi_sebelum_hamil": "160.0",
    "lila_baseline": "24.5",
    "hpht_pendaftaran": "2024-01-01",
    "kepemilikan_buku_kia": 1
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-sasaran-bumil--id--kehamilan">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Episode kehamilan baru berhasil ditambahkan.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Validasi gagal.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-sasaran-bumil--id--kehamilan" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-sasaran-bumil--id--kehamilan"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-sasaran-bumil--id--kehamilan"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-sasaran-bumil--id--kehamilan" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-sasaran-bumil--id--kehamilan">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-sasaran-bumil--id--kehamilan" data-method="POST"
      data-path="api/v1/sasaran/bumil/{id}/kehamilan"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-sasaran-bumil--id--kehamilan', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-sasaran-bumil--id--kehamilan"
                    onclick="tryItOut('POSTapi-v1-sasaran-bumil--id--kehamilan');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-sasaran-bumil--id--kehamilan"
                    onclick="cancelTryOut('POSTapi-v1-sasaran-bumil--id--kehamilan');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-sasaran-bumil--id--kehamilan"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/sasaran/bumil/{id}/kehamilan</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-sasaran-bumil--id--kehamilan"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-sasaran-bumil--id--kehamilan"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-sasaran-bumil--id--kehamilan"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="POSTapi-v1-sasaran-bumil--id--kehamilan"
               value="16"
               data-component="url">
    <br>
<p>ID ibu hamil. Example: <code>16</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>kehamilan_ke</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="kehamilan_ke"                data-endpoint="POSTapi-v1-sasaran-bumil--id--kehamilan"
               value="2"
               data-component="body">
    <br>
<p>Kehamilan ke berapa (harus lebih besar dari riwayat sebelumnya). Example: <code>2</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>jarak_tahun</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="jarak_tahun"                data-endpoint="POSTapi-v1-sasaran-bumil--id--kehamilan"
               value="2"
               data-component="body">
    <br>
<p>nullable Jarak kehamilan sebelumnya dalam tahun. Example: <code>2</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>jarak_bulan</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="jarak_bulan"                data-endpoint="POSTapi-v1-sasaran-bumil--id--kehamilan"
               value="3"
               data-component="body">
    <br>
<p>nullable Jarak kehamilan sebelumnya dalam bulan (0-11). Example: <code>3</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>berat_badan_sebelum_hamil</code></b>&nbsp;&nbsp;
<small>numeric</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="berat_badan_sebelum_hamil"                data-endpoint="POSTapi-v1-sasaran-bumil--id--kehamilan"
               value="55.5"
               data-component="body">
    <br>
<p>nullable Berat badan sebelum hamil (KG). Example: <code>55.5</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tinggi_sebelum_hamil</code></b>&nbsp;&nbsp;
<small>numeric</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tinggi_sebelum_hamil"                data-endpoint="POSTapi-v1-sasaran-bumil--id--kehamilan"
               value="160.0"
               data-component="body">
    <br>
<p>nullable Tinggi badan sebelum hamil (CM). Example: <code>160.0</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>lila_baseline</code></b>&nbsp;&nbsp;
<small>numeric</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="lila_baseline"                data-endpoint="POSTapi-v1-sasaran-bumil--id--kehamilan"
               value="24.5"
               data-component="body">
    <br>
<p>nullable Lingkar Lengan Atas (LiLA) baseline (CM). Example: <code>24.5</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>hpht_pendaftaran</code></b>&nbsp;&nbsp;
<small>date</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="hpht_pendaftaran"                data-endpoint="POSTapi-v1-sasaran-bumil--id--kehamilan"
               value="2024-01-01"
               data-component="body">
    <br>
<p>Hari Pertama Haid Terakhir. Example: <code>2024-01-01</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>kepemilikan_buku_kia</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="kepemilikan_buku_kia"                data-endpoint="POSTapi-v1-sasaran-bumil--id--kehamilan"
               value="1"
               data-component="body">
    <br>
<p>Status kepemilikan buku KIA (1 = Ya, 0 = Tidak). Example: <code>1</code></p>
        </div>
        </form>

                    <h2 id="4-kelola-sasaran-PUTapi-v1-sasaran-bumil--id--tutup-kehamilan">Tutup Kehamilan</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Bidan, Kader</b></aside>
<p>Mengakhiri status kehamilan aktif secara manual (selesai/keguguran).</p>

<span id="example-requests-PUTapi-v1-sasaran-bumil--id--tutup-kehamilan">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/sasaran/bumil/16/tutup-kehamilan" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"status\": \"selesai\",
    \"tanggal_selesai\": \"2024-05-15\",
    \"catatan\": \"Lahir normal tanpa komplikasi\",
    \"persalinan_ke\": 1,
    \"tempat_persalinan\": \"Puskesmas Harapan\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/sasaran/bumil/16/tutup-kehamilan"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "status": "selesai",
    "tanggal_selesai": "2024-05-15",
    "catatan": "Lahir normal tanpa komplikasi",
    "persalinan_ke": 1,
    "tempat_persalinan": "Puskesmas Harapan"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-sasaran-bumil--id--tutup-kehamilan">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Status kehamilan berhasil diperbarui.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Ibu ini tidak memiliki status kehamilan aktif yang dapat ditutup.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-sasaran-bumil--id--tutup-kehamilan" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-sasaran-bumil--id--tutup-kehamilan"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-sasaran-bumil--id--tutup-kehamilan"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-sasaran-bumil--id--tutup-kehamilan" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-sasaran-bumil--id--tutup-kehamilan">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-sasaran-bumil--id--tutup-kehamilan" data-method="PUT"
      data-path="api/v1/sasaran/bumil/{id}/tutup-kehamilan"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-sasaran-bumil--id--tutup-kehamilan', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-sasaran-bumil--id--tutup-kehamilan"
                    onclick="tryItOut('PUTapi-v1-sasaran-bumil--id--tutup-kehamilan');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-sasaran-bumil--id--tutup-kehamilan"
                    onclick="cancelTryOut('PUTapi-v1-sasaran-bumil--id--tutup-kehamilan');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-sasaran-bumil--id--tutup-kehamilan"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/sasaran/bumil/{id}/tutup-kehamilan</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-sasaran-bumil--id--tutup-kehamilan"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-sasaran-bumil--id--tutup-kehamilan"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-sasaran-bumil--id--tutup-kehamilan"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-v1-sasaran-bumil--id--tutup-kehamilan"
               value="16"
               data-component="url">
    <br>
<p>ID ibu hamil. Example: <code>16</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status"                data-endpoint="PUTapi-v1-sasaran-bumil--id--tutup-kehamilan"
               value="selesai"
               data-component="body">
    <br>
<p>Status penutupan kehamilan (selesai/keguguran). Example: <code>selesai</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>selesai</code></li> <li><code>keguguran</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tanggal_selesai</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tanggal_selesai"                data-endpoint="PUTapi-v1-sasaran-bumil--id--tutup-kehamilan"
               value="2024-05-15"
               data-component="body">
    <br>
<p>Tanggal melahirkan atau keguguran (YYYY-MM-DD). Must be a valid date. Must be a date before or equal to <code>today</code>. Example: <code>2024-05-15</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>catatan</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="catatan"                data-endpoint="PUTapi-v1-sasaran-bumil--id--tutup-kehamilan"
               value="Lahir normal tanpa komplikasi"
               data-component="body">
    <br>
<p>Catatan klinis tambahan. Must not be greater than 1000 characters. Example: <code>Lahir normal tanpa komplikasi</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>persalinan_ke</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="persalinan_ke"                data-endpoint="PUTapi-v1-sasaran-bumil--id--tutup-kehamilan"
               value="1"
               data-component="body">
    <br>
<p>Persalinan anak ke berapa (wajib jika status=selesai). This field is required when <code>status</code> is <code>selesai</code>. Must be at least 1. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tempat_persalinan</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tempat_persalinan"                data-endpoint="PUTapi-v1-sasaran-bumil--id--tutup-kehamilan"
               value="Puskesmas Harapan"
               data-component="body">
    <br>
<p>Tempat bersalin (wajib jika status=selesai). This field is required when <code>status</code> is <code>selesai</code>. Must not be greater than 255 characters. Example: <code>Puskesmas Harapan</code></p>
        </div>
        </form>

                    <h2 id="4-kelola-sasaran-DELETEapi-v1-sasaran-bumil--id-">Hapus Sasaran Ibu Hamil</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="warning">Hak Akses: <b>Bidan</b></aside>
<p>Melakukan Soft Delete jika bumil pindah atau wafat. Hanya Bidan.</p>

<span id="example-requests-DELETEapi-v1-sasaran-bumil--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://api-posyandu-ilp.test/api/v1/sasaran/bumil/16" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/sasaran/bumil/16"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-sasaran-bumil--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Data ibu hamil berhasil dihapus dari sistem.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-sasaran-bumil--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-sasaran-bumil--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-sasaran-bumil--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-sasaran-bumil--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-sasaran-bumil--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-sasaran-bumil--id-" data-method="DELETE"
      data-path="api/v1/sasaran/bumil/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-sasaran-bumil--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-sasaran-bumil--id-"
                    onclick="tryItOut('DELETEapi-v1-sasaran-bumil--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-sasaran-bumil--id-"
                    onclick="cancelTryOut('DELETEapi-v1-sasaran-bumil--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-sasaran-bumil--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/sasaran/bumil/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-sasaran-bumil--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-sasaran-bumil--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-sasaran-bumil--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="DELETEapi-v1-sasaran-bumil--id-"
               value="16"
               data-component="url">
    <br>
<p>ID ibu hamil. Example: <code>16</code></p>
            </div>
                    </form>

                <h1 id="5-jadwal-operasional">5. Jadwal & Operasional</h1>

    <p>Endpoint untuk mengelola jadwal kegiatan posyandu, approval dari Kepala Puskesmas, serta memulai/menutup sesi pelayanan harian.</p>

                                <h2 id="5-jadwal-operasional-GETapi-v1-jadwal-posyandu">Lihat Semua Jadwal Posyandu</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Semua Role</b> (Data difilter otomatis berdasarkan wilayah Posyandu/jadwal penugasan)</aside>
<p>Menampilkan daftar jadwal posyandu (yang akan datang maupun yang sudah lewat).</p>

<span id="example-requests-GETapi-v1-jadwal-posyandu">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/jadwal-posyandu" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/jadwal-posyandu"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-jadwal-posyandu">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Jadwal posyandu berhasil dimuat.&quot;,
    &quot;data&quot;: []
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-jadwal-posyandu" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-jadwal-posyandu"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-jadwal-posyandu"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-jadwal-posyandu" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-jadwal-posyandu">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-jadwal-posyandu" data-method="GET"
      data-path="api/v1/jadwal-posyandu"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-jadwal-posyandu', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-jadwal-posyandu"
                    onclick="tryItOut('GETapi-v1-jadwal-posyandu');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-jadwal-posyandu"
                    onclick="cancelTryOut('GETapi-v1-jadwal-posyandu');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-jadwal-posyandu"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/jadwal-posyandu</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-jadwal-posyandu"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-jadwal-posyandu"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-jadwal-posyandu"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="5-jadwal-operasional-GETapi-v1-jadwal-posyandu-current">Cek Sesi Posyandu Aktif (Hari Ini)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Bidan, Nakes, Kader, Petugas Gizi</b></aside>
<p>Mengecek apakah hari ini ada sesi pelayanan Posyandu yang sedang berlangsung.</p>

<span id="example-requests-GETapi-v1-jadwal-posyandu-current">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/jadwal-posyandu/current" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/jadwal-posyandu/current"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-jadwal-posyandu-current">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Jadwal aktif ditemukan.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Tidak ada jadwal aktif hari ini.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-jadwal-posyandu-current" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-jadwal-posyandu-current"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-jadwal-posyandu-current"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-jadwal-posyandu-current" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-jadwal-posyandu-current">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-jadwal-posyandu-current" data-method="GET"
      data-path="api/v1/jadwal-posyandu/current"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-jadwal-posyandu-current', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-jadwal-posyandu-current"
                    onclick="tryItOut('GETapi-v1-jadwal-posyandu-current');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-jadwal-posyandu-current"
                    onclick="cancelTryOut('GETapi-v1-jadwal-posyandu-current');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-jadwal-posyandu-current"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/jadwal-posyandu/current</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-jadwal-posyandu-current"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-jadwal-posyandu-current"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-jadwal-posyandu-current"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="5-jadwal-operasional-POSTapi-v1-jadwal-posyandu-start">Buka Sesi Pelayanan (Start)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="warning">Hak Akses Eksklusif: <b>Bidan</b> (Terbatas pada Posyandu wilayahnya)</aside>
<p>Membuka sesi pelayanan pada hari H agar pendaftaran bisa dilakukan.</p>

<span id="example-requests-POSTapi-v1-jadwal-posyandu-start">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://api-posyandu-ilp.test/api/v1/jadwal-posyandu/start" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"posyandu_id\": 1
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/jadwal-posyandu/start"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "posyandu_id": 1
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-jadwal-posyandu-start">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Sesi Posyandu berhasil dibuka!&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Jadwal ini belum disetujui oleh Kepala Puskesmas.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-jadwal-posyandu-start" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-jadwal-posyandu-start"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-jadwal-posyandu-start"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-jadwal-posyandu-start" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-jadwal-posyandu-start">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-jadwal-posyandu-start" data-method="POST"
      data-path="api/v1/jadwal-posyandu/start"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-jadwal-posyandu-start', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-jadwal-posyandu-start"
                    onclick="tryItOut('POSTapi-v1-jadwal-posyandu-start');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-jadwal-posyandu-start"
                    onclick="cancelTryOut('POSTapi-v1-jadwal-posyandu-start');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-jadwal-posyandu-start"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/jadwal-posyandu/start</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-jadwal-posyandu-start"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-jadwal-posyandu-start"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-jadwal-posyandu-start"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>posyandu_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="posyandu_id"                data-endpoint="POSTapi-v1-jadwal-posyandu-start"
               value="1"
               data-component="body">
    <br>
<p>ID Posyandu yang sesinya akan dimulai. Example: <code>1</code></p>
        </div>
        </form>

                    <h2 id="5-jadwal-operasional-POSTapi-v1-jadwal-posyandu-close">Tutup Sesi Pelayanan (Close)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="warning">Hak Akses Eksklusif: <b>Bidan</b> (Terbatas pada Posyandu wilayahnya)</aside>
<p>Mengakhiri sesi pelayanan posyandu pada hari tersebut.</p>

<span id="example-requests-POSTapi-v1-jadwal-posyandu-close">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://api-posyandu-ilp.test/api/v1/jadwal-posyandu/close" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"posyandu_id\": 1,
    \"force\": true
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/jadwal-posyandu/close"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "posyandu_id": 1,
    "force": true
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-jadwal-posyandu-close">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Sesi Posyandu berhasil ditutup. Sistem telah otomatis menyusun Daftar Mangkir untuk keperluan Kunjungan Rumah.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (409):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Masih ada kunjungan aktif di Langkah pelayanan.&quot;,
    &quot;active_visits&quot;: {}
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-jadwal-posyandu-close" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-jadwal-posyandu-close"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-jadwal-posyandu-close"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-jadwal-posyandu-close" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-jadwal-posyandu-close">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-jadwal-posyandu-close" data-method="POST"
      data-path="api/v1/jadwal-posyandu/close"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-jadwal-posyandu-close', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-jadwal-posyandu-close"
                    onclick="tryItOut('POSTapi-v1-jadwal-posyandu-close');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-jadwal-posyandu-close"
                    onclick="cancelTryOut('POSTapi-v1-jadwal-posyandu-close');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-jadwal-posyandu-close"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/jadwal-posyandu/close</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-jadwal-posyandu-close"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-jadwal-posyandu-close"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-jadwal-posyandu-close"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>posyandu_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="posyandu_id"                data-endpoint="POSTapi-v1-jadwal-posyandu-close"
               value="1"
               data-component="body">
    <br>
<p>ID Posyandu. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>force</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v1-jadwal-posyandu-close" style="display: none">
            <input type="radio" name="force"
                   value="true"
                   data-endpoint="POSTapi-v1-jadwal-posyandu-close"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-jadwal-posyandu-close" style="display: none">
            <input type="radio" name="force"
                   value="false"
                   data-endpoint="POSTapi-v1-jadwal-posyandu-close"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>nullable Paksa tutup meskipun masih ada kunjungan aktif. Example: <code>true</code></p>
        </div>
        </form>

                    <h2 id="5-jadwal-operasional-POSTapi-v1-jadwal-posyandu">Buat Jadwal Posyandu Baru</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Koordinator Imunisasi</b></aside>
<p>Koordinator Imunisasi mengajukan jadwal posyandu untuk tanggal tertentu.
Status default adalah "menunggu_acc".</p>

<span id="example-requests-POSTapi-v1-jadwal-posyandu">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://api-posyandu-ilp.test/api/v1/jadwal-posyandu" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"posyandu_id\": 1,
    \"tanggal_sesi\": \"2024-10-15\",
    \"petugas\": [
        2,
        3
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/jadwal-posyandu"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "posyandu_id": 1,
    "tanggal_sesi": "2024-10-15",
    "petugas": [
        2,
        3
    ]
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-jadwal-posyandu">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Jadwal berhasil diajukan, menunggu persetujuan.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Validasi gagal.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-jadwal-posyandu" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-jadwal-posyandu"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-jadwal-posyandu"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-jadwal-posyandu" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-jadwal-posyandu">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-jadwal-posyandu" data-method="POST"
      data-path="api/v1/jadwal-posyandu"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-jadwal-posyandu', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-jadwal-posyandu"
                    onclick="tryItOut('POSTapi-v1-jadwal-posyandu');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-jadwal-posyandu"
                    onclick="cancelTryOut('POSTapi-v1-jadwal-posyandu');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-jadwal-posyandu"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/jadwal-posyandu</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-jadwal-posyandu"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-jadwal-posyandu"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-jadwal-posyandu"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>posyandu_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="posyandu_id"                data-endpoint="POSTapi-v1-jadwal-posyandu"
               value="1"
               data-component="body">
    <br>
<p>ID Posyandu. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tanggal_sesi</code></b>&nbsp;&nbsp;
<small>date</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tanggal_sesi"                data-endpoint="POSTapi-v1-jadwal-posyandu"
               value="2024-10-15"
               data-component="body">
    <br>
<p>Tanggal pelaksanaan sesi posyandu. Example: <code>2024-10-15</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>petugas</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="petugas[0]"                data-endpoint="POSTapi-v1-jadwal-posyandu"
               data-component="body">
        <input type="text" style="display: none"
               name="petugas[1]"                data-endpoint="POSTapi-v1-jadwal-posyandu"
               data-component="body">
    <br>
<p>nullable Array ID pengguna (users) yang ditugaskan.</p>
        </div>
        </form>

                    <h2 id="5-jadwal-operasional-PUTapi-v1-jadwal-posyandu--id-">Ubah Jadwal Posyandu</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Koordinator Imunisasi</b></aside>
<p>Mengubah data jadwal posyandu (hanya bisa jika belum disetujui atau batal).</p>

<span id="example-requests-PUTapi-v1-jadwal-posyandu--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/jadwal-posyandu/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"posyandu_id\": 1,
    \"tanggal_sesi\": \"2024-10-15\",
    \"petugas\": [
        2,
        3
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/jadwal-posyandu/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "posyandu_id": 1,
    "tanggal_sesi": "2024-10-15",
    "petugas": [
        2,
        3
    ]
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-jadwal-posyandu--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Jadwal Posyandu berhasil diperbarui.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Validasi gagal.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-jadwal-posyandu--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-jadwal-posyandu--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-jadwal-posyandu--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-jadwal-posyandu--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-jadwal-posyandu--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-jadwal-posyandu--id-" data-method="PUT"
      data-path="api/v1/jadwal-posyandu/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-jadwal-posyandu--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-jadwal-posyandu--id-"
                    onclick="tryItOut('PUTapi-v1-jadwal-posyandu--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-jadwal-posyandu--id-"
                    onclick="cancelTryOut('PUTapi-v1-jadwal-posyandu--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-jadwal-posyandu--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/jadwal-posyandu/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-jadwal-posyandu--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-jadwal-posyandu--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-jadwal-posyandu--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-v1-jadwal-posyandu--id-"
               value="1"
               data-component="url">
    <br>
<p>ID Jadwal Posyandu. Example: <code>1</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>posyandu_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="posyandu_id"                data-endpoint="PUTapi-v1-jadwal-posyandu--id-"
               value="1"
               data-component="body">
    <br>
<p>ID Posyandu. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tanggal_sesi</code></b>&nbsp;&nbsp;
<small>date</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tanggal_sesi"                data-endpoint="PUTapi-v1-jadwal-posyandu--id-"
               value="2024-10-15"
               data-component="body">
    <br>
<p>Tanggal pelaksanaan. Example: <code>2024-10-15</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>petugas</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="petugas[0]"                data-endpoint="PUTapi-v1-jadwal-posyandu--id-"
               data-component="body">
        <input type="text" style="display: none"
               name="petugas[1]"                data-endpoint="PUTapi-v1-jadwal-posyandu--id-"
               data-component="body">
    <br>
<p>nullable Array ID pengguna.</p>
        </div>
        </form>

                    <h2 id="5-jadwal-operasional-DELETEapi-v1-jadwal-posyandu--id-">Hapus Jadwal Posyandu</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="warning">Hak Akses: <b>Koordinator Imunisasi</b></aside>
<p>Menghapus jadwal. Jika sesi sudah pernah berjalan (ada transaksi), jadwal tidak bisa dihapus.</p>

<span id="example-requests-DELETEapi-v1-jadwal-posyandu--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://api-posyandu-ilp.test/api/v1/jadwal-posyandu/architecto" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/jadwal-posyandu/architecto"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-jadwal-posyandu--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Jadwal berhasil dihapus.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Jadwal ini sudah memiliki data pendaftaran.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-jadwal-posyandu--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-jadwal-posyandu--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-jadwal-posyandu--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-jadwal-posyandu--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-jadwal-posyandu--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-jadwal-posyandu--id-" data-method="DELETE"
      data-path="api/v1/jadwal-posyandu/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-jadwal-posyandu--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-jadwal-posyandu--id-"
                    onclick="tryItOut('DELETEapi-v1-jadwal-posyandu--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-jadwal-posyandu--id-"
                    onclick="cancelTryOut('DELETEapi-v1-jadwal-posyandu--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-jadwal-posyandu--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/jadwal-posyandu/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-jadwal-posyandu--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-jadwal-posyandu--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-jadwal-posyandu--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="DELETEapi-v1-jadwal-posyandu--id-"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the jadwal posyandu. Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="5-jadwal-operasional-PATCHapi-v1-jadwal-posyandu--id--approve">Persetujuan (Approval) Jadwal</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="warning">Hak Akses: <b>Kepala Puskesmas</b></aside>
<p>Kepala Puskesmas menyetujui atau menolak pengajuan jadwal posyandu.</p>

<span id="example-requests-PATCHapi-v1-jadwal-posyandu--id--approve">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PATCH \
    "http://api-posyandu-ilp.test/api/v1/jadwal-posyandu/architecto/approve" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"status_acc\": \"disetujui\",
    \"alasan_penolakan\": \"Tanggal bentrok\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/jadwal-posyandu/architecto/approve"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "status_acc": "disetujui",
    "alasan_penolakan": "Tanggal bentrok"
};

fetch(url, {
    method: "PATCH",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PATCHapi-v1-jadwal-posyandu--id--approve">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Status jadwal berhasil diperbarui.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PATCHapi-v1-jadwal-posyandu--id--approve" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PATCHapi-v1-jadwal-posyandu--id--approve"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PATCHapi-v1-jadwal-posyandu--id--approve"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PATCHapi-v1-jadwal-posyandu--id--approve" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PATCHapi-v1-jadwal-posyandu--id--approve">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PATCHapi-v1-jadwal-posyandu--id--approve" data-method="PATCH"
      data-path="api/v1/jadwal-posyandu/{id}/approve"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PATCHapi-v1-jadwal-posyandu--id--approve', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PATCHapi-v1-jadwal-posyandu--id--approve"
                    onclick="tryItOut('PATCHapi-v1-jadwal-posyandu--id--approve');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PATCHapi-v1-jadwal-posyandu--id--approve"
                    onclick="cancelTryOut('PATCHapi-v1-jadwal-posyandu--id--approve');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PATCHapi-v1-jadwal-posyandu--id--approve"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/v1/jadwal-posyandu/{id}/approve</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PATCHapi-v1-jadwal-posyandu--id--approve"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PATCHapi-v1-jadwal-posyandu--id--approve"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PATCHapi-v1-jadwal-posyandu--id--approve"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PATCHapi-v1-jadwal-posyandu--id--approve"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the jadwal posyandu. Example: <code>architecto</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>status_acc</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status_acc"                data-endpoint="PATCHapi-v1-jadwal-posyandu--id--approve"
               value="disetujui"
               data-component="body">
    <br>
<p>Status persetujuan ('disetujui' atau 'ditolak'). Example: <code>disetujui</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>alasan_penolakan</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="alasan_penolakan"                data-endpoint="PATCHapi-v1-jadwal-posyandu--id--approve"
               value="Tanggal bentrok"
               data-component="body">
    <br>
<p>nullable Alasan jika ditolak. Example: <code>Tanggal bentrok</code></p>
        </div>
        </form>

                    <h2 id="5-jadwal-operasional-GETapi-v1-jadwal-mpasi">Lihat Semua Jadwal Gizi/MPASI</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Semua Role</b> (Data difilter otomatis berdasarkan wilayah Posyandu/jadwal penugasan)</aside>
<p>Menampilkan daftar jadwal posyandu mana saja yang sudah ditugaskan petugas gizi.</p>

<span id="example-requests-GETapi-v1-jadwal-mpasi">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/jadwal-mpasi" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/jadwal-mpasi"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-jadwal-mpasi">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Berhasil memuat jadwal monitoring MPASI.&quot;,
    &quot;data&quot;: []
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-jadwal-mpasi" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-jadwal-mpasi"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-jadwal-mpasi"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-jadwal-mpasi" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-jadwal-mpasi">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-jadwal-mpasi" data-method="GET"
      data-path="api/v1/jadwal-mpasi"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-jadwal-mpasi', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-jadwal-mpasi"
                    onclick="tryItOut('GETapi-v1-jadwal-mpasi');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-jadwal-mpasi"
                    onclick="cancelTryOut('GETapi-v1-jadwal-mpasi');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-jadwal-mpasi"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/jadwal-mpasi</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-jadwal-mpasi"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-jadwal-mpasi"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-jadwal-mpasi"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="5-jadwal-operasional-POSTapi-v1-jadwal-mpasi">Buat Jadwal MPASI Baru</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Koordinator Gizi</b></aside>
<p>Koordinator Gizi mengajukan jadwal MPASI dengan menugaskan petugas gizi ke jadwal posyandu tertentu.</p>

<span id="example-requests-POSTapi-v1-jadwal-mpasi">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://api-posyandu-ilp.test/api/v1/jadwal-mpasi" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"jadwal_posyandu_id\": 1,
    \"petugas\": [
        3,
        4
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/jadwal-mpasi"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "jadwal_posyandu_id": 1,
    "petugas": [
        3,
        4
    ]
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-jadwal-mpasi">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Jadwal Monitoring MPASI berhasil dibuat dan menunggu persetujuan.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Jadwal ini sudah memiliki plot petugas gizi.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Tidak dapat membuat jadwal MPASI pada jadwal Posyandu yang sudah aktif atau selesai.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Tidak dapat membuat jadwal MPASI pada jadwal Posyandu yang telah ditolak.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Tidak dapat membuat jadwal MPASI pada jadwal Posyandu yang tanggalnya sudah lewat.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-jadwal-mpasi" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-jadwal-mpasi"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-jadwal-mpasi"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-jadwal-mpasi" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-jadwal-mpasi">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-jadwal-mpasi" data-method="POST"
      data-path="api/v1/jadwal-mpasi"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-jadwal-mpasi', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-jadwal-mpasi"
                    onclick="tryItOut('POSTapi-v1-jadwal-mpasi');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-jadwal-mpasi"
                    onclick="cancelTryOut('POSTapi-v1-jadwal-mpasi');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-jadwal-mpasi"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/jadwal-mpasi</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-jadwal-mpasi"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-jadwal-mpasi"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-jadwal-mpasi"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>jadwal_posyandu_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="jadwal_posyandu_id"                data-endpoint="POSTapi-v1-jadwal-mpasi"
               value="1"
               data-component="body">
    <br>
<p>ID Jadwal Posyandu (yang akan didatangi). Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>petugas</code></b>&nbsp;&nbsp;
<small>integer[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="petugas[0]"                data-endpoint="POSTapi-v1-jadwal-mpasi"
               data-component="body">
        <input type="number" style="display: none"
               name="petugas[1]"                data-endpoint="POSTapi-v1-jadwal-mpasi"
               data-component="body">
    <br>
<p>nullable Array ID Petugas Gizi yang ditugaskan.</p>
        </div>
        </form>

                    <h2 id="5-jadwal-operasional-PUTapi-v1-jadwal-mpasi--id-">Ubah Penugasan Petugas Gizi</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Koordinator Gizi</b></aside>
<p>Koordinator Gizi mengubah daftar petugas gizi (jika jadwal belum disetujui).</p>

<span id="example-requests-PUTapi-v1-jadwal-mpasi--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/jadwal-mpasi/architecto" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"petugas\": [
        4
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/jadwal-mpasi/architecto"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "petugas": [
        4
    ]
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-jadwal-mpasi--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Jadwal Monitoring MPASI berhasil diperbarui.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Tidak bisa diubah karena sudah disetujui.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Tidak dapat mengubah jadwal MPASI pada jadwal Posyandu yang sudah aktif atau selesai.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Tidak dapat mengubah jadwal MPASI yang tanggal pelaksanaannya sudah lewat.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-jadwal-mpasi--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-jadwal-mpasi--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-jadwal-mpasi--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-jadwal-mpasi--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-jadwal-mpasi--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-jadwal-mpasi--id-" data-method="PUT"
      data-path="api/v1/jadwal-mpasi/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-jadwal-mpasi--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-jadwal-mpasi--id-"
                    onclick="tryItOut('PUTapi-v1-jadwal-mpasi--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-jadwal-mpasi--id-"
                    onclick="cancelTryOut('PUTapi-v1-jadwal-mpasi--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-jadwal-mpasi--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/jadwal-mpasi/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-jadwal-mpasi--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-jadwal-mpasi--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-jadwal-mpasi--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-v1-jadwal-mpasi--id-"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the jadwal mpasi. Example: <code>architecto</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>petugas</code></b>&nbsp;&nbsp;
<small>integer[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="petugas[0]"                data-endpoint="PUTapi-v1-jadwal-mpasi--id-"
               data-component="body">
        <input type="number" style="display: none"
               name="petugas[1]"                data-endpoint="PUTapi-v1-jadwal-mpasi--id-"
               data-component="body">
    <br>
<p>nullable Array ID Petugas Gizi yang ditugaskan.</p>
        </div>
        </form>

                    <h2 id="5-jadwal-operasional-DELETEapi-v1-jadwal-mpasi--id-">Hapus Jadwal MPASI</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="warning">Hak Akses: <b>Koordinator Gizi</b></aside>
<p>Koordinator Gizi membatalkan pengajuan jadwal MPASI.</p>

<span id="example-requests-DELETEapi-v1-jadwal-mpasi--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://api-posyandu-ilp.test/api/v1/jadwal-mpasi/architecto" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/jadwal-mpasi/architecto"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-jadwal-mpasi--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Jadwal Monitoring MPASI berhasil dihapus.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-jadwal-mpasi--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-jadwal-mpasi--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-jadwal-mpasi--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-jadwal-mpasi--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-jadwal-mpasi--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-jadwal-mpasi--id-" data-method="DELETE"
      data-path="api/v1/jadwal-mpasi/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-jadwal-mpasi--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-jadwal-mpasi--id-"
                    onclick="tryItOut('DELETEapi-v1-jadwal-mpasi--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-jadwal-mpasi--id-"
                    onclick="cancelTryOut('DELETEapi-v1-jadwal-mpasi--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-jadwal-mpasi--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/jadwal-mpasi/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-jadwal-mpasi--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-jadwal-mpasi--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-jadwal-mpasi--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="DELETEapi-v1-jadwal-mpasi--id-"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the jadwal mpasi. Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="5-jadwal-operasional-PATCHapi-v1-jadwal-mpasi--id--approve">Persetujuan (Approval) Jadwal MPASI</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="warning">Hak Akses: <b>Kepala Puskesmas</b></aside>
<p>Kepala Puskesmas menyetujui atau menolak penugasan petugas gizi ke lapangan.</p>

<span id="example-requests-PATCHapi-v1-jadwal-mpasi--id--approve">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PATCH \
    "http://api-posyandu-ilp.test/api/v1/jadwal-mpasi/architecto/approve" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"status_acc\": \"disetujui\",
    \"alasan_penolakan\": \"Kurang personil\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/jadwal-mpasi/architecto/approve"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "status_acc": "disetujui",
    "alasan_penolakan": "Kurang personil"
};

fetch(url, {
    method: "PATCH",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PATCHapi-v1-jadwal-mpasi--id--approve">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Persetujuan jadwal MPASI berhasil disimpan.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Input tidak valid.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PATCHapi-v1-jadwal-mpasi--id--approve" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PATCHapi-v1-jadwal-mpasi--id--approve"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PATCHapi-v1-jadwal-mpasi--id--approve"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PATCHapi-v1-jadwal-mpasi--id--approve" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PATCHapi-v1-jadwal-mpasi--id--approve">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PATCHapi-v1-jadwal-mpasi--id--approve" data-method="PATCH"
      data-path="api/v1/jadwal-mpasi/{id}/approve"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PATCHapi-v1-jadwal-mpasi--id--approve', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PATCHapi-v1-jadwal-mpasi--id--approve"
                    onclick="tryItOut('PATCHapi-v1-jadwal-mpasi--id--approve');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PATCHapi-v1-jadwal-mpasi--id--approve"
                    onclick="cancelTryOut('PATCHapi-v1-jadwal-mpasi--id--approve');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PATCHapi-v1-jadwal-mpasi--id--approve"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/v1/jadwal-mpasi/{id}/approve</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PATCHapi-v1-jadwal-mpasi--id--approve"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PATCHapi-v1-jadwal-mpasi--id--approve"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PATCHapi-v1-jadwal-mpasi--id--approve"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PATCHapi-v1-jadwal-mpasi--id--approve"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the jadwal mpasi. Example: <code>architecto</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>status_acc</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status_acc"                data-endpoint="PATCHapi-v1-jadwal-mpasi--id--approve"
               value="disetujui"
               data-component="body">
    <br>
<p>Status persetujuan ('disetujui' atau 'ditolak'). Example: <code>disetujui</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>alasan_penolakan</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="alasan_penolakan"                data-endpoint="PATCHapi-v1-jadwal-mpasi--id--approve"
               value="Kurang personil"
               data-component="body">
    <br>
<p>nullable Alasan jika ditolak. Example: <code>Kurang personil</code></p>
        </div>
        </form>

                <h1 id="6-pelayanan-kunjungan">6. Pelayanan & Kunjungan</h1>

    <p>Endpoint untuk mencatat dan memantau evaluasi Pemberian Makanan Pendamping ASI (MPASI) pada balita.</p>

                                <h2 id="6-pelayanan-kunjungan-GETapi-v1-monitoring-mpasi-balita--id-">Lihat Riwayat Evaluasi MPASI</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Semua Role</b></aside>
<p>Menampilkan riwayat evaluasi MPASI untuk balita tertentu.</p>

<span id="example-requests-GETapi-v1-monitoring-mpasi-balita--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/monitoring-mpasi/balita/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/monitoring-mpasi/balita/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-monitoring-mpasi-balita--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Riwayat evaluasi MPASI berhasil dimuat.&quot;,
    &quot;data&quot;: []
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data Balita tidak ditemukan.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-monitoring-mpasi-balita--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-monitoring-mpasi-balita--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-monitoring-mpasi-balita--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-monitoring-mpasi-balita--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-monitoring-mpasi-balita--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-monitoring-mpasi-balita--id-" data-method="GET"
      data-path="api/v1/monitoring-mpasi/balita/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-monitoring-mpasi-balita--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-monitoring-mpasi-balita--id-"
                    onclick="tryItOut('GETapi-v1-monitoring-mpasi-balita--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-monitoring-mpasi-balita--id-"
                    onclick="cancelTryOut('GETapi-v1-monitoring-mpasi-balita--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-monitoring-mpasi-balita--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/monitoring-mpasi/balita/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-monitoring-mpasi-balita--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-monitoring-mpasi-balita--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-monitoring-mpasi-balita--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="GETapi-v1-monitoring-mpasi-balita--id-"
               value="1"
               data-component="url">
    <br>
<p>ID Balita. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="6-pelayanan-kunjungan-POSTapi-v1-monitoring-mpasi">Catat Evaluasi MPASI Baru</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">
Hak Akses Berdasarkan Kondisi:
<ul>
<li><b>Posyandu Aktif (Hari H):</b> Kader</li>
<li><b>Sweeping (Kunjungan Rumah):</b> Kader, Bidan, Nakes</li>
</ul>
</aside>
<p>Menambahkan catatan evaluasi MPASI baru untuk balita pada rentang waktu tertentu.
Evaluasi dibatasi maksimal 1 kali per kuartal umur balita.</p>

<span id="example-requests-POSTapi-v1-monitoring-mpasi">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://api-posyandu-ilp.test/api/v1/monitoring-mpasi" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"balita_id\": 1,
    \"jadwal_mpasi_id\": 2,
    \"tanggal_monitoring\": \"2024-06-15\",
    \"asi\": true,
    \"mpasi_sereal\": true,
    \"mpasi_kacang\": false,
    \"mpasi_susu\": false,
    \"mpasi_daging_unggas\": true,
    \"mpasi_telur\": true,
    \"mpasi_buah_sayur_vita\": true,
    \"mpasi_buah_sayur_lain\": false,
    \"dapat_intervensi\": false
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/monitoring-mpasi"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "balita_id": 1,
    "jadwal_mpasi_id": 2,
    "tanggal_monitoring": "2024-06-15",
    "asi": true,
    "mpasi_sereal": true,
    "mpasi_kacang": false,
    "mpasi_susu": false,
    "mpasi_daging_unggas": true,
    "mpasi_telur": true,
    "mpasi_buah_sayur_vita": true,
    "mpasi_buah_sayur_lain": false,
    "dapat_intervensi": false
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-monitoring-mpasi">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Evaluasi MPASI berhasil disimpan.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data gagal disimpan: Balita sudah memiliki catatan evaluasi MPASI pada triwulan ini.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-monitoring-mpasi" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-monitoring-mpasi"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-monitoring-mpasi"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-monitoring-mpasi" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-monitoring-mpasi">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-monitoring-mpasi" data-method="POST"
      data-path="api/v1/monitoring-mpasi"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-monitoring-mpasi', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-monitoring-mpasi"
                    onclick="tryItOut('POSTapi-v1-monitoring-mpasi');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-monitoring-mpasi"
                    onclick="cancelTryOut('POSTapi-v1-monitoring-mpasi');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-monitoring-mpasi"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/monitoring-mpasi</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-monitoring-mpasi"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-monitoring-mpasi"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-monitoring-mpasi"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>balita_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="balita_id"                data-endpoint="POSTapi-v1-monitoring-mpasi"
               value="1"
               data-component="body">
    <br>
<p>ID Balita sasaran. Must match an existing stored value. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>jadwal_mpasi_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="jadwal_mpasi_id"                data-endpoint="POSTapi-v1-monitoring-mpasi"
               value="2"
               data-component="body">
    <br>
<p>ID Jadwal MPASI yang sudah disetujui (status_acc = disetujui). Example: <code>2</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tanggal_monitoring</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tanggal_monitoring"                data-endpoint="POSTapi-v1-monitoring-mpasi"
               value="2024-06-15"
               data-component="body">
    <br>
<p>Tanggal pencatatan monitoring. Must be a valid date. Must be a date before or equal to <code>today</code>. Example: <code>2024-06-15</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>asi</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v1-monitoring-mpasi" style="display: none">
            <input type="radio" name="asi"
                   value="true"
                   data-endpoint="POSTapi-v1-monitoring-mpasi"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-monitoring-mpasi" style="display: none">
            <input type="radio" name="asi"
                   value="false"
                   data-endpoint="POSTapi-v1-monitoring-mpasi"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Mendapat ASI (1=Ya, 0=Tidak). Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>mpasi_sereal</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v1-monitoring-mpasi" style="display: none">
            <input type="radio" name="mpasi_sereal"
                   value="true"
                   data-endpoint="POSTapi-v1-monitoring-mpasi"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-monitoring-mpasi" style="display: none">
            <input type="radio" name="mpasi_sereal"
                   value="false"
                   data-endpoint="POSTapi-v1-monitoring-mpasi"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Mendapat MPASI Sereal/Biji-bijian. Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>mpasi_kacang</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v1-monitoring-mpasi" style="display: none">
            <input type="radio" name="mpasi_kacang"
                   value="true"
                   data-endpoint="POSTapi-v1-monitoring-mpasi"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-monitoring-mpasi" style="display: none">
            <input type="radio" name="mpasi_kacang"
                   value="false"
                   data-endpoint="POSTapi-v1-monitoring-mpasi"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Mendapat MPASI Kacang-kacangan. Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>mpasi_susu</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v1-monitoring-mpasi" style="display: none">
            <input type="radio" name="mpasi_susu"
                   value="true"
                   data-endpoint="POSTapi-v1-monitoring-mpasi"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-monitoring-mpasi" style="display: none">
            <input type="radio" name="mpasi_susu"
                   value="false"
                   data-endpoint="POSTapi-v1-monitoring-mpasi"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Mendapat MPASI Susu Olahan. Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>mpasi_daging_unggas</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v1-monitoring-mpasi" style="display: none">
            <input type="radio" name="mpasi_daging_unggas"
                   value="true"
                   data-endpoint="POSTapi-v1-monitoring-mpasi"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-monitoring-mpasi" style="display: none">
            <input type="radio" name="mpasi_daging_unggas"
                   value="false"
                   data-endpoint="POSTapi-v1-monitoring-mpasi"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Mendapat MPASI Daging/Unggas/Ikan. Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>mpasi_telur</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v1-monitoring-mpasi" style="display: none">
            <input type="radio" name="mpasi_telur"
                   value="true"
                   data-endpoint="POSTapi-v1-monitoring-mpasi"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-monitoring-mpasi" style="display: none">
            <input type="radio" name="mpasi_telur"
                   value="false"
                   data-endpoint="POSTapi-v1-monitoring-mpasi"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Mendapat MPASI Telur. Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>mpasi_buah_sayur_vita</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v1-monitoring-mpasi" style="display: none">
            <input type="radio" name="mpasi_buah_sayur_vita"
                   value="true"
                   data-endpoint="POSTapi-v1-monitoring-mpasi"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-monitoring-mpasi" style="display: none">
            <input type="radio" name="mpasi_buah_sayur_vita"
                   value="false"
                   data-endpoint="POSTapi-v1-monitoring-mpasi"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Mendapat MPASI Buah/Sayur kaya Vit A. Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>mpasi_buah_sayur_lain</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v1-monitoring-mpasi" style="display: none">
            <input type="radio" name="mpasi_buah_sayur_lain"
                   value="true"
                   data-endpoint="POSTapi-v1-monitoring-mpasi"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-monitoring-mpasi" style="display: none">
            <input type="radio" name="mpasi_buah_sayur_lain"
                   value="false"
                   data-endpoint="POSTapi-v1-monitoring-mpasi"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Mendapat MPASI Buah/Sayur lainnya. Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>dapat_intervensi</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v1-monitoring-mpasi" style="display: none">
            <input type="radio" name="dapat_intervensi"
                   value="true"
                   data-endpoint="POSTapi-v1-monitoring-mpasi"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-monitoring-mpasi" style="display: none">
            <input type="radio" name="dapat_intervensi"
                   value="false"
                   data-endpoint="POSTapi-v1-monitoring-mpasi"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Mendapat intervensi MPASI tambahan. Example: <code>false</code></p>
        </div>
        </form>

                    <h2 id="6-pelayanan-kunjungan-PUTapi-v1-monitoring-mpasi--id-">Perbarui Evaluasi MPASI</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">
Hak Akses Berdasarkan Kondisi:
<ul>
<li><b>Posyandu Aktif (Hari H):</b> Kader, Petugas Gizi, Koordinator Gizi</li>
<li><b>Sweeping (Kunjungan Rumah):</b> Kader, Bidan, Nakes, Petugas Gizi, Koordinator Gizi</li>
<li><b>Revisi Historis (Data Lama):</b> Petugas Gizi (berjadwal), Koordinator Gizi</li>
</ul>
</aside>
<p>Memperbarui data evaluasi MPASI yang sudah pernah dicatat sebelumnya.</p>

<span id="example-requests-PUTapi-v1-monitoring-mpasi--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/monitoring-mpasi/architecto" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"tanggal_monitoring\": \"2024-06-15\",
    \"asi\": true,
    \"mpasi_sereal\": true,
    \"mpasi_kacang\": false,
    \"mpasi_susu\": false,
    \"mpasi_daging_unggas\": true,
    \"mpasi_telur\": true,
    \"mpasi_buah_sayur_vita\": true,
    \"mpasi_buah_sayur_lain\": false,
    \"dapat_intervensi\": false
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/monitoring-mpasi/architecto"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "tanggal_monitoring": "2024-06-15",
    "asi": true,
    "mpasi_sereal": true,
    "mpasi_kacang": false,
    "mpasi_susu": false,
    "mpasi_daging_unggas": true,
    "mpasi_telur": true,
    "mpasi_buah_sayur_vita": true,
    "mpasi_buah_sayur_lain": false,
    "dapat_intervensi": false
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-monitoring-mpasi--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Evaluasi MPASI berhasil diperbarui.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data evaluasi tidak ditemukan.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Input tidak valid.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-monitoring-mpasi--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-monitoring-mpasi--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-monitoring-mpasi--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-monitoring-mpasi--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-monitoring-mpasi--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-monitoring-mpasi--id-" data-method="PUT"
      data-path="api/v1/monitoring-mpasi/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-monitoring-mpasi--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-monitoring-mpasi--id-"
                    onclick="tryItOut('PUTapi-v1-monitoring-mpasi--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-monitoring-mpasi--id-"
                    onclick="cancelTryOut('PUTapi-v1-monitoring-mpasi--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-monitoring-mpasi--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/monitoring-mpasi/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-monitoring-mpasi--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-monitoring-mpasi--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-monitoring-mpasi--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-v1-monitoring-mpasi--id-"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the monitoring mpasi. Example: <code>architecto</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tanggal_monitoring</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tanggal_monitoring"                data-endpoint="PUTapi-v1-monitoring-mpasi--id-"
               value="2024-06-15"
               data-component="body">
    <br>
<p>Tanggal pencatatan monitoring. Must be a valid date. Must be a date before or equal to <code>today</code>. Example: <code>2024-06-15</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>asi</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-monitoring-mpasi--id-" style="display: none">
            <input type="radio" name="asi"
                   value="true"
                   data-endpoint="PUTapi-v1-monitoring-mpasi--id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-monitoring-mpasi--id-" style="display: none">
            <input type="radio" name="asi"
                   value="false"
                   data-endpoint="PUTapi-v1-monitoring-mpasi--id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Mendapat ASI (1=Ya, 0=Tidak). Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>mpasi_sereal</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-monitoring-mpasi--id-" style="display: none">
            <input type="radio" name="mpasi_sereal"
                   value="true"
                   data-endpoint="PUTapi-v1-monitoring-mpasi--id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-monitoring-mpasi--id-" style="display: none">
            <input type="radio" name="mpasi_sereal"
                   value="false"
                   data-endpoint="PUTapi-v1-monitoring-mpasi--id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Mendapat MPASI Sereal/Biji-bijian. Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>mpasi_kacang</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-monitoring-mpasi--id-" style="display: none">
            <input type="radio" name="mpasi_kacang"
                   value="true"
                   data-endpoint="PUTapi-v1-monitoring-mpasi--id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-monitoring-mpasi--id-" style="display: none">
            <input type="radio" name="mpasi_kacang"
                   value="false"
                   data-endpoint="PUTapi-v1-monitoring-mpasi--id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Mendapat MPASI Kacang-kacangan. Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>mpasi_susu</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-monitoring-mpasi--id-" style="display: none">
            <input type="radio" name="mpasi_susu"
                   value="true"
                   data-endpoint="PUTapi-v1-monitoring-mpasi--id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-monitoring-mpasi--id-" style="display: none">
            <input type="radio" name="mpasi_susu"
                   value="false"
                   data-endpoint="PUTapi-v1-monitoring-mpasi--id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Mendapat MPASI Susu Olahan. Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>mpasi_daging_unggas</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-monitoring-mpasi--id-" style="display: none">
            <input type="radio" name="mpasi_daging_unggas"
                   value="true"
                   data-endpoint="PUTapi-v1-monitoring-mpasi--id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-monitoring-mpasi--id-" style="display: none">
            <input type="radio" name="mpasi_daging_unggas"
                   value="false"
                   data-endpoint="PUTapi-v1-monitoring-mpasi--id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Mendapat MPASI Daging/Unggas/Ikan. Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>mpasi_telur</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-monitoring-mpasi--id-" style="display: none">
            <input type="radio" name="mpasi_telur"
                   value="true"
                   data-endpoint="PUTapi-v1-monitoring-mpasi--id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-monitoring-mpasi--id-" style="display: none">
            <input type="radio" name="mpasi_telur"
                   value="false"
                   data-endpoint="PUTapi-v1-monitoring-mpasi--id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Mendapat MPASI Telur. Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>mpasi_buah_sayur_vita</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-monitoring-mpasi--id-" style="display: none">
            <input type="radio" name="mpasi_buah_sayur_vita"
                   value="true"
                   data-endpoint="PUTapi-v1-monitoring-mpasi--id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-monitoring-mpasi--id-" style="display: none">
            <input type="radio" name="mpasi_buah_sayur_vita"
                   value="false"
                   data-endpoint="PUTapi-v1-monitoring-mpasi--id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Mendapat MPASI Buah/Sayur kaya Vit A. Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>mpasi_buah_sayur_lain</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-monitoring-mpasi--id-" style="display: none">
            <input type="radio" name="mpasi_buah_sayur_lain"
                   value="true"
                   data-endpoint="PUTapi-v1-monitoring-mpasi--id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-monitoring-mpasi--id-" style="display: none">
            <input type="radio" name="mpasi_buah_sayur_lain"
                   value="false"
                   data-endpoint="PUTapi-v1-monitoring-mpasi--id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Mendapat MPASI Buah/Sayur lainnya. Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>dapat_intervensi</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-monitoring-mpasi--id-" style="display: none">
            <input type="radio" name="dapat_intervensi"
                   value="true"
                   data-endpoint="PUTapi-v1-monitoring-mpasi--id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-monitoring-mpasi--id-" style="display: none">
            <input type="radio" name="dapat_intervensi"
                   value="false"
                   data-endpoint="PUTapi-v1-monitoring-mpasi--id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Mendapat intervensi MPASI tambahan. Example: <code>false</code></p>
        </div>
        </form>

                    <h2 id="6-pelayanan-kunjungan-DELETEapi-v1-monitoring-mpasi--id-">Hapus Evaluasi MPASI</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="warning">
Hak Akses Eksklusif: <b>Ahli Gizi</b>
<ul>
<li><b>Data Baru (Hari H):</b> Petugas Gizi, Koordinator Gizi</li>
<li><b>Revisi Historis (Data Lama):</b> Petugas Gizi (berjadwal), Koordinator Gizi</li>
</ul>
</aside>
<p>Menghapus catatan evaluasi MPASI tertentu secara aman (Soft Delete).</p>

<span id="example-requests-DELETEapi-v1-monitoring-mpasi--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://api-posyandu-ilp.test/api/v1/monitoring-mpasi/architecto" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/monitoring-mpasi/architecto"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-monitoring-mpasi--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Evaluasi MPASI berhasil dihapus.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data evaluasi tidak ditemukan.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-monitoring-mpasi--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-monitoring-mpasi--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-monitoring-mpasi--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-monitoring-mpasi--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-monitoring-mpasi--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-monitoring-mpasi--id-" data-method="DELETE"
      data-path="api/v1/monitoring-mpasi/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-monitoring-mpasi--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-monitoring-mpasi--id-"
                    onclick="tryItOut('DELETEapi-v1-monitoring-mpasi--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-monitoring-mpasi--id-"
                    onclick="cancelTryOut('DELETEapi-v1-monitoring-mpasi--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-monitoring-mpasi--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/monitoring-mpasi/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-monitoring-mpasi--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-monitoring-mpasi--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-monitoring-mpasi--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="DELETEapi-v1-monitoring-mpasi--id-"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the monitoring mpasi. Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="6-pelayanan-kunjungan-GETapi-v1-antrean-hari-ini">Semua Antrean (Hari Ini)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Semua Role</b></aside>
<p>Menampilkan seluruh balita dan bumil yang hadir hari ini.</p>

<span id="example-requests-GETapi-v1-antrean-hari-ini">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/antrean/hari-ini?posyandu_id=1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/antrean/hari-ini"
);

const params = {
    "posyandu_id": "1",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-antrean-hari-ini">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Data antrean berhasil dimuat.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-antrean-hari-ini" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-antrean-hari-ini"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-antrean-hari-ini"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-antrean-hari-ini" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-antrean-hari-ini">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-antrean-hari-ini" data-method="GET"
      data-path="api/v1/antrean/hari-ini"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-antrean-hari-ini', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-antrean-hari-ini"
                    onclick="tryItOut('GETapi-v1-antrean-hari-ini');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-antrean-hari-ini"
                    onclick="cancelTryOut('GETapi-v1-antrean-hari-ini');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-antrean-hari-ini"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/antrean/hari-ini</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-antrean-hari-ini"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-antrean-hari-ini"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-antrean-hari-ini"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>posyandu_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="posyandu_id"                data-endpoint="GETapi-v1-antrean-hari-ini"
               value="1"
               data-component="query">
    <br>
<p>nullable Filter ID Posyandu (Opsional). Example: <code>1</code></p>
            </div>
                </form>

                    <h2 id="6-pelayanan-kunjungan-GETapi-v1-antrean-mangkir">Daftar Sasaran Mangkir</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Semua Role</b></aside>
<p>Menampilkan sasaran yang belum hadir di sesi posyandu hari ini.</p>

<span id="example-requests-GETapi-v1-antrean-mangkir">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/antrean/mangkir?posyandu_id=1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/antrean/mangkir"
);

const params = {
    "posyandu_id": "1",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-antrean-mangkir">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Berhasil memuat daftar sasaran mangkir / belum hadir.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-antrean-mangkir" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-antrean-mangkir"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-antrean-mangkir"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-antrean-mangkir" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-antrean-mangkir">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-antrean-mangkir" data-method="GET"
      data-path="api/v1/antrean/mangkir"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-antrean-mangkir', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-antrean-mangkir"
                    onclick="tryItOut('GETapi-v1-antrean-mangkir');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-antrean-mangkir"
                    onclick="cancelTryOut('GETapi-v1-antrean-mangkir');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-antrean-mangkir"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/antrean/mangkir</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-antrean-mangkir"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-antrean-mangkir"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-antrean-mangkir"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>posyandu_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="posyandu_id"                data-endpoint="GETapi-v1-antrean-mangkir"
               value="1"
               data-component="query">
    <br>
<p>nullable Filter ID Posyandu (Opsional). Example: <code>1</code></p>
            </div>
                </form>

                    <h2 id="6-pelayanan-kunjungan-GETapi-v1-kunjungan-balita--id-">Detail Kunjungan Balita</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Semua Role</b></aside>
<p>Melihat detail satu data kunjungan.</p>

<span id="example-requests-GETapi-v1-kunjungan-balita--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/kunjungan/balita/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/balita/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-kunjungan-balita--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;data&quot;: {}
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-kunjungan-balita--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-kunjungan-balita--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-kunjungan-balita--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-kunjungan-balita--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-kunjungan-balita--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-kunjungan-balita--id-" data-method="GET"
      data-path="api/v1/kunjungan/balita/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-kunjungan-balita--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-kunjungan-balita--id-"
                    onclick="tryItOut('GETapi-v1-kunjungan-balita--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-kunjungan-balita--id-"
                    onclick="cancelTryOut('GETapi-v1-kunjungan-balita--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-kunjungan-balita--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/kunjungan/balita/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-kunjungan-balita--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-kunjungan-balita--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-kunjungan-balita--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-v1-kunjungan-balita--id-"
               value="1"
               data-component="url">
    <br>
<p>ID Kunjungan. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="6-pelayanan-kunjungan-POSTapi-v1-kunjungan-balita-check-in">Langkah 1: Pendaftaran (Check-in)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Kader</b></aside>
<p>Membuat sesi kunjungan baru untuk balita pada hari ini.
Secara otomatis mengatur status pasien menjadi "antri_meja_2" (masuk Langkah 2).</p>
<aside class="warning">Akses Khusus Kader: Endpoint ini HANYA dapat dipanggil oleh Kader Posyandu.</aside>

<span id="example-requests-POSTapi-v1-kunjungan-balita-check-in">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://api-posyandu-ilp.test/api/v1/kunjungan/balita/check-in" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"id\": 1
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/balita/check-in"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "id": 1
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-kunjungan-balita-check-in">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Check-in berhasil.&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;status_pelayanan&quot;: &quot;antri_meja_2&quot;,
        &quot;tgl_kunjungan&quot;: &quot;2026-06-09&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Balita ini sudah melakukan check-in hari ini.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-kunjungan-balita-check-in" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-kunjungan-balita-check-in"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-kunjungan-balita-check-in"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-kunjungan-balita-check-in" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-kunjungan-balita-check-in">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-kunjungan-balita-check-in" data-method="POST"
      data-path="api/v1/kunjungan/balita/check-in"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-kunjungan-balita-check-in', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-kunjungan-balita-check-in"
                    onclick="tryItOut('POSTapi-v1-kunjungan-balita-check-in');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-kunjungan-balita-check-in"
                    onclick="cancelTryOut('POSTapi-v1-kunjungan-balita-check-in');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-kunjungan-balita-check-in"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/kunjungan/balita/check-in</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-kunjungan-balita-check-in"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-kunjungan-balita-check-in"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-kunjungan-balita-check-in"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="POSTapi-v1-kunjungan-balita-check-in"
               value="1"
               data-component="body">
    <br>
<p>ID Balita terdaftar. Example: <code>1</code></p>
        </div>
        </form>

                    <h2 id="6-pelayanan-kunjungan-DELETEapi-v1-kunjungan-balita--id-">Membatalkan Pendaftaran Kunjungan (Hapus Check-in)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="warning">Hak Akses: <b>Kader</b></aside>
<p>Membatalkan kunjungan jika ada kesalahan input. Hanya bisa dilakukan jika status masih antri_meja_2.</p>

<span id="example-requests-DELETEapi-v1-kunjungan-balita--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://api-posyandu-ilp.test/api/v1/kunjungan/balita/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/balita/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-kunjungan-balita--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Pendaftaran kunjungan berhasil dibatalkan.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Tidak dapat membatalkan kunjungan karena pelayanan sudah berjalan di Langkah 3, 4, atau 5.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-kunjungan-balita--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-kunjungan-balita--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-kunjungan-balita--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-kunjungan-balita--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-kunjungan-balita--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-kunjungan-balita--id-" data-method="DELETE"
      data-path="api/v1/kunjungan/balita/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-kunjungan-balita--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-kunjungan-balita--id-"
                    onclick="tryItOut('DELETEapi-v1-kunjungan-balita--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-kunjungan-balita--id-"
                    onclick="cancelTryOut('DELETEapi-v1-kunjungan-balita--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-kunjungan-balita--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/kunjungan/balita/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-kunjungan-balita--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-kunjungan-balita--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-kunjungan-balita--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="DELETEapi-v1-kunjungan-balita--id-"
               value="1"
               data-component="url">
    <br>
<p>ID Kunjungan. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-balita--id--ukur">Langkah 2: Pengukuran Antropometri</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">
Hak Akses Berdasarkan Kondisi:
<ul>
<li><b>Posyandu Aktif (Hari H):</b> Kader</li>
<li><b>Sweeping (Kunjungan Rumah):</b> Kader, Bidan, Nakes</li>
<li><b>Revisi Historis (Data Lama):</b> Bidan</li>
</ul>
</aside>
<p>Mengisi data antropometri (Berat Badan, Tinggi Badan, LiLA, LiKa).
Jika Kader memanggil, data hanya bisa diubah di hari H. Jika Bidan memanggil, bisa revisi data masa lalu.</p>

<span id="example-requests-PUTapi-v1-kunjungan-balita--id--ukur">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/kunjungan/balita/1/ukur" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"berat\": \"12.5\",
    \"tinggi\": \"85.0\",
    \"lila\": \"15.5\",
    \"lingkar_kepala\": \"45.0\",
    \"cara_ukur\": \"berdiri\",
    \"pitting_edema\": 1
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/balita/1/ukur"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "berat": "12.5",
    "tinggi": "85.0",
    "lila": "15.5",
    "lingkar_kepala": "45.0",
    "cara_ukur": "berdiri",
    "pitting_edema": 1
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-kunjungan-balita--id--ukur">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Pengukuran berhasil disimpan.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Input tidak valid.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-kunjungan-balita--id--ukur" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-kunjungan-balita--id--ukur"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-kunjungan-balita--id--ukur"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-kunjungan-balita--id--ukur" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-kunjungan-balita--id--ukur">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-kunjungan-balita--id--ukur" data-method="PUT"
      data-path="api/v1/kunjungan/balita/{id}/ukur"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-kunjungan-balita--id--ukur', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-kunjungan-balita--id--ukur"
                    onclick="tryItOut('PUTapi-v1-kunjungan-balita--id--ukur');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-kunjungan-balita--id--ukur"
                    onclick="cancelTryOut('PUTapi-v1-kunjungan-balita--id--ukur');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-kunjungan-balita--id--ukur"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/kunjungan/balita/{id}/ukur</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-kunjungan-balita--id--ukur"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-kunjungan-balita--id--ukur"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-kunjungan-balita--id--ukur"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-v1-kunjungan-balita--id--ukur"
               value="1"
               data-component="url">
    <br>
<p>ID Kunjungan. Example: <code>1</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>berat</code></b>&nbsp;&nbsp;
<small>numeric</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="berat"                data-endpoint="PUTapi-v1-kunjungan-balita--id--ukur"
               value="12.5"
               data-component="body">
    <br>
<p>BB dalam kg. Example: <code>12.5</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tinggi</code></b>&nbsp;&nbsp;
<small>numeric</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tinggi"                data-endpoint="PUTapi-v1-kunjungan-balita--id--ukur"
               value="85.0"
               data-component="body">
    <br>
<p>TB dalam cm. Example: <code>85.0</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>lila</code></b>&nbsp;&nbsp;
<small>numeric</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="lila"                data-endpoint="PUTapi-v1-kunjungan-balita--id--ukur"
               value="15.5"
               data-component="body">
    <br>
<p>nullable Lingkar Lengan Atas. Example: <code>15.5</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>lingkar_kepala</code></b>&nbsp;&nbsp;
<small>numeric</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="lingkar_kepala"                data-endpoint="PUTapi-v1-kunjungan-balita--id--ukur"
               value="45.0"
               data-component="body">
    <br>
<p>nullable Lingkar Kepala. Example: <code>45.0</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>cara_ukur</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="cara_ukur"                data-endpoint="PUTapi-v1-kunjungan-balita--id--ukur"
               value="berdiri"
               data-component="body">
    <br>
<p>Pilihan "berdiri" atau "terlentang". Example: <code>berdiri</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>pitting_edema</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="pitting_edema"                data-endpoint="PUTapi-v1-kunjungan-balita--id--ukur"
               value="1"
               data-component="body">
    <br>
<p>nullable Indikator edema. Example: <code>1</code></p>
        </div>
        </form>

                    <h2 id="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-balita--id--catat">Langkah 3: Pencatatan Buku KIA / KMS</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">
Hak Akses Berdasarkan Kondisi:
<ul>
<li><b>Posyandu Aktif (Hari H):</b> Kader</li>
<li><b>Sweeping (Kunjungan Rumah):</b> Kader, Bidan, Nakes</li>
<li><b>Revisi Historis (Data Lama):</b> Bidan</li>
</ul>
</aside>

<span id="example-requests-PUTapi-v1-kunjungan-balita--id--catat">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/kunjungan/balita/1/catat" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/balita/1/catat"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-kunjungan-balita--id--catat">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Pencatatan selesai.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Validasi antrean gagal.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-kunjungan-balita--id--catat" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-kunjungan-balita--id--catat"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-kunjungan-balita--id--catat"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-kunjungan-balita--id--catat" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-kunjungan-balita--id--catat">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-kunjungan-balita--id--catat" data-method="PUT"
      data-path="api/v1/kunjungan/balita/{id}/catat"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-kunjungan-balita--id--catat', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-kunjungan-balita--id--catat"
                    onclick="tryItOut('PUTapi-v1-kunjungan-balita--id--catat');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-kunjungan-balita--id--catat"
                    onclick="cancelTryOut('PUTapi-v1-kunjungan-balita--id--catat');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-kunjungan-balita--id--catat"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/kunjungan/balita/{id}/catat</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-kunjungan-balita--id--catat"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-kunjungan-balita--id--catat"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-kunjungan-balita--id--catat"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-v1-kunjungan-balita--id--catat"
               value="1"
               data-component="url">
    <br>
<p>ID kunjungan. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-balita--id--tindakan">Langkah 4: Pelayanan Kesehatan (Tindakan Medis)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">
Hak Akses Berdasarkan Kondisi:
<ul>
<li><b>Posyandu Aktif (Hari H):</b> Bidan, Nakes</li>
<li><b>Sweeping (Kunjungan Rumah):</b> Kader, Bidan, Nakes</li>
<li><b>Revisi Historis (Data Lama):</b> Bidan</li>
</ul>
</aside>
<p>Mencatat tindakan medis atau konseling oleh Nakes/Bidan.</p>
<aside class="warning">Kader dilarang keras mengakses endpoint ini saat Posyandu berlangsung. HANYA Nakes/Bidan.</aside>

<span id="example-requests-PUTapi-v1-kunjungan-balita--id--tindakan">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/kunjungan/balita/1/tindakan" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"vit_a\": true,
    \"imunisasi\": true,
    \"detail_imunisasi\": \"Campak\",
    \"checklist_perkembangan_lengkap\": false,
    \"obat_cacing\": false,
    \"rujuk\": false,
    \"catatan_kesehatan\": \"Sehat\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/balita/1/tindakan"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "vit_a": true,
    "imunisasi": true,
    "detail_imunisasi": "Campak",
    "checklist_perkembangan_lengkap": false,
    "obat_cacing": false,
    "rujuk": false,
    "catatan_kesehatan": "Sehat"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-kunjungan-balita--id--tindakan">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Tindakan medis tersimpan.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Validasi antrean gagal.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-kunjungan-balita--id--tindakan" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-kunjungan-balita--id--tindakan"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-kunjungan-balita--id--tindakan"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-kunjungan-balita--id--tindakan" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-kunjungan-balita--id--tindakan">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-kunjungan-balita--id--tindakan" data-method="PUT"
      data-path="api/v1/kunjungan/balita/{id}/tindakan"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-kunjungan-balita--id--tindakan', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-kunjungan-balita--id--tindakan"
                    onclick="tryItOut('PUTapi-v1-kunjungan-balita--id--tindakan');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-kunjungan-balita--id--tindakan"
                    onclick="cancelTryOut('PUTapi-v1-kunjungan-balita--id--tindakan');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-kunjungan-balita--id--tindakan"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/kunjungan/balita/{id}/tindakan</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan"
               value="1"
               data-component="url">
    <br>
<p>ID kunjungan. Example: <code>1</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>vit_a</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan" style="display: none">
            <input type="radio" name="vit_a"
                   value="true"
                   data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan" style="display: none">
            <input type="radio" name="vit_a"
                   value="false"
                   data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Status pemberian vitamin A. Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>imunisasi</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan" style="display: none">
            <input type="radio" name="imunisasi"
                   value="true"
                   data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan" style="display: none">
            <input type="radio" name="imunisasi"
                   value="false"
                   data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Status pemberian imunisasi. Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>detail_imunisasi</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="detail_imunisasi"                data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan"
               value="Campak"
               data-component="body">
    <br>
<p>nullable Detail imunisasi yang diberikan. Example: <code>Campak</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>checklist_perkembangan_lengkap</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan" style="display: none">
            <input type="radio" name="checklist_perkembangan_lengkap"
                   value="true"
                   data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan" style="display: none">
            <input type="radio" name="checklist_perkembangan_lengkap"
                   value="false"
                   data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Status kelengkapan ceklis perkembangan. Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>obat_cacing</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan" style="display: none">
            <input type="radio" name="obat_cacing"
                   value="true"
                   data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan" style="display: none">
            <input type="radio" name="obat_cacing"
                   value="false"
                   data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Status pemberian obat cacing. Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>rujuk</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan" style="display: none">
            <input type="radio" name="rujuk"
                   value="true"
                   data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan" style="display: none">
            <input type="radio" name="rujuk"
                   value="false"
                   data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Status rujukan balita. Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>catatan_kesehatan</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="catatan_kesehatan"                data-endpoint="PUTapi-v1-kunjungan-balita--id--tindakan"
               value="Sehat"
               data-component="body">
    <br>
<p>nullable Catatan klinis kesehatan balita. Example: <code>Sehat</code></p>
        </div>
        </form>

                    <h2 id="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-balita--id--edukasi">Langkah 5: Edukasi &amp; Penyuluhan</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">
Hak Akses Berdasarkan Kondisi:
<ul>
<li><b>Posyandu Aktif (Hari H):</b> Kader</li>
<li><b>Sweeping (Kunjungan Rumah):</b> Kader, Bidan, Nakes</li>
<li><b>Revisi Historis (Data Lama):</b> Bidan</li>
</ul>
</aside>

<span id="example-requests-PUTapi-v1-kunjungan-balita--id--edukasi">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/kunjungan/balita/1/edukasi" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"asi_eksklusif\": true,
    \"mt_pangan_lokal\": false,
    \"mpasi_mbs_prohe_sesuai\": true,
    \"mbg\": false,
    \"kelas_ibu_balita\": true,
    \"edukasi\": true
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/balita/1/edukasi"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "asi_eksklusif": true,
    "mt_pangan_lokal": false,
    "mpasi_mbs_prohe_sesuai": true,
    "mbg": false,
    "kelas_ibu_balita": true,
    "edukasi": true
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-kunjungan-balita--id--edukasi">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Edukasi disimpan.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Validasi antrean gagal.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-kunjungan-balita--id--edukasi" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-kunjungan-balita--id--edukasi"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-kunjungan-balita--id--edukasi"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-kunjungan-balita--id--edukasi" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-kunjungan-balita--id--edukasi">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-kunjungan-balita--id--edukasi" data-method="PUT"
      data-path="api/v1/kunjungan/balita/{id}/edukasi"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-kunjungan-balita--id--edukasi', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-kunjungan-balita--id--edukasi"
                    onclick="tryItOut('PUTapi-v1-kunjungan-balita--id--edukasi');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-kunjungan-balita--id--edukasi"
                    onclick="cancelTryOut('PUTapi-v1-kunjungan-balita--id--edukasi');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-kunjungan-balita--id--edukasi"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/kunjungan/balita/{id}/edukasi</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi"
               value="1"
               data-component="url">
    <br>
<p>ID kunjungan. Example: <code>1</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>asi_eksklusif</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi" style="display: none">
            <input type="radio" name="asi_eksklusif"
                   value="true"
                   data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi" style="display: none">
            <input type="radio" name="asi_eksklusif"
                   value="false"
                   data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Memberikan ASI eksklusif. Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>mt_pangan_lokal</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi" style="display: none">
            <input type="radio" name="mt_pangan_lokal"
                   value="true"
                   data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi" style="display: none">
            <input type="radio" name="mt_pangan_lokal"
                   value="false"
                   data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Memberikan makanan tambahan pangan lokal. Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>mpasi_mbs_prohe_sesuai</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi" style="display: none">
            <input type="radio" name="mpasi_mbs_prohe_sesuai"
                   value="true"
                   data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi" style="display: none">
            <input type="radio" name="mpasi_mbs_prohe_sesuai"
                   value="false"
                   data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>MPASI dan protein hewani sesuai. Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>mbg</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi" style="display: none">
            <input type="radio" name="mbg"
                   value="true"
                   data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi" style="display: none">
            <input type="radio" name="mbg"
                   value="false"
                   data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Makan bergizi gratis. Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>kelas_ibu_balita</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi" style="display: none">
            <input type="radio" name="kelas_ibu_balita"
                   value="true"
                   data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi" style="display: none">
            <input type="radio" name="kelas_ibu_balita"
                   value="false"
                   data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Mengikuti kelas ibu balita. Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>edukasi</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi" style="display: none">
            <input type="radio" name="edukasi"
                   value="true"
                   data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi" style="display: none">
            <input type="radio" name="edukasi"
                   value="false"
                   data-endpoint="PUTapi-v1-kunjungan-balita--id--edukasi"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Edukasi yang diberikan Kader. Example: <code>true</code></p>
        </div>
        </form>

                    <h2 id="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-balita--id--mulai-sweeping">Memulai Kunjungan Rumah / Sweeping</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Bidan, Nakes, Kader</b></aside>
<p>Saat kader/bidan/nakes menekan tombol "Kunjungan Rumah" pada antrean belum hadir (mangkir).
Mengubah mode pelayanan menjadi kunjungan rumah.</p>

<span id="example-requests-PUTapi-v1-kunjungan-balita--id--mulai-sweeping">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/kunjungan/balita/1/mulai-sweeping" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/balita/1/mulai-sweeping"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-kunjungan-balita--id--mulai-sweeping">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Kunjungan rumah / sweeping dimulai.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data ini bukan mangkir. Tidak bisa dilakukan sweeping.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-kunjungan-balita--id--mulai-sweeping" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-kunjungan-balita--id--mulai-sweeping"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-kunjungan-balita--id--mulai-sweeping"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-kunjungan-balita--id--mulai-sweeping" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-kunjungan-balita--id--mulai-sweeping">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-kunjungan-balita--id--mulai-sweeping" data-method="PUT"
      data-path="api/v1/kunjungan/balita/{id}/mulai-sweeping"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-kunjungan-balita--id--mulai-sweeping', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-kunjungan-balita--id--mulai-sweeping"
                    onclick="tryItOut('PUTapi-v1-kunjungan-balita--id--mulai-sweeping');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-kunjungan-balita--id--mulai-sweeping"
                    onclick="cancelTryOut('PUTapi-v1-kunjungan-balita--id--mulai-sweeping');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-kunjungan-balita--id--mulai-sweeping"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/kunjungan/balita/{id}/mulai-sweeping</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-kunjungan-balita--id--mulai-sweeping"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-kunjungan-balita--id--mulai-sweeping"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-kunjungan-balita--id--mulai-sweeping"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-v1-kunjungan-balita--id--mulai-sweeping"
               value="1"
               data-component="url">
    <br>
<p>ID Kunjungan. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="6-pelayanan-kunjungan-GETapi-v1-kunjungan-bumil--id-">Detail Kunjungan Ibu Hamil (ANC)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Semua Role</b></aside>
<p>Melihat detail satu pemeriksaan ANC.</p>

<span id="example-requests-GETapi-v1-kunjungan-bumil--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/kunjungan/bumil/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/bumil/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-kunjungan-bumil--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;data&quot;: {}
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-kunjungan-bumil--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-kunjungan-bumil--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-kunjungan-bumil--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-kunjungan-bumil--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-kunjungan-bumil--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-kunjungan-bumil--id-" data-method="GET"
      data-path="api/v1/kunjungan/bumil/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-kunjungan-bumil--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-kunjungan-bumil--id-"
                    onclick="tryItOut('GETapi-v1-kunjungan-bumil--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-kunjungan-bumil--id-"
                    onclick="cancelTryOut('GETapi-v1-kunjungan-bumil--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-kunjungan-bumil--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/kunjungan/bumil/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-kunjungan-bumil--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-kunjungan-bumil--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-kunjungan-bumil--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-v1-kunjungan-bumil--id-"
               value="1"
               data-component="url">
    <br>
<p>ID Kunjungan. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="6-pelayanan-kunjungan-POSTapi-v1-kunjungan-bumil-check-in">Langkah 1: Pendaftaran (Check-in)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Kader</b></aside>
<p>Membuat sesi kunjungan ANC baru untuk ibu hamil pada hari ini.</p>
<aside class="warning">Akses Khusus Kader: Endpoint ini HANYA dapat dipanggil oleh Kader Posyandu.</aside>

<span id="example-requests-POSTapi-v1-kunjungan-bumil-check-in">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://api-posyandu-ilp.test/api/v1/kunjungan/bumil/check-in" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"id\": 1
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/bumil/check-in"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "id": 1
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-kunjungan-bumil-check-in">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Check-in Ibu Hamil berhasil.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Ibu Hamil ini sudah melakukan check-in hari ini.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-kunjungan-bumil-check-in" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-kunjungan-bumil-check-in"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-kunjungan-bumil-check-in"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-kunjungan-bumil-check-in" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-kunjungan-bumil-check-in">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-kunjungan-bumil-check-in" data-method="POST"
      data-path="api/v1/kunjungan/bumil/check-in"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-kunjungan-bumil-check-in', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-kunjungan-bumil-check-in"
                    onclick="tryItOut('POSTapi-v1-kunjungan-bumil-check-in');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-kunjungan-bumil-check-in"
                    onclick="cancelTryOut('POSTapi-v1-kunjungan-bumil-check-in');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-kunjungan-bumil-check-in"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/kunjungan/bumil/check-in</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-kunjungan-bumil-check-in"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-kunjungan-bumil-check-in"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-kunjungan-bumil-check-in"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="POSTapi-v1-kunjungan-bumil-check-in"
               value="1"
               data-component="body">
    <br>
<p>ID Ibu Hamil. Example: <code>1</code></p>
        </div>
        </form>

                    <h2 id="6-pelayanan-kunjungan-DELETEapi-v1-kunjungan-bumil--id-">Membatalkan Pendaftaran Kunjungan (Hapus Check-in)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="warning">Hak Akses: <b>Kader</b></aside>
<p>Membatalkan kunjungan jika ada kesalahan input. Hanya bisa dilakukan jika status masih antri_meja_2.</p>

<span id="example-requests-DELETEapi-v1-kunjungan-bumil--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://api-posyandu-ilp.test/api/v1/kunjungan/bumil/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/bumil/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-kunjungan-bumil--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Pendaftaran kunjungan berhasil dibatalkan.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Tidak dapat membatalkan kunjungan karena pelayanan sudah berjalan di Langkah 3, 4, atau 5.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-kunjungan-bumil--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-kunjungan-bumil--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-kunjungan-bumil--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-kunjungan-bumil--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-kunjungan-bumil--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-kunjungan-bumil--id-" data-method="DELETE"
      data-path="api/v1/kunjungan/bumil/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-kunjungan-bumil--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-kunjungan-bumil--id-"
                    onclick="tryItOut('DELETEapi-v1-kunjungan-bumil--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-kunjungan-bumil--id-"
                    onclick="cancelTryOut('DELETEapi-v1-kunjungan-bumil--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-kunjungan-bumil--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/kunjungan/bumil/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-kunjungan-bumil--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-kunjungan-bumil--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-kunjungan-bumil--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="DELETEapi-v1-kunjungan-bumil--id-"
               value="1"
               data-component="url">
    <br>
<p>ID Kunjungan. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-bumil--id--ukur">Langkah 2: Pengukuran Antropometri</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">
Hak Akses Berdasarkan Kondisi:
<ul>
<li><b>Posyandu Aktif (Hari H):</b> Kader</li>
<li><b>Sweeping (Kunjungan Rumah):</b> Kader, Bidan, Nakes</li>
<li><b>Revisi Historis (Data Lama):</b> Bidan</li>
</ul>
</aside>
<p>Mengisi data (Berat Badan, Tinggi Badan, LiLA).</p>

<span id="example-requests-PUTapi-v1-kunjungan-bumil--id--ukur">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/kunjungan/bumil/architecto/ukur" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"berat\": \"architecto\",
    \"tinggi\": \"architecto\",
    \"lila\": \"architecto\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/bumil/architecto/ukur"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "berat": "architecto",
    "tinggi": "architecto",
    "lila": "architecto"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-kunjungan-bumil--id--ukur">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Pengukuran disimpan.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Input tidak valid.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-kunjungan-bumil--id--ukur" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-kunjungan-bumil--id--ukur"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-kunjungan-bumil--id--ukur"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-kunjungan-bumil--id--ukur" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-kunjungan-bumil--id--ukur">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-kunjungan-bumil--id--ukur" data-method="PUT"
      data-path="api/v1/kunjungan/bumil/{id}/ukur"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-kunjungan-bumil--id--ukur', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-kunjungan-bumil--id--ukur"
                    onclick="tryItOut('PUTapi-v1-kunjungan-bumil--id--ukur');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-kunjungan-bumil--id--ukur"
                    onclick="cancelTryOut('PUTapi-v1-kunjungan-bumil--id--ukur');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-kunjungan-bumil--id--ukur"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/kunjungan/bumil/{id}/ukur</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-kunjungan-bumil--id--ukur"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-kunjungan-bumil--id--ukur"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-kunjungan-bumil--id--ukur"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-v1-kunjungan-bumil--id--ukur"
               value="architecto"
               data-component="url">
    <br>
<p>UUID dari kunjungan ANC. Example: <code>architecto</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>berat</code></b>&nbsp;&nbsp;
<small>numeric</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="berat"                data-endpoint="PUTapi-v1-kunjungan-bumil--id--ukur"
               value="architecto"
               data-component="body">
    <br>
<p>BB dalam kg. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tinggi</code></b>&nbsp;&nbsp;
<small>numeric</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tinggi"                data-endpoint="PUTapi-v1-kunjungan-bumil--id--ukur"
               value="architecto"
               data-component="body">
    <br>
<p>TB dalam cm. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>lila</code></b>&nbsp;&nbsp;
<small>numeric</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="lila"                data-endpoint="PUTapi-v1-kunjungan-bumil--id--ukur"
               value="architecto"
               data-component="body">
    <br>
<p>Lingkar Lengan Atas. Example: <code>architecto</code></p>
        </div>
        </form>

                    <h2 id="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-bumil--id--catat">Langkah 3: Pencatatan Buku KIA / KMS</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">
Hak Akses Berdasarkan Kondisi:
<ul>
<li><b>Posyandu Aktif (Hari H):</b> Kader</li>
<li><b>Sweeping (Kunjungan Rumah):</b> Kader, Bidan, Nakes</li>
<li><b>Revisi Historis (Data Lama):</b> Bidan</li>
</ul>
</aside>

<span id="example-requests-PUTapi-v1-kunjungan-bumil--id--catat">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/kunjungan/bumil/architecto/catat" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/bumil/architecto/catat"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-kunjungan-bumil--id--catat">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Pencatatan selesai.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-kunjungan-bumil--id--catat" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-kunjungan-bumil--id--catat"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-kunjungan-bumil--id--catat"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-kunjungan-bumil--id--catat" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-kunjungan-bumil--id--catat">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-kunjungan-bumil--id--catat" data-method="PUT"
      data-path="api/v1/kunjungan/bumil/{id}/catat"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-kunjungan-bumil--id--catat', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-kunjungan-bumil--id--catat"
                    onclick="tryItOut('PUTapi-v1-kunjungan-bumil--id--catat');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-kunjungan-bumil--id--catat"
                    onclick="cancelTryOut('PUTapi-v1-kunjungan-bumil--id--catat');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-kunjungan-bumil--id--catat"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/kunjungan/bumil/{id}/catat</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-kunjungan-bumil--id--catat"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-kunjungan-bumil--id--catat"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-kunjungan-bumil--id--catat"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-v1-kunjungan-bumil--id--catat"
               value="architecto"
               data-component="url">
    <br>
<p>UUID dari kunjungan ANC. Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-bumil--id--tindakan">Langkah 4: Pelayanan Kesehatan (Tindakan Medis)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">
Hak Akses Berdasarkan Kondisi:
<ul>
<li><b>Posyandu Aktif (Hari H):</b> Bidan, Nakes</li>
<li><b>Sweeping (Kunjungan Rumah):</b> Kader, Bidan, Nakes</li>
<li><b>Revisi Historis (Data Lama):</b> Bidan</li>
</ul>
</aside>
<aside class="warning">Kader dilarang keras mengakses endpoint ini saat Posyandu berlangsung. HANYA Nakes/Bidan.</aside>

<span id="example-requests-PUTapi-v1-kunjungan-bumil--id--tindakan">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/kunjungan/bumil/architecto/tindakan" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"tekanan_darah\": \"120\\/80\",
    \"ttd_diterima\": 30,
    \"rujuk\": false
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/bumil/architecto/tindakan"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "tekanan_darah": "120\/80",
    "ttd_diterima": 30,
    "rujuk": false
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-kunjungan-bumil--id--tindakan">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Tindakan medis tersimpan.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Validasi antrean gagal.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-kunjungan-bumil--id--tindakan" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-kunjungan-bumil--id--tindakan"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-kunjungan-bumil--id--tindakan"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-kunjungan-bumil--id--tindakan" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-kunjungan-bumil--id--tindakan">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-kunjungan-bumil--id--tindakan" data-method="PUT"
      data-path="api/v1/kunjungan/bumil/{id}/tindakan"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-kunjungan-bumil--id--tindakan', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-kunjungan-bumil--id--tindakan"
                    onclick="tryItOut('PUTapi-v1-kunjungan-bumil--id--tindakan');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-kunjungan-bumil--id--tindakan"
                    onclick="cancelTryOut('PUTapi-v1-kunjungan-bumil--id--tindakan');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-kunjungan-bumil--id--tindakan"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/kunjungan/bumil/{id}/tindakan</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-kunjungan-bumil--id--tindakan"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-kunjungan-bumil--id--tindakan"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-kunjungan-bumil--id--tindakan"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-v1-kunjungan-bumil--id--tindakan"
               value="architecto"
               data-component="url">
    <br>
<p>UUID kunjungan. Example: <code>architecto</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tekanan_darah</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tekanan_darah"                data-endpoint="PUTapi-v1-kunjungan-bumil--id--tindakan"
               value="120/80"
               data-component="body">
    <br>
<p>Tekanan darah. Example: <code>120/80</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>ttd_diterima</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="ttd_diterima"                data-endpoint="PUTapi-v1-kunjungan-bumil--id--tindakan"
               value="30"
               data-component="body">
    <br>
<p>Jumlah TTD. Example: <code>30</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>rujuk</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-kunjungan-bumil--id--tindakan" style="display: none">
            <input type="radio" name="rujuk"
                   value="true"
                   data-endpoint="PUTapi-v1-kunjungan-bumil--id--tindakan"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-kunjungan-bumil--id--tindakan" style="display: none">
            <input type="radio" name="rujuk"
                   value="false"
                   data-endpoint="PUTapi-v1-kunjungan-bumil--id--tindakan"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Rujuk ke fasilitas kesehatan? Example: <code>false</code></p>
        </div>
        </form>

                    <h2 id="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-bumil--id--edukasi">Langkah 5: Edukasi &amp; Penyuluhan</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">
Hak Akses Berdasarkan Kondisi:
<ul>
<li><b>Posyandu Aktif (Hari H):</b> Kader</li>
<li><b>Sweeping (Kunjungan Rumah):</b> Kader, Bidan, Nakes</li>
<li><b>Revisi Historis (Data Lama):</b> Bidan</li>
</ul>
</aside>

<span id="example-requests-PUTapi-v1-kunjungan-bumil--id--edukasi">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/kunjungan/bumil/architecto/edukasi" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"edukasi\": true,
    \"mt_bumil_kek\": false,
    \"mengikuti_kelas_ibu_hamil\": true,
    \"mbg\": false
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/bumil/architecto/edukasi"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "edukasi": true,
    "mt_bumil_kek": false,
    "mengikuti_kelas_ibu_hamil": true,
    "mbg": false
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-kunjungan-bumil--id--edukasi">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Edukasi disimpan.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Validasi antrean gagal.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-kunjungan-bumil--id--edukasi" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-kunjungan-bumil--id--edukasi"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-kunjungan-bumil--id--edukasi"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-kunjungan-bumil--id--edukasi" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-kunjungan-bumil--id--edukasi">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-kunjungan-bumil--id--edukasi" data-method="PUT"
      data-path="api/v1/kunjungan/bumil/{id}/edukasi"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-kunjungan-bumil--id--edukasi', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-kunjungan-bumil--id--edukasi"
                    onclick="tryItOut('PUTapi-v1-kunjungan-bumil--id--edukasi');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-kunjungan-bumil--id--edukasi"
                    onclick="cancelTryOut('PUTapi-v1-kunjungan-bumil--id--edukasi');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-kunjungan-bumil--id--edukasi"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/kunjungan/bumil/{id}/edukasi</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-kunjungan-bumil--id--edukasi"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-kunjungan-bumil--id--edukasi"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-kunjungan-bumil--id--edukasi"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-v1-kunjungan-bumil--id--edukasi"
               value="architecto"
               data-component="url">
    <br>
<p>UUID kunjungan. Example: <code>architecto</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>edukasi</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-kunjungan-bumil--id--edukasi" style="display: none">
            <input type="radio" name="edukasi"
                   value="true"
                   data-endpoint="PUTapi-v1-kunjungan-bumil--id--edukasi"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-kunjungan-bumil--id--edukasi" style="display: none">
            <input type="radio" name="edukasi"
                   value="false"
                   data-endpoint="PUTapi-v1-kunjungan-bumil--id--edukasi"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Diberikan edukasi? (1=Ya, 0=Tidak). Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>mt_bumil_kek</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-kunjungan-bumil--id--edukasi" style="display: none">
            <input type="radio" name="mt_bumil_kek"
                   value="true"
                   data-endpoint="PUTapi-v1-kunjungan-bumil--id--edukasi"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-kunjungan-bumil--id--edukasi" style="display: none">
            <input type="radio" name="mt_bumil_kek"
                   value="false"
                   data-endpoint="PUTapi-v1-kunjungan-bumil--id--edukasi"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Mendapat makanan tambahan (MT) karena KEK? (1=Ya, 0=Tidak). Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>mengikuti_kelas_ibu_hamil</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-kunjungan-bumil--id--edukasi" style="display: none">
            <input type="radio" name="mengikuti_kelas_ibu_hamil"
                   value="true"
                   data-endpoint="PUTapi-v1-kunjungan-bumil--id--edukasi"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-kunjungan-bumil--id--edukasi" style="display: none">
            <input type="radio" name="mengikuti_kelas_ibu_hamil"
                   value="false"
                   data-endpoint="PUTapi-v1-kunjungan-bumil--id--edukasi"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Mengikuti kelas ibu hamil? (1=Ya, 0=Tidak). Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>mbg</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-kunjungan-bumil--id--edukasi" style="display: none">
            <input type="radio" name="mbg"
                   value="true"
                   data-endpoint="PUTapi-v1-kunjungan-bumil--id--edukasi"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-kunjungan-bumil--id--edukasi" style="display: none">
            <input type="radio" name="mbg"
                   value="false"
                   data-endpoint="PUTapi-v1-kunjungan-bumil--id--edukasi"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Mendapat PMT pemulihan/makanan bergizi gratis? (1=Ya, 0=Tidak). Example: <code>false</code></p>
        </div>
        </form>

                    <h2 id="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-bumil--id--mulai-sweeping">Memulai Kunjungan Rumah / Sweeping</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Bidan, Nakes, Kader</b></aside>
<p>Saat kader/bidan/nakes menekan tombol "Kunjungan Rumah" pada antrean belum hadir (mangkir).
Mengubah mode pelayanan menjadi kunjungan rumah.</p>

<span id="example-requests-PUTapi-v1-kunjungan-bumil--id--mulai-sweeping">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/kunjungan/bumil/1/mulai-sweeping" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/bumil/1/mulai-sweeping"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-kunjungan-bumil--id--mulai-sweeping">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Kunjungan rumah / sweeping dimulai.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data ini bukan mangkir. Tidak bisa dilakukan sweeping.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-kunjungan-bumil--id--mulai-sweeping" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-kunjungan-bumil--id--mulai-sweeping"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-kunjungan-bumil--id--mulai-sweeping"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-kunjungan-bumil--id--mulai-sweeping" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-kunjungan-bumil--id--mulai-sweeping">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-kunjungan-bumil--id--mulai-sweeping" data-method="PUT"
      data-path="api/v1/kunjungan/bumil/{id}/mulai-sweeping"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-kunjungan-bumil--id--mulai-sweeping', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-kunjungan-bumil--id--mulai-sweeping"
                    onclick="tryItOut('PUTapi-v1-kunjungan-bumil--id--mulai-sweeping');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-kunjungan-bumil--id--mulai-sweeping"
                    onclick="cancelTryOut('PUTapi-v1-kunjungan-bumil--id--mulai-sweeping');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-kunjungan-bumil--id--mulai-sweeping"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/kunjungan/bumil/{id}/mulai-sweeping</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-kunjungan-bumil--id--mulai-sweeping"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-kunjungan-bumil--id--mulai-sweeping"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-kunjungan-bumil--id--mulai-sweeping"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-v1-kunjungan-bumil--id--mulai-sweeping"
               value="1"
               data-component="url">
    <br>
<p>ID Kunjungan. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="6-pelayanan-kunjungan-GETapi-v1-kunjungan-nifas--id-">Detail Kunjungan Nifas</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Semua Role</b></aside>
<p>Menampilkan riwayat detail pemeriksaan nifas pada satu kunjungan spesifik.</p>

<span id="example-requests-GETapi-v1-kunjungan-nifas--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/kunjungan/nifas/architecto" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/nifas/architecto"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-kunjungan-nifas--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;data&quot;: {}
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-kunjungan-nifas--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-kunjungan-nifas--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-kunjungan-nifas--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-kunjungan-nifas--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-kunjungan-nifas--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-kunjungan-nifas--id-" data-method="GET"
      data-path="api/v1/kunjungan/nifas/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-kunjungan-nifas--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-kunjungan-nifas--id-"
                    onclick="tryItOut('GETapi-v1-kunjungan-nifas--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-kunjungan-nifas--id-"
                    onclick="cancelTryOut('GETapi-v1-kunjungan-nifas--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-kunjungan-nifas--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/kunjungan/nifas/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-kunjungan-nifas--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-kunjungan-nifas--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-kunjungan-nifas--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="GETapi-v1-kunjungan-nifas--id-"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the nifa. Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="6-pelayanan-kunjungan-POSTapi-v1-kunjungan-nifas-check-in">Langkah 1: Pendaftaran (Check-in)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Kader</b></aside>
<p>Kader mendaftarkan ibu nifas ke dalam antrean Posyandu (membuat record baru).
Secara otomatis mengatur status pasien menjadi "antri_meja_2" (masuk Langkah 2).</p>
<aside class="warning">Akses Khusus Kader: Endpoint ini HANYA dapat dipanggil oleh Kader Posyandu.</aside>

<span id="example-requests-POSTapi-v1-kunjungan-nifas-check-in">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://api-posyandu-ilp.test/api/v1/kunjungan/nifas/check-in" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"id\": \"1\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/nifas/check-in"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "id": "1"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-kunjungan-nifas-check-in">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Check-in Ibu Nifas berhasil.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Ibu ini belum memiliki catatan persalinan.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Masa Nifas ibu ini (42 hari pasca-salin) telah terlewati.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-kunjungan-nifas-check-in" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-kunjungan-nifas-check-in"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-kunjungan-nifas-check-in"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-kunjungan-nifas-check-in" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-kunjungan-nifas-check-in">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-kunjungan-nifas-check-in" data-method="POST"
      data-path="api/v1/kunjungan/nifas/check-in"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-kunjungan-nifas-check-in', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-kunjungan-nifas-check-in"
                    onclick="tryItOut('POSTapi-v1-kunjungan-nifas-check-in');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-kunjungan-nifas-check-in"
                    onclick="cancelTryOut('POSTapi-v1-kunjungan-nifas-check-in');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-kunjungan-nifas-check-in"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/kunjungan/nifas/check-in</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-kunjungan-nifas-check-in"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-kunjungan-nifas-check-in"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-kunjungan-nifas-check-in"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="POSTapi-v1-kunjungan-nifas-check-in"
               value="1"
               data-component="body">
    <br>
<p>ID Ibu Hamil (yang sudah melahirkan). Example: <code>1</code></p>
        </div>
        </form>

                    <h2 id="6-pelayanan-kunjungan-DELETEapi-v1-kunjungan-nifas--id-">Membatalkan Pendaftaran Kunjungan (Hapus Check-in)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="warning">Hak Akses: <b>Kader</b></aside>
<p>Membatalkan kunjungan jika ada kesalahan input. Hanya bisa dilakukan jika status masih antri_meja_2.</p>

<span id="example-requests-DELETEapi-v1-kunjungan-nifas--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://api-posyandu-ilp.test/api/v1/kunjungan/nifas/1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/nifas/1"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-kunjungan-nifas--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Pendaftaran kunjungan berhasil dibatalkan.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Tidak dapat membatalkan kunjungan karena pelayanan sudah berjalan di Langkah 3, 4, atau 5.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-kunjungan-nifas--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-kunjungan-nifas--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-kunjungan-nifas--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-kunjungan-nifas--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-kunjungan-nifas--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-kunjungan-nifas--id-" data-method="DELETE"
      data-path="api/v1/kunjungan/nifas/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-kunjungan-nifas--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-kunjungan-nifas--id-"
                    onclick="tryItOut('DELETEapi-v1-kunjungan-nifas--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-kunjungan-nifas--id-"
                    onclick="cancelTryOut('DELETEapi-v1-kunjungan-nifas--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-kunjungan-nifas--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/kunjungan/nifas/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-kunjungan-nifas--id-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-kunjungan-nifas--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-kunjungan-nifas--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="DELETEapi-v1-kunjungan-nifas--id-"
               value="1"
               data-component="url">
    <br>
<p>ID Kunjungan. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-nifas--id--ukur">Langkah 2: Pengukuran Antropometri</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">
Hak Akses Berdasarkan Kondisi:
<ul>
<li><b>Posyandu Aktif (Hari H):</b> Kader</li>
<li><b>Sweeping (Kunjungan Rumah):</b> Kader, Bidan, Nakes</li>
<li><b>Revisi Historis (Data Lama):</b> Bidan</li>
</ul>
</aside>
<p>Kader mencatat tanda vital (Berat Badan, Tinggi Badan, Lingkar Lengan Atas, Suhu).</p>

<span id="example-requests-PUTapi-v1-kunjungan-nifas--id--ukur">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/kunjungan/nifas/architecto/ukur" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"berat_badan\": \"60.5\",
    \"lila\": \"26.5\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/nifas/architecto/ukur"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "berat_badan": "60.5",
    "lila": "26.5"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-kunjungan-nifas--id--ukur">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Pengukuran disimpan.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-kunjungan-nifas--id--ukur" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-kunjungan-nifas--id--ukur"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-kunjungan-nifas--id--ukur"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-kunjungan-nifas--id--ukur" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-kunjungan-nifas--id--ukur">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-kunjungan-nifas--id--ukur" data-method="PUT"
      data-path="api/v1/kunjungan/nifas/{id}/ukur"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-kunjungan-nifas--id--ukur', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-kunjungan-nifas--id--ukur"
                    onclick="tryItOut('PUTapi-v1-kunjungan-nifas--id--ukur');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-kunjungan-nifas--id--ukur"
                    onclick="cancelTryOut('PUTapi-v1-kunjungan-nifas--id--ukur');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-kunjungan-nifas--id--ukur"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/kunjungan/nifas/{id}/ukur</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-kunjungan-nifas--id--ukur"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-kunjungan-nifas--id--ukur"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-kunjungan-nifas--id--ukur"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-v1-kunjungan-nifas--id--ukur"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the nifa. Example: <code>architecto</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>berat_badan</code></b>&nbsp;&nbsp;
<small>numeric</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="berat_badan"                data-endpoint="PUTapi-v1-kunjungan-nifas--id--ukur"
               value="60.5"
               data-component="body">
    <br>
<p>Berat Badan (KG). Example: <code>60.5</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>lila</code></b>&nbsp;&nbsp;
<small>numeric</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="lila"                data-endpoint="PUTapi-v1-kunjungan-nifas--id--ukur"
               value="26.5"
               data-component="body">
    <br>
<p>Lingkar Lengan Atas (CM). Example: <code>26.5</code></p>
        </div>
        </form>

                    <h2 id="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-nifas--id--catat">Langkah 3: Pencatatan Buku KIA / KMS</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">
Hak Akses Berdasarkan Kondisi:
<ul>
<li><b>Posyandu Aktif (Hari H):</b> Kader</li>
<li><b>Sweeping (Kunjungan Rumah):</b> Kader, Bidan, Nakes</li>
<li><b>Revisi Historis (Data Lama):</b> Bidan</li>
</ul>
</aside>
<p>Kader mencatat kepemilikan buku KIA atau pengisian KMS/Grafik.</p>

<span id="example-requests-PUTapi-v1-kunjungan-nifas--id--catat">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/kunjungan/nifas/architecto/catat" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/nifas/architecto/catat"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-kunjungan-nifas--id--catat">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Pencatatan disimpan.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Akses ditolak. Pasien belum melewati Langkah 2 atau tidak sedang dalam antrean Langkah 3.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-kunjungan-nifas--id--catat" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-kunjungan-nifas--id--catat"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-kunjungan-nifas--id--catat"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-kunjungan-nifas--id--catat" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-kunjungan-nifas--id--catat">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-kunjungan-nifas--id--catat" data-method="PUT"
      data-path="api/v1/kunjungan/nifas/{id}/catat"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-kunjungan-nifas--id--catat', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-kunjungan-nifas--id--catat"
                    onclick="tryItOut('PUTapi-v1-kunjungan-nifas--id--catat');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-kunjungan-nifas--id--catat"
                    onclick="cancelTryOut('PUTapi-v1-kunjungan-nifas--id--catat');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-kunjungan-nifas--id--catat"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/kunjungan/nifas/{id}/catat</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-kunjungan-nifas--id--catat"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-kunjungan-nifas--id--catat"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-kunjungan-nifas--id--catat"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-v1-kunjungan-nifas--id--catat"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the nifa. Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-nifas--id--tindakan">Langkah 4: Pelayanan Kesehatan (Tindakan Medis)</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">
Hak Akses Berdasarkan Kondisi:
<ul>
<li><b>Posyandu Aktif (Hari H):</b> Bidan, Nakes</li>
<li><b>Sweeping (Kunjungan Rumah):</b> Kader, Bidan, Nakes</li>
<li><b>Revisi Historis (Data Lama):</b> Bidan</li>
</ul>
</aside>
<p>Bidan/Nakes memberikan pelayanan kesehatan nifas (Vit A, Kapsul Darah, Pemeriksaan KF).</p>
<aside class="warning">Kader dilarang keras mengakses endpoint ini saat Posyandu berlangsung. HANYA Nakes/Bidan.</aside>

<span id="example-requests-PUTapi-v1-kunjungan-nifas--id--tindakan">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/kunjungan/nifas/architecto/tindakan" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"tekanan_darah\": \"120\\/80\",
    \"pemberian_vit_a\": true,
    \"menyusui\": true,
    \"kb_pasca_persalinan\": \"IUD\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/nifas/architecto/tindakan"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "tekanan_darah": "120\/80",
    "pemberian_vit_a": true,
    "menyusui": true,
    "kb_pasca_persalinan": "IUD"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-kunjungan-nifas--id--tindakan">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Tindakan medis disimpan.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Akses ditolak. Pasien belum melewati Langkah 3.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-kunjungan-nifas--id--tindakan" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-kunjungan-nifas--id--tindakan"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-kunjungan-nifas--id--tindakan"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-kunjungan-nifas--id--tindakan" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-kunjungan-nifas--id--tindakan">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-kunjungan-nifas--id--tindakan" data-method="PUT"
      data-path="api/v1/kunjungan/nifas/{id}/tindakan"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-kunjungan-nifas--id--tindakan', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-kunjungan-nifas--id--tindakan"
                    onclick="tryItOut('PUTapi-v1-kunjungan-nifas--id--tindakan');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-kunjungan-nifas--id--tindakan"
                    onclick="cancelTryOut('PUTapi-v1-kunjungan-nifas--id--tindakan');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-kunjungan-nifas--id--tindakan"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/kunjungan/nifas/{id}/tindakan</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-kunjungan-nifas--id--tindakan"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-kunjungan-nifas--id--tindakan"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-kunjungan-nifas--id--tindakan"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-v1-kunjungan-nifas--id--tindakan"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the nifa. Example: <code>architecto</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tekanan_darah</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tekanan_darah"                data-endpoint="PUTapi-v1-kunjungan-nifas--id--tindakan"
               value="120/80"
               data-component="body">
    <br>
<p>Tekanan darah (Sistolik/Diastolik). Example: <code>120/80</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>pemberian_vit_a</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
 &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-kunjungan-nifas--id--tindakan" style="display: none">
            <input type="radio" name="pemberian_vit_a"
                   value="true"
                   data-endpoint="PUTapi-v1-kunjungan-nifas--id--tindakan"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-kunjungan-nifas--id--tindakan" style="display: none">
            <input type="radio" name="pemberian_vit_a"
                   value="false"
                   data-endpoint="PUTapi-v1-kunjungan-nifas--id--tindakan"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Diberikan Kapsul Vitamin A? (1=Ya, 0=Tidak). Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>menyusui</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
 &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-kunjungan-nifas--id--tindakan" style="display: none">
            <input type="radio" name="menyusui"
                   value="true"
                   data-endpoint="PUTapi-v1-kunjungan-nifas--id--tindakan"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-kunjungan-nifas--id--tindakan" style="display: none">
            <input type="radio" name="menyusui"
                   value="false"
                   data-endpoint="PUTapi-v1-kunjungan-nifas--id--tindakan"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Ibu menyusui secara aktif? (1=Ya, 0=Tidak). Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>kb_pasca_persalinan</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="kb_pasca_persalinan"                data-endpoint="PUTapi-v1-kunjungan-nifas--id--tindakan"
               value="IUD"
               data-component="body">
    <br>
<p>Metode KB yang digunakan pasca persalinan. Example: <code>IUD</code></p>
        </div>
        </form>

                    <h2 id="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-nifas--id--edukasi">Langkah 5: Edukasi &amp; Penyuluhan</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">
Hak Akses Berdasarkan Kondisi:
<ul>
<li><b>Posyandu Aktif (Hari H):</b> Kader</li>
<li><b>Sweeping (Kunjungan Rumah):</b> Kader, Bidan, Nakes</li>
<li><b>Revisi Historis (Data Lama):</b> Bidan</li>
</ul>
</aside>
<p>Kader/Nakes memberikan konseling, menyimpulkan status kunjungan (Selesai).</p>

<span id="example-requests-PUTapi-v1-kunjungan-nifas--id--edukasi">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/kunjungan/nifas/architecto/edukasi" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"edukasi\": \"Pentingnya ASI Eksklusif dan KB Pasca Salin\",
    \"menyusui\": false,
    \"kb_pasca_persalinan\": \"n\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/nifas/architecto/edukasi"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "edukasi": "Pentingnya ASI Eksklusif dan KB Pasca Salin",
    "menyusui": false,
    "kb_pasca_persalinan": "n"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-kunjungan-nifas--id--edukasi">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Edukasi disimpan dan kunjungan selesai.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Akses ditolak. Pasien belum melewati Langkah 4.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-kunjungan-nifas--id--edukasi" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-kunjungan-nifas--id--edukasi"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-kunjungan-nifas--id--edukasi"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-kunjungan-nifas--id--edukasi" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-kunjungan-nifas--id--edukasi">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-kunjungan-nifas--id--edukasi" data-method="PUT"
      data-path="api/v1/kunjungan/nifas/{id}/edukasi"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-kunjungan-nifas--id--edukasi', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-kunjungan-nifas--id--edukasi"
                    onclick="tryItOut('PUTapi-v1-kunjungan-nifas--id--edukasi');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-kunjungan-nifas--id--edukasi"
                    onclick="cancelTryOut('PUTapi-v1-kunjungan-nifas--id--edukasi');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-kunjungan-nifas--id--edukasi"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/kunjungan/nifas/{id}/edukasi</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-kunjungan-nifas--id--edukasi"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-kunjungan-nifas--id--edukasi"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-kunjungan-nifas--id--edukasi"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-v1-kunjungan-nifas--id--edukasi"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the nifa. Example: <code>architecto</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>edukasi</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="edukasi"                data-endpoint="PUTapi-v1-kunjungan-nifas--id--edukasi"
               value="Pentingnya ASI Eksklusif dan KB Pasca Salin"
               data-component="body">
    <br>
<p>Topik atau materi edukasi yang diberikan. Example: <code>Pentingnya ASI Eksklusif dan KB Pasca Salin</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>menyusui</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
 &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-v1-kunjungan-nifas--id--edukasi" style="display: none">
            <input type="radio" name="menyusui"
                   value="true"
                   data-endpoint="PUTapi-v1-kunjungan-nifas--id--edukasi"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-kunjungan-nifas--id--edukasi" style="display: none">
            <input type="radio" name="menyusui"
                   value="false"
                   data-endpoint="PUTapi-v1-kunjungan-nifas--id--edukasi"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>kb_pasca_persalinan</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="kb_pasca_persalinan"                data-endpoint="PUTapi-v1-kunjungan-nifas--id--edukasi"
               value="n"
               data-component="body">
    <br>
<p>Must not be greater than 100 characters. Example: <code>n</code></p>
        </div>
        </form>

                    <h2 id="6-pelayanan-kunjungan-PUTapi-v1-kunjungan-nifas--id--mulai-sweeping">Memulai Kunjungan Rumah / Sweeping</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses: <b>Bidan, Nakes, Kader</b></aside>
<p>Saat kader/bidan/nakes menekan tombol "Kunjungan Rumah" pada antrean belum hadir (mangkir).
Mengubah mode pelayanan menjadi kunjungan rumah.</p>

<span id="example-requests-PUTapi-v1-kunjungan-nifas--id--mulai-sweeping">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://api-posyandu-ilp.test/api/v1/kunjungan/nifas/1/mulai-sweeping" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/kunjungan/nifas/1/mulai-sweeping"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-kunjungan-nifas--id--mulai-sweeping">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Kunjungan rumah / sweeping dimulai.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data ini bukan mangkir. Tidak bisa dilakukan sweeping.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-kunjungan-nifas--id--mulai-sweeping" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-kunjungan-nifas--id--mulai-sweeping"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-kunjungan-nifas--id--mulai-sweeping"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-kunjungan-nifas--id--mulai-sweeping" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-kunjungan-nifas--id--mulai-sweeping">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-kunjungan-nifas--id--mulai-sweeping" data-method="PUT"
      data-path="api/v1/kunjungan/nifas/{id}/mulai-sweeping"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-kunjungan-nifas--id--mulai-sweeping', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-kunjungan-nifas--id--mulai-sweeping"
                    onclick="tryItOut('PUTapi-v1-kunjungan-nifas--id--mulai-sweeping');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-kunjungan-nifas--id--mulai-sweeping"
                    onclick="cancelTryOut('PUTapi-v1-kunjungan-nifas--id--mulai-sweeping');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-kunjungan-nifas--id--mulai-sweeping"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/kunjungan/nifas/{id}/mulai-sweeping</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-kunjungan-nifas--id--mulai-sweeping"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-kunjungan-nifas--id--mulai-sweeping"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-kunjungan-nifas--id--mulai-sweeping"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-v1-kunjungan-nifas--id--mulai-sweeping"
               value="1"
               data-component="url">
    <br>
<p>ID Kunjungan. Example: <code>1</code></p>
            </div>
                    </form>

                <h1 id="7-ekspor">7. Ekspor</h1>

    <p>Endpoint untuk mengekspor data laporan dengan format e-PPGBM.
Hanya dapat diakses oleh Kepala Puskesmas, Koordinator, Petugas Gizi, dan Bidan.</p>

                                <h2 id="7-ekspor-GETapi-v1-export-eppgbm-format-1-balita-identitas">Format 1: Registrasi Balita</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">
Hak Akses Laporan:
<ul>
<li><b>Kepala Puskesmas, Koordinator, & Petugas Gizi:</b> Global (Wajib mengisi parameter <code>posyandu_id</code>)</li>
<li><b>Bidan:</b> Lokal (Wajib mengisi <code>posyandu_id</code> jika mengelola > 1 Posyandu)</li>
</ul>
</aside>
<p>Mengekspor data identitas dasar Balita.</p>

<span id="example-requests-GETapi-v1-export-eppgbm-format-1-balita-identitas">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/export/eppgbm/format-1-balita-identitas?bulan=8&amp;tahun=2026&amp;posyandu_id=1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/export/eppgbm/format-1-balita-identitas"
);

const params = {
    "bulan": "8",
    "tahun": "2026",
    "posyandu_id": "1",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-export-eppgbm-format-1-balita-identitas">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Ekspor data berhasil diunduh.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (403):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Akses ditolak. Kader tidak dapat mengekspor.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data tidak valid.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-export-eppgbm-format-1-balita-identitas" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-export-eppgbm-format-1-balita-identitas"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-export-eppgbm-format-1-balita-identitas"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-export-eppgbm-format-1-balita-identitas" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-export-eppgbm-format-1-balita-identitas">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-export-eppgbm-format-1-balita-identitas" data-method="GET"
      data-path="api/v1/export/eppgbm/format-1-balita-identitas"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-export-eppgbm-format-1-balita-identitas', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-export-eppgbm-format-1-balita-identitas"
                    onclick="tryItOut('GETapi-v1-export-eppgbm-format-1-balita-identitas');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-export-eppgbm-format-1-balita-identitas"
                    onclick="cancelTryOut('GETapi-v1-export-eppgbm-format-1-balita-identitas');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-export-eppgbm-format-1-balita-identitas"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/export/eppgbm/format-1-balita-identitas</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-export-eppgbm-format-1-balita-identitas"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-export-eppgbm-format-1-balita-identitas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-export-eppgbm-format-1-balita-identitas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>bulan</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="bulan"                data-endpoint="GETapi-v1-export-eppgbm-format-1-balita-identitas"
               value="8"
               data-component="query">
    <br>
<p>nullable Filter bulan (1-12). Default: bulan saat ini. Example: <code>8</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>tahun</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="tahun"                data-endpoint="GETapi-v1-export-eppgbm-format-1-balita-identitas"
               value="2026"
               data-component="query">
    <br>
<p>nullable Filter tahun (YYYY). Default: tahun saat ini. Example: <code>2026</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>posyandu_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="posyandu_id"                data-endpoint="GETapi-v1-export-eppgbm-format-1-balita-identitas"
               value="1"
               data-component="query">
    <br>
<p>nullable Filter spesifik Posyandu. Example: <code>1</code></p>
            </div>
                </form>

                    <h2 id="7-ekspor-GETapi-v1-export-eppgbm-format-2-balita-ukur">Format 2: Pengukuran Balita</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">
Hak Akses Laporan:
<ul>
<li><b>Kepala Puskesmas, Koordinator, & Petugas Gizi:</b> Global (Wajib mengisi parameter <code>posyandu_id</code>)</li>
<li><b>Bidan:</b> Lokal (Wajib mengisi <code>posyandu_id</code> jika mengelola > 1 Posyandu)</li>
</ul>
</aside>
<p>Mengekspor data penimbangan dan pengukuran antropometri Balita bulanan.</p>

<span id="example-requests-GETapi-v1-export-eppgbm-format-2-balita-ukur">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/export/eppgbm/format-2-balita-ukur?bulan=8&amp;tahun=2026&amp;posyandu_id=1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/export/eppgbm/format-2-balita-ukur"
);

const params = {
    "bulan": "8",
    "tahun": "2026",
    "posyandu_id": "1",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-export-eppgbm-format-2-balita-ukur">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Ekspor data berhasil diunduh.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (403):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Akses ditolak. Kader tidak dapat mengekspor.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data tidak valid.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-export-eppgbm-format-2-balita-ukur" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-export-eppgbm-format-2-balita-ukur"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-export-eppgbm-format-2-balita-ukur"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-export-eppgbm-format-2-balita-ukur" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-export-eppgbm-format-2-balita-ukur">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-export-eppgbm-format-2-balita-ukur" data-method="GET"
      data-path="api/v1/export/eppgbm/format-2-balita-ukur"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-export-eppgbm-format-2-balita-ukur', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-export-eppgbm-format-2-balita-ukur"
                    onclick="tryItOut('GETapi-v1-export-eppgbm-format-2-balita-ukur');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-export-eppgbm-format-2-balita-ukur"
                    onclick="cancelTryOut('GETapi-v1-export-eppgbm-format-2-balita-ukur');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-export-eppgbm-format-2-balita-ukur"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/export/eppgbm/format-2-balita-ukur</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-export-eppgbm-format-2-balita-ukur"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-export-eppgbm-format-2-balita-ukur"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-export-eppgbm-format-2-balita-ukur"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>bulan</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="bulan"                data-endpoint="GETapi-v1-export-eppgbm-format-2-balita-ukur"
               value="8"
               data-component="query">
    <br>
<p>nullable Filter bulan (1-12). Default: bulan saat ini. Example: <code>8</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>tahun</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="tahun"                data-endpoint="GETapi-v1-export-eppgbm-format-2-balita-ukur"
               value="2026"
               data-component="query">
    <br>
<p>nullable Filter tahun (YYYY). Default: tahun saat ini. Example: <code>2026</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>posyandu_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="posyandu_id"                data-endpoint="GETapi-v1-export-eppgbm-format-2-balita-ukur"
               value="1"
               data-component="query">
    <br>
<p>nullable Filter spesifik Posyandu. Example: <code>1</code></p>
            </div>
                </form>

                    <h2 id="7-ekspor-GETapi-v1-export-eppgbm-format-3-balita-mpasi">Format 4: Intervensi/MPASI Balita</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">
Hak Akses Laporan:
<ul>
<li><b>Kepala Puskesmas, Koordinator, & Petugas Gizi:</b> Global (Wajib mengisi parameter <code>posyandu_id</code>)</li>
<li><b>Bidan:</b> Lokal (Wajib mengisi <code>posyandu_id</code> jika mengelola > 1 Posyandu)</li>
</ul>
</aside>

<span id="example-requests-GETapi-v1-export-eppgbm-format-3-balita-mpasi">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/export/eppgbm/format-3-balita-mpasi?bulan=8&amp;tahun=2026&amp;posyandu_id=1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/export/eppgbm/format-3-balita-mpasi"
);

const params = {
    "bulan": "8",
    "tahun": "2026",
    "posyandu_id": "1",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-export-eppgbm-format-3-balita-mpasi">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Ekspor data berhasil diunduh.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data tidak valid.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-export-eppgbm-format-3-balita-mpasi" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-export-eppgbm-format-3-balita-mpasi"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-export-eppgbm-format-3-balita-mpasi"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-export-eppgbm-format-3-balita-mpasi" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-export-eppgbm-format-3-balita-mpasi">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-export-eppgbm-format-3-balita-mpasi" data-method="GET"
      data-path="api/v1/export/eppgbm/format-3-balita-mpasi"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-export-eppgbm-format-3-balita-mpasi', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-export-eppgbm-format-3-balita-mpasi"
                    onclick="tryItOut('GETapi-v1-export-eppgbm-format-3-balita-mpasi');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-export-eppgbm-format-3-balita-mpasi"
                    onclick="cancelTryOut('GETapi-v1-export-eppgbm-format-3-balita-mpasi');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-export-eppgbm-format-3-balita-mpasi"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/export/eppgbm/format-3-balita-mpasi</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-export-eppgbm-format-3-balita-mpasi"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-export-eppgbm-format-3-balita-mpasi"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-export-eppgbm-format-3-balita-mpasi"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>bulan</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="bulan"                data-endpoint="GETapi-v1-export-eppgbm-format-3-balita-mpasi"
               value="8"
               data-component="query">
    <br>
<p>nullable Filter bulan (1-12). Default: bulan saat ini. Example: <code>8</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>tahun</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="tahun"                data-endpoint="GETapi-v1-export-eppgbm-format-3-balita-mpasi"
               value="2026"
               data-component="query">
    <br>
<p>nullable Filter tahun (YYYY). Default: tahun saat ini. Example: <code>2026</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>posyandu_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="posyandu_id"                data-endpoint="GETapi-v1-export-eppgbm-format-3-balita-mpasi"
               value="1"
               data-component="query">
    <br>
<p>nullable Filter spesifik Posyandu. Example: <code>1</code></p>
            </div>
                </form>

                    <h2 id="7-ekspor-GETapi-v1-export-eppgbm-format-4-bumil-identitas">Format 5: Identitas Bumil</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">
Hak Akses Laporan:
<ul>
<li><b>Kepala Puskesmas, Koordinator, & Petugas Gizi:</b> Global (Wajib mengisi parameter <code>posyandu_id</code>)</li>
<li><b>Bidan:</b> Lokal (Wajib mengisi <code>posyandu_id</code> jika mengelola > 1 Posyandu)</li>
</ul>
</aside>

<span id="example-requests-GETapi-v1-export-eppgbm-format-4-bumil-identitas">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/export/eppgbm/format-4-bumil-identitas?bulan=8&amp;tahun=2026&amp;posyandu_id=1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/export/eppgbm/format-4-bumil-identitas"
);

const params = {
    "bulan": "8",
    "tahun": "2026",
    "posyandu_id": "1",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-export-eppgbm-format-4-bumil-identitas">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Ekspor data berhasil diunduh.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data tidak valid.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-export-eppgbm-format-4-bumil-identitas" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-export-eppgbm-format-4-bumil-identitas"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-export-eppgbm-format-4-bumil-identitas"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-export-eppgbm-format-4-bumil-identitas" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-export-eppgbm-format-4-bumil-identitas">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-export-eppgbm-format-4-bumil-identitas" data-method="GET"
      data-path="api/v1/export/eppgbm/format-4-bumil-identitas"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-export-eppgbm-format-4-bumil-identitas', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-export-eppgbm-format-4-bumil-identitas"
                    onclick="tryItOut('GETapi-v1-export-eppgbm-format-4-bumil-identitas');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-export-eppgbm-format-4-bumil-identitas"
                    onclick="cancelTryOut('GETapi-v1-export-eppgbm-format-4-bumil-identitas');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-export-eppgbm-format-4-bumil-identitas"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/export/eppgbm/format-4-bumil-identitas</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-export-eppgbm-format-4-bumil-identitas"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-export-eppgbm-format-4-bumil-identitas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-export-eppgbm-format-4-bumil-identitas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>bulan</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="bulan"                data-endpoint="GETapi-v1-export-eppgbm-format-4-bumil-identitas"
               value="8"
               data-component="query">
    <br>
<p>nullable Filter bulan (1-12). Default: bulan saat ini. Example: <code>8</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>tahun</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="tahun"                data-endpoint="GETapi-v1-export-eppgbm-format-4-bumil-identitas"
               value="2026"
               data-component="query">
    <br>
<p>nullable Filter tahun (YYYY). Default: tahun saat ini. Example: <code>2026</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>posyandu_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="posyandu_id"                data-endpoint="GETapi-v1-export-eppgbm-format-4-bumil-identitas"
               value="1"
               data-component="query">
    <br>
<p>nullable Filter spesifik Posyandu. Example: <code>1</code></p>
            </div>
                </form>

                    <h2 id="7-ekspor-GETapi-v1-export-eppgbm-format-5-bumil-anc">Format 3: Kunjungan ANC Bumil</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">
Hak Akses Laporan:
<ul>
<li><b>Kepala Puskesmas, Koordinator, & Petugas Gizi:</b> Global (Wajib mengisi parameter <code>posyandu_id</code>)</li>
<li><b>Bidan:</b> Lokal (Wajib mengisi <code>posyandu_id</code> jika mengelola > 1 Posyandu)</li>
</ul>
</aside>
<p>Mengekspor data pemeriksaan Antenatal Care (ANC).</p>

<span id="example-requests-GETapi-v1-export-eppgbm-format-5-bumil-anc">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/export/eppgbm/format-5-bumil-anc?bulan=8&amp;tahun=2026&amp;posyandu_id=1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/export/eppgbm/format-5-bumil-anc"
);

const params = {
    "bulan": "8",
    "tahun": "2026",
    "posyandu_id": "1",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-export-eppgbm-format-5-bumil-anc">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Ekspor data berhasil diunduh.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data tidak valid.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-export-eppgbm-format-5-bumil-anc" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-export-eppgbm-format-5-bumil-anc"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-export-eppgbm-format-5-bumil-anc"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-export-eppgbm-format-5-bumil-anc" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-export-eppgbm-format-5-bumil-anc">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-export-eppgbm-format-5-bumil-anc" data-method="GET"
      data-path="api/v1/export/eppgbm/format-5-bumil-anc"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-export-eppgbm-format-5-bumil-anc', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-export-eppgbm-format-5-bumil-anc"
                    onclick="tryItOut('GETapi-v1-export-eppgbm-format-5-bumil-anc');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-export-eppgbm-format-5-bumil-anc"
                    onclick="cancelTryOut('GETapi-v1-export-eppgbm-format-5-bumil-anc');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-export-eppgbm-format-5-bumil-anc"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/export/eppgbm/format-5-bumil-anc</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-export-eppgbm-format-5-bumil-anc"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-export-eppgbm-format-5-bumil-anc"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-export-eppgbm-format-5-bumil-anc"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>bulan</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="bulan"                data-endpoint="GETapi-v1-export-eppgbm-format-5-bumil-anc"
               value="8"
               data-component="query">
    <br>
<p>nullable Filter bulan (1-12). Default: bulan saat ini. Example: <code>8</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>tahun</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="tahun"                data-endpoint="GETapi-v1-export-eppgbm-format-5-bumil-anc"
               value="2026"
               data-component="query">
    <br>
<p>nullable Filter tahun (YYYY). Default: tahun saat ini. Example: <code>2026</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>posyandu_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="posyandu_id"                data-endpoint="GETapi-v1-export-eppgbm-format-5-bumil-anc"
               value="1"
               data-component="query">
    <br>
<p>nullable Filter spesifik Posyandu. Example: <code>1</code></p>
            </div>
                </form>

                    <h2 id="7-ekspor-GETapi-v1-export-eppgbm-format-6-nifas">Format 6: Kunjungan Nifas / PNC</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">
Hak Akses Eksklusif Laporan:
<ul>
<li><b>Koordinator & Kepala Puskesmas:</b> Supervisor (Wajib mengisi filter <code>posyandu_id</code>)</li>
<li><b>Petugas Gizi:</b> Ahli Gizi (Wajib mengisi filter <code>posyandu_id</code>)</li>
<li><b>Bidan:</b> Terbatas pada Posyandu wilayah penugasannya.</li>
</ul>
<br><i>Kader dan Nakes dilarang keras (diblokir) dari fungsi ekspor data.</i>
</aside>
<p>Mengekspor data pemantauan ibu nifas (PNC).</p>

<span id="example-requests-GETapi-v1-export-eppgbm-format-6-nifas">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/export/eppgbm/format-6-nifas?bulan=8&amp;tahun=2026&amp;posyandu_id=1" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/export/eppgbm/format-6-nifas"
);

const params = {
    "bulan": "8",
    "tahun": "2026",
    "posyandu_id": "1",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-export-eppgbm-format-6-nifas">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Ekspor data berhasil diunduh.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Data tidak valid.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-export-eppgbm-format-6-nifas" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-export-eppgbm-format-6-nifas"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-export-eppgbm-format-6-nifas"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-export-eppgbm-format-6-nifas" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-export-eppgbm-format-6-nifas">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-export-eppgbm-format-6-nifas" data-method="GET"
      data-path="api/v1/export/eppgbm/format-6-nifas"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-export-eppgbm-format-6-nifas', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-export-eppgbm-format-6-nifas"
                    onclick="tryItOut('GETapi-v1-export-eppgbm-format-6-nifas');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-export-eppgbm-format-6-nifas"
                    onclick="cancelTryOut('GETapi-v1-export-eppgbm-format-6-nifas');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-export-eppgbm-format-6-nifas"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/export/eppgbm/format-6-nifas</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-export-eppgbm-format-6-nifas"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-export-eppgbm-format-6-nifas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-export-eppgbm-format-6-nifas"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>bulan</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="bulan"                data-endpoint="GETapi-v1-export-eppgbm-format-6-nifas"
               value="8"
               data-component="query">
    <br>
<p>nullable Filter bulan (1-12). Default: bulan saat ini. Example: <code>8</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>tahun</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="tahun"                data-endpoint="GETapi-v1-export-eppgbm-format-6-nifas"
               value="2026"
               data-component="query">
    <br>
<p>nullable Filter tahun (YYYY). Default: tahun saat ini. Example: <code>2026</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>posyandu_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="posyandu_id"                data-endpoint="GETapi-v1-export-eppgbm-format-6-nifas"
               value="1"
               data-component="query">
    <br>
<p>nullable Filter spesifik Posyandu. Example: <code>1</code></p>
            </div>
                </form>

                <h1 id="8-riwayat-aktivitas">8. Riwayat Aktivitas</h1>

    <p>Endpoint untuk melihat riwayat perubahan data.</p>

                                <h2 id="8-riwayat-aktivitas-GETapi-v1-audit-log">Lihat Semua Log Aktivitas</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<aside class="notice">Hak Akses Eksklusif: <b>Admin Mutlak</b></aside>
<p>Menampilkan daftar riwayat perubahan data (Audit Trail) dari seluruh aktivitas sistem.
Menggunakan Spatie Activitylog untuk merekam secara pasif (background) semua perubahan model.</p>

<span id="example-requests-GETapi-v1-audit-log">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://api-posyandu-ilp.test/api/v1/audit-log?date_from=2024-01-01&amp;date_to=2024-12-31&amp;causer_id=1&amp;subject_type=balita&amp;event=updated&amp;keyword=Budi&amp;per_page=15" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://api-posyandu-ilp.test/api/v1/audit-log"
);

const params = {
    "date_from": "2024-01-01",
    "date_to": "2024-12-31",
    "causer_id": "1",
    "subject_type": "balita",
    "event": "updated",
    "keyword": "Budi",
    "per_page": "15",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-audit-log">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Berhasil memuat log aktivitas.&quot;,
    &quot;data&quot;: {}
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-audit-log" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-audit-log"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-audit-log"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-audit-log" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-audit-log">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-audit-log" data-method="GET"
      data-path="api/v1/audit-log"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-audit-log', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-audit-log"
                    onclick="tryItOut('GETapi-v1-audit-log');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-audit-log"
                    onclick="cancelTryOut('GETapi-v1-audit-log');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-audit-log"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/audit-log</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-audit-log"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-audit-log"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-audit-log"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>date_from</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="date_from"                data-endpoint="GETapi-v1-audit-log"
               value="2024-01-01"
               data-component="query">
    <br>
<p>date nullable Filter tanggal mulai (YYYY-MM-DD). Example: <code>2024-01-01</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>date_to</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="date_to"                data-endpoint="GETapi-v1-audit-log"
               value="2024-12-31"
               data-component="query">
    <br>
<p>date nullable Filter tanggal akhir (YYYY-MM-DD). Example: <code>2024-12-31</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>causer_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="causer_id"                data-endpoint="GETapi-v1-audit-log"
               value="1"
               data-component="query">
    <br>
<p>nullable Filter ID pengguna yang melakukan aksi. Example: <code>1</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>subject_type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="subject_type"                data-endpoint="GETapi-v1-audit-log"
               value="balita"
               data-component="query">
    <br>
<p>nullable Filter jenis data (balita, bumil, kunjungan-balita, dll). Example: <code>balita</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>event</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="event"                data-endpoint="GETapi-v1-audit-log"
               value="updated"
               data-component="query">
    <br>
<p>nullable Filter jenis aksi (created, updated, deleted). Example: <code>updated</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>keyword</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="keyword"                data-endpoint="GETapi-v1-audit-log"
               value="Budi"
               data-component="query">
    <br>
<p>nullable Pencarian kata kunci pada detail perubahan. Example: <code>Budi</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v1-audit-log"
               value="15"
               data-component="query">
    <br>
<p>nullable Jumlah data per halaman. Default: 15. Example: <code>15</code></p>
            </div>
                </form>

            

        
    </div>
    <div class="dark-box">
                    <div class="lang-selector">
                                                        <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                                        <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                            </div>
            </div>
</div>
</body>
</html>
