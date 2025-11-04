# SistemKOS - CodeIgniter 3 (Application folder)

**Deskripsi singkat**
Folder ini berisi `application/` (controllers, models, views) + `assets/`, `database.sql`, dan `setup.php` untuk mempermudah integrasi dengan proyek CodeIgniter 3 (CI3) yang sudah ada.

**Catatan penting**
- Paket ini **bukan** seluruh framework CodeIgniter. Kamu harus memiliki instalasi CodeIgniter 3 (whole CI system folder + index.php) terlebih dulu.
- Cara pakai singkat:
  1. Siapkan proyek CI3 (misal di `htdocs/sistemkos` untuk XAMPP).
  2. Salin isi folder `sistemkos_app/` (aplikasi dan assets) ke dalam root proyek CI3. Struktur minimum contoh:
     - `your-ci-root/application/...` <- salin folder `application`
     - `your-ci-root/assets/...` <- salin folder `assets`
     - `your-ci-root/setup.php` <- salin file setup.php
     - `your-ci-root/database.sql` <- salin file database.sql
  3. Sesuaikan `application/config/config.php` (base_url) dan `application/config/database.php` (kredensial DB).
  4. Import `database.sql` ke MySQL untuk membuat tabel yang diperlukan, atau gunakan `setup.php` untuk membuat admin awal otomatis.
  5. Buka `http://localhost/sistemkos/setup.php` (hanya sekali) untuk membuat user admin awal (masukkan email & password pada form).
  6. Akses admin: `http://localhost/sistemkos/index.php/admin/login` (atau tanpa index.php tergantung config).

**Default warna dashboard**: biru + abu netral (Bootstrap + custom CSS)

Jika butuh saya buatkan versi full CI3 (sistem folder + index.php) atau file .htaccess, bilang saja.
