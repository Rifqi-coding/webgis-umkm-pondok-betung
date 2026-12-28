<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// ===== GANTI DI SINI: dipakai di seluruh halaman depan =====
$nama_web = 'WebGIS UMKM Pondok Betung NIH';
$kelompok = 'Kelompok 9 (Sembilan)';
$anggota  = 'Rifqi dan Zidane';
$profil_wilayah = 'Kelurahan Pondok Betung, Kecamatan Pondok Aren, Kota Tangerang Selatan, Banten. Luasnya 211,6 ha dengan 34.118 penduduk (Disdukcapil, Semester II 2024).';

// Data UMKM sama dengan yang dipakai peta
$umkm = array();
get_instance()->load->helper('umkm');
$geo = data_umkm();
foreach ($geo['features'] as $f) {
    $p = $f['properties'];
    $p['url_foto'] = base_url().'assets/foto_umkm/'.rawurlencode($p['foto']);
    // Alamat singkat: buang bagian kelurahan, kecamatan, kota yang sama untuk semua titik
    $singkat = preg_split('/(^|,\s*)(Pd\. Betung,|Bintaro,)?\s*Kec\. /', $p['alamat']);
    $p['alamat_singkat'] = trim($singkat[0]) !== '' ? $singkat[0] : 'Pondok Betung';
    $p['alamat_singkat'] = preg_replace('/^[A-Z0-9]{4}\+[A-Z0-9]{2,3},\s*/', '', $p['alamat_singkat']); // buang kode plus Google
    $umkm[] = $p;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=$nama_web?></title>
<link rel="shortcut icon" href="<?=base_url()?>assets/web/images/favicon.png" type="image/png">
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Barlow:wght@400;500;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;font:17px/1.55 Barlow,Arial,sans-serif;color:#2a1512;background:#fff}
.lebar{max-width:1180px;margin:auto;padding:0 24px}
a{color:inherit}a:focus-visible{outline:3px solid #1b1b1b;outline-offset:3px}
h1,h2{font-family:Anton,Impact,sans-serif;font-weight:400;line-height:1.08;margin:0;text-wrap:balance}
.spanduk{background:#c5161d;color:#fff}
nav{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px 24px;padding:18px 0;font-weight:700}
nav div{display:flex;gap:24px}nav a{text-decoration:none}nav div a:hover{text-decoration:underline;text-underline-offset:5px}
.isi{display:grid;grid-template-columns:1.1fr 1fr;gap:48px;align-items:center;padding:36px 0 64px}
h1{font-size:clamp(44px,6.4vw,84px);color:#ffd91a}
.isi p{font-size:19px;max-width:34em;margin:20px 0 28px}
.tombol{display:inline-block;background:#ffd91a;color:#2a1512;font-weight:700;text-decoration:none;padding:13px 26px;border-radius:4px}
.tombol:hover{background:#fff}
.aksi{display:flex;flex-wrap:wrap;gap:12px}
.tombol-ket{padding:11px 24px;border:2px solid #ffd91a;border-radius:4px;background:transparent;color:#fff;font:inherit;font-weight:700;cursor:pointer}
.tombol-ket:hover,.tombol-ket[aria-expanded="true"]{background:#fff;border-color:#fff;color:#2a1512}
.aksi :focus-visible{outline:3px solid #fff;outline-offset:3px}
.panel-ket{margin-top:18px;max-width:560px;padding:18px 22px 20px;border-top:4px solid #ffd91a;border-radius:4px;background:#fff;color:#2a1512}
.panel-ket h2{font:700 20px/1.3 Barlow,Arial,sans-serif;color:#2a1512}
.panel-ket h2+h3{margin-top:10px}
.panel-ket h3{margin:18px 0 6px;font-size:17px;line-height:1.3;color:#c5161d}
.panel-ket dl{margin:0;font-size:16px}
.panel-ket dl div{display:grid;grid-template-columns:110px 1fr;gap:12px;padding:7px 0;border-top:1px solid #eadfdc}
.panel-ket dt{font-weight:700}.panel-ket dd{margin:0}
.kolase{align-self:start;display:grid;grid-template-columns:1fr 1fr;gap:10px}
.kolase img{width:100%;height:190px;object-fit:cover;display:block;border:5px solid #fff}
section{padding:68px 0}
h2{font-size:clamp(32px,4vw,46px);color:#c5161d}
.sub{margin:10px 0 30px;max-width:40em}
.kartu{display:grid;grid-template-columns:repeat(4,1fr);gap:30px 22px}
.kartu a{text-decoration:none;display:block}
.kartu img{width:100%;height:180px;object-fit:cover;display:block;background:#eee}
.kartu b{display:block;font-size:19px;line-height:1.25;margin-top:11px}
.kartu span{display:block;font-size:15px;line-height:1.4;color:#6b4d48;margin-top:4px}
.kartu a:hover b,.kartu a.aktif b{color:#c5161d;text-decoration:underline;text-underline-offset:4px}
.peta{background:#ffd91a}.peta h2{color:#2a1512}
iframe{width:100%;height:620px;border:6px solid #fff;display:block;background:#fff}
footer{background:#2a1512;color:#f3e4e1;padding:44px 0}
footer p{max-width:46em;margin:0 0 12px}
footer h2{color:#ffd91a;margin-bottom:16px}
footer h3{margin:34px 0 6px;font-size:21px;line-height:1.3;color:#fff}
.subjek{columns:3;column-gap:32px;margin:18px 0 0;padding:0 0 0 1.7em}
.subjek li{break-inside:avoid;margin-bottom:14px;padding-left:4px}
.subjek a{font-weight:700;color:#fff;text-decoration:none}
.subjek a:hover,.subjek a.aktif{color:#ffd91a;text-decoration:underline;text-underline-offset:4px}
.subjek span{display:block;font-size:15px;line-height:1.4;color:#d9c3be}
footer a:focus-visible{outline-color:#ffd91a}
@media(max-width:900px){.subjek{columns:2}.isi{grid-template-columns:1fr;gap:32px}.kartu{grid-template-columns:repeat(2,1fr)}}
@media(max-width:480px){.subjek{columns:1}.kartu img,.kolase img{height:130px}iframe{height:620px}}
</style>
</head>
<body>
<header class="spanduk"><div class="lebar">
  <nav><a href="<?=base_url()?>"><?=$nama_web?></a><div><a href="#umkm">UMKM</a><a href="#peta">Peta</a><a href="#tentang">Tentang</a></div></nav>
  <div class="isi">
    <div>
      <h1>Jajan apa ya di Pondok Betung?</h1>
      <p><?=count($umkm)?> UMKM kuliner di Kelurahan Pondok Betung, Tangerang Selatan, lengkap dengan foto, alamat, status halal, dan titiknya di peta.</p>
      <div class="aksi">
        <a class="tombol" href="#peta">Buka peta</a>
        <button type="button" class="tombol-ket" id="tombolKet" aria-expanded="false" aria-controls="panelKet">Keterangan</button>
      </div>
      <div class="panel-ket" id="panelKet" hidden>
        <h2>Keterangan</h2>
        <h3>Profil</h3>
        <dl>
          <div><dt>Wilayah</dt><dd><?=$profil_wilayah?></dd></div>
          <div><dt>Web</dt><dd>Peta <?=count($umkm)?> UMKM kuliner di Pondok Betung. Tujuannya memudahkan orang mencari lokasi dan informasi tempat makan, jajan, dan ngopi.</dd></div>
          <div><dt>Pembuat</dt><dd><?=$kelompok?>: <?=$anggota?>, untuk tugas mata kuliah Aplikasi Sistem Informasi Geografi.</dd></div>
        </dl>
        <h3>Isi web</h3>
        <dl>
          <div><dt>Daftar UMKM</dt><dd>Foto dan alamat <?=count($umkm)?> UMKM. Klik salah satu untuk membuka titiknya di peta.</dd></div>
          <div><dt>Peta</dt><dd>Klik ikon oranye untuk melihat jam buka, harga, layanan, dan keterangan tiap toko.</dd></div>
          <div><dt>Tentang</dt><dd>Penjelasan kuliner di Pondok Betung dan UMKM yang menjadi subjek.</dd></div>
        </dl>
      </div>
    </div>
    <div class="kolase"><?php foreach (array(4, 17, 11, 8) as $i): ?><img src="<?=$umkm[$i]['url_foto']?>" alt="<?=html_escape($umkm[$i]['nama_toko'])?>"><?php endforeach; ?></div>
  </div>
</div></header>
<section id="umkm"><div class="lebar">
  <h2>Daftar UMKM</h2>
  <p class="sub">Klik salah satu untuk melihat lokasinya di peta.</p>
  <div class="kartu">
<?php foreach ($umkm as $u): ?>
    <a href="#peta" data-umkm="<?=html_escape($u['id_umkm'])?>"><img src="<?=$u['url_foto']?>" alt="" loading="lazy"><b><?=html_escape($u['nama_toko'])?></b><span><?=html_escape($u['alamat_singkat'])?></span></a>
<?php endforeach; ?>
  </div>
</div></section>
<section id="peta" class="peta"><div class="lebar">
  <h2>Peta UMKM</h2>
  <p class="sub">Klik marker untuk melihat detail. Basemap dan batas wilayah bisa diganti dari ikon di pojok kanan atas peta.</p>
  <iframe id="petaFrame" src="<?=base_url()?>home" title="Peta <?=$nama_web?>" allowfullscreen></iframe>
</div></section>
<footer id="tentang"><div class="lebar">
  <h2>Tentang</h2>
  <h3>Kuliner di Pondok Betung</h3>
  <p>Web ini memetakan <?=count($umkm)?> UMKM kuliner di Kelurahan Pondok Betung, Kecamatan Pondok Aren, Kota Tangerang Selatan. Jenisnya beragam, mulai dari bakso, mie ayam, seblak, bubur ayam, dan nasi goreng sampai warteg, jajanan, katering, dan kedai kopi.</p>
  <p>Setiap titik di peta dilengkapi foto, alamat, jam buka, kisaran harga, layanan, dan status halal.</p>
  <h3>UMKM yang menjadi subjek</h3>
  <p>Klik namanya untuk melihat lokasinya di peta.</p>
  <ol class="subjek">
<?php foreach ($umkm as $u): ?>
    <li><a href="#peta" data-umkm="<?=html_escape($u['id_umkm'])?>"><?=html_escape($u['nama_toko'])?></a><span><?=html_escape($u['keterangan'])?></span></li>
<?php endforeach; ?>
  </ol>
  <h3>Pembuat</h3>
  <p>Aplikasi ini dikembangkan oleh <?=$kelompok?> (<?=$anggota?>) untuk tugas mata kuliah Aplikasi Sistem Informasi Geografi, memakai data GeoJSON (EPSG:4326), CodeIgniter 3, dan Leaflet.</p>
</div></footer>
<script>
  // Tombol Keterangan di bagian atas: klik untuk membuka, klik lagi untuk menutup
  document.getElementById('tombolKet').addEventListener('click', function () {
    var panel = document.getElementById('panelKet');
    panel.hidden = !panel.hidden;
    this.setAttribute('aria-expanded', String(!panel.hidden));
  });

  // Klik nama UMKM: peta di iframe pindah ke titiknya dan membuka popup
  document.addEventListener('click', function (e) {
    var el = e.target.closest('[data-umkm]');
    if (!el) return;
    var peta = document.getElementById('petaFrame');
    var w = peta.contentWindow;
    if (!w || !w.umkmLayer) return;
    e.preventDefault();
    peta.scrollIntoView({ behavior: 'smooth', block: 'center' });
    w.umkmLayer.eachLayer(function (grup) {
      grup.eachLayer(function (m) {
        if (m.feature.properties.id_umkm === el.dataset.umkm) {
          w.map.closePopup();
          // Pusat peta digeser ke atas titik supaya popup dan fotonya muat
          var pusat = w.map.project(m.getLatLng(), 17).subtract([0, 280]);
          w.map.setView(w.map.unproject(pusat, 17), 17, { animate: false });
          m.openPopup();
        }
      });
    });
    document.querySelectorAll('[data-umkm].aktif').forEach(function (x) { x.classList.remove('aktif'); });
    el.classList.add('aktif');
  });
</script>
</body>
</html>
