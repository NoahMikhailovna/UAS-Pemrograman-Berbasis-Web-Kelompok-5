UAS PWB - Sistem Informasi Pariwisata
Kelompok 5
1. Arya Adi Muhammad Iqbal  - 20241320018 (Destinasi)
2. Muhammad Fauzi Akbar Rafsanjani - 20241320022 (Akomodasi)
3. Fakhry Ahmad Fauzan -  20241320038 (Kuliner)
4. ⁠Dendra Andri merli - 20241320012 (Paket Wisata)
5. Haris Habibullah - 20241320003 (Acara Budaya)
6. Julia habibah - 20241320020 (Oleh-Oleh)
7. Dinda italia - 20241320005 (Galeri)

# Deskripsi Aplikasi
Aplikasi ini merupakan sistem informasi pariwisata yang dikembangkan menggunakan Laravel. Fitur utama meliputi pengelolaan destinasi wisata, akomodasi, kuliner, event budaya, paket wisata, galeri foto, dan souvenir. Terdapat sistem autentikasi dengan peran ADMIN dan STAFF untuk mengelola data.

# Cara Instalasi
1. **Clone repository** ke direktori lokal Anda:
	```bash
	git clone <url-repo>
	```
2. **Masuk ke folder project:**
	```bash
	cd uas_pwb
	```
3. **Install dependencies:**
	```bash
	composer install
	npm install
	```
4. **Copy file environment:**
	```bash
	cp .env.example .env
	```
5. **Generate key aplikasi:**
	```bash
	php artisan key:generate
	```
6. **Migrasi dan seeding database:**
	```bash
	php artisan migrate:fresh --seed
	```
7. **Jalankan server lokal:**
	```bash
	php artisan serve
	```

# Akun Dummy Login

# ADMIN
- **Email:** admin@example.com
- **Password:** password

# STAFF
- **Email:** staff@example.com
- **Password:** password

kalo ubah pw : 

cd c:\xampp\htdocs\uas_pwb
php artisan tinker 

Kemudian jalankan:

<?php
$admin = User::where('email', 'admin@example.com')->first();
$admin->password = bcrypt('password_baru_anda');
$admin->save();
