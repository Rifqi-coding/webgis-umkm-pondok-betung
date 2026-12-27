# WebGIS UMKM Pondok Betung

Peta interaktif 20 UMKM kuliner di Kelurahan Pondok Betung, Tangerang Selatan. Tiap titik punya foto, jam buka, layanan, kisaran harga, dan tombol ke Google Maps.

Dibuat oleh Kelompok 9: Rifqi dan Zidane.

Memakai CodeIgniter 3 (PHP) dan Leaflet, tanpa database.

## Cara menjalankan di laptop (XAMPP)

1. Di halaman GitHub ini, klik **Code** lalu **Download ZIP**.
2. Ekstrak ZIP-nya, lalu ganti nama foldernya jadi `webgis_umkm`.
3. Pindahkan folder itu ke `C:\xampp\htdocs\`. Pastikan `index.php` ada langsung di dalam `webgis_umkm`.
4. Buka XAMPP Control Panel, klik **Start** pada Apache. MySQL tidak perlu.
5. Buka `http://localhost/webgis_umkm/` di browser. Laptop harus online supaya peta dasarnya muncul.

## Letak data

| Isi | File |
| --- | --- |
| Nama, alamat, koordinat UMKM | `assets/umkm_pondok_betung.geojson` |
| Jam buka, layanan, telepon, harga | `assets/detail_umkm.csv` |
| Foto UMKM | `assets/foto_umkm/` |
| Batas kelurahan | `assets/batas_kelurahan_pondok_betung.geojson` |
| Judul web dan nama pembuat | `application/views/web/home.php` |
| Peta dan isi popup | `application/views/peta_leaflet.php` |

## Hosting di Railway

Repo ini sudah siap dipasang di [Railway](https://railway.com): buat project baru, pilih **GitHub Repository**, pilih repo ini, lalu buat link publik di **Settings > Networking > Generate Domain**. Pengaturannya ada di `Dockerfile`, `railway.json`, dan `docker/start.sh`. Tiga file itu tidak dipakai di XAMPP.
