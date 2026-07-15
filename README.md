# Bimbel CPNS UEC

Sistem Informasi Bimbingan Belajar CPNS Berbasis Web menggunakan Laravel dan Filament Admin.

---

## Teknologi

- Laravel 12
- PHP 8.3
- MySQL
- Bootstrap 5
- Filament Admin v4
- Laravel Excel

---

## Fitur Admin

- Login Admin
- Dashboard Admin
- Kelola Data Peserta
- Kelola Paket
- Kelola Soal
- Kelola Tryout
- Kelola Hasil Tryout
- Pengaturan Website
- Export Data Peserta ke Excel

---

## Fitur Peserta

- Registrasi
- Login
- Dashboard Peserta
- Edit Profil
- Upload Foto Profil
- Melihat Paket Aktif
- Mengikuti Tryout
- Melihat Riwayat Nilai
- Hubungi Admin melalui WhatsApp

---

## Cara Menjalankan

Clone repository

```bash
git clone https://github.com/mul-iani/bimbel_cpns.git
```

Masuk ke folder project

```bash
cd bimbel_cpns
```

Install dependency

```bash
composer install
```

Salin file environment

```bash
cp .env.example .env
```

Generate application key

```bash
php artisan key:generate
```

Konfigurasi database pada file `.env`.

Import database MySQL.

Buat symbolic link storage

```bash
php artisan storage:link
```

Jalankan aplikasi

```bash
php artisan serve
```

---

## Developer

Proyek Kerja Praktik (KP)

Universitas Malikussaleh

Developer:
Muliani