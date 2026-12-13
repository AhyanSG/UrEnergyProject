## UrEnergy v1.0.0

Rilis pertama website company profile dan rekrutmen UrEnergy berbasis Laravel. Proyek Tugas Akhir Pemrograman Website, Informatika, Universitas Sultan Ageng Tirtayasa.

Video presentasi: https://youtu.be/XjnN2bIqd54

### Fitur

**Halaman publik**
- Beranda, Bisnis dan Capaian, Keberlanjutan dan Karier
- Daftar dan detail lowongan
- Formulir lamaran online
- Mode gelap dan terang

**Panel admin HRD**
- Login dan pembuatan akun admin pertama
- Dashboard ringkasan lamaran dan lowongan
- Kelola lowongan (tambah, ubah, tutup/buka, hapus)
- Lamaran masuk dengan pencarian, filter, dan unduh CSV
- Profil admin (username, password, foto)

### Kebutuhan
- PHP 8.3 atau lebih baru
- Composer
- MySQL (bisa memakai Laragon)

### Instalasi

```bash
git clone https://github.com/AhyanSG/UrEnergyProject.git
cd UrEnergyProject
composer install
cp .env.example .env
php artisan key:generate
```

Buat database `urenergy`, lalu di file `.env` hapus tanda `#` pada baris `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`. Sesuaikan isinya, kemudian jalankan:

```bash
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`. Untuk membuat akun admin pertama, buka `http://127.0.0.1:8000/admin/setup`.
