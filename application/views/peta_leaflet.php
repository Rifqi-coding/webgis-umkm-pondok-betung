<style>
  .popup-umkm .leaflet-popup-content-wrapper { padding: 0; border-radius: 12px; overflow: hidden; }
  .popup-umkm .leaflet-popup-content { margin: 0; width: 290px !important; font: 14px/1.45 Barlow, Arial, sans-serif; color: #2a1512; border: 0; }
  .popup-umkm .foto { display: block; width: 100%; height: 140px; object-fit: cover; background: #eee; }
  .popup-umkm .isi { padding: 12px 14px 14px; }
  .popup-umkm .jenis { color: #c5161d; font-size: 13px; font-weight: 700; }
  .popup-umkm h3 { margin: 1px 0 8px; font: 700 18px/1.25 Barlow, Arial, sans-serif; }
  .popup-umkm details { margin: 0 0 12px; border: 1px solid #ecc800; border-radius: 6px; overflow: hidden; }
  .popup-umkm summary { display: flex; align-items: center; gap: 8px; padding: 8px 11px; background: #ffd91a; font-weight: 700; cursor: pointer; list-style: none; }
  .popup-umkm summary::-webkit-details-marker { display: none; }
  .popup-umkm summary:focus-visible { outline: 3px solid #c5161d; outline-offset: -3px; }
  .popup-umkm summary i { color: #c5161d; }
  .popup-umkm summary .panah { margin-left: auto; font-size: 12px; }
  .popup-umkm details[open] .panah { transform: rotate(180deg); }
  .popup-umkm details p { margin: 0; padding: 9px 11px 10px; }
  .popup-umkm .label { display: flex; flex-wrap: wrap; gap: 6px; padding: 0 0 11px; margin: 0; border-bottom: 1px solid #eadfdc; font-size: 13px; font-weight: 700; }
  .popup-umkm .label span { padding: 2px 9px; border: 1px solid transparent; border-radius: 5px; }
  .popup-umkm .skala { background: #fff0b0; color: #5c4300; }
  .popup-umkm .halal { background: #dcf3e3; color: #14633a; }
  .popup-umkm .nonhalal { background: #fbdcdc; color: #96121a; }
  .popup-umkm .label .harga { border-color: #d9cbc7; }
  .popup-umkm .label .kosong { border: 1px dashed #c9bab6; color: #75615c; font-weight: 400; }
  .popup-umkm ul { list-style: none; margin: 11px 0 13px; padding: 0; }
  .popup-umkm li { display: grid; grid-template-columns: 22px 1fr; margin-bottom: 6px; }
  .popup-umkm li i { color: #c5161d; padding-top: 3px; font-size: 13px; }
  .popup-umkm li a { color: inherit; text-decoration: underline; }
  .popup-umkm em { color: #75615c; }
  .popup-umkm a.rute { display: block; padding: 10px; border-radius: 6px; background: #c5161d; color: #fff; text-align: center; font-weight: 700; }
  .popup-umkm a.rute:hover { background: #a01016; text-decoration: none; }
  .popup-umkm a.rute:focus-visible { outline: 3px solid #ffd91a; }
  .popup-umkm a.leaflet-popup-close-button { top: 8px; right: 8px; width: 28px; height: 28px; padding: 0; border-radius: 50%; background: rgba(42,21,18,.8); color: #fff; font: 700 18px/27px Arial, sans-serif; }
  /* Popup keterangan wilayah studi (Kelurahan Pondok Betung) */
  .popup-wilayah .leaflet-popup-content-wrapper { padding: 0; border-radius: 12px; overflow: hidden; }
  .popup-wilayah .leaflet-popup-content { margin: 0; width: 290px !important; font: 14px/1.45 Barlow, Arial, sans-serif; color: #2a1512; border: 0; }
  .popup-wilayah .kepala { padding: 12px 44px 12px 14px; background: #c5161d; border-bottom: 4px solid #ffd91a; color: #fff; font-size: 13px; }
  .popup-wilayah h3 { margin: 0 0 2px; color: #fff; font: 700 18px/1.25 Barlow, Arial, sans-serif; }
  .popup-wilayah .isi { padding: 12px 14px 14px; }
  .popup-wilayah h4 { margin: 0 0 4px; color: #c5161d; font: 700 14px/1.3 Barlow, Arial, sans-serif; }
  .popup-wilayah dl { margin: 0 0 12px; }
  .popup-wilayah dl div { display: flex; justify-content: space-between; gap: 12px; padding: 5px 0; border-bottom: 1px solid #eadfdc; }
  .popup-wilayah dt { font-weight: 400; color: #75615c; }
  .popup-wilayah dd { margin: 0; text-align: right; font-weight: 700; }
  .popup-wilayah ul { list-style: none; margin: 0 0 11px; padding: 0; }
  .popup-wilayah li { display: grid; grid-template-columns: 34px 1fr; align-items: center; margin-top: 5px; }
  .popup-wilayah li img { height: 24px; margin-left: 2px; }
  .popup-wilayah .garis { width: 24px; height: 16px; border: 3px solid #ffe600; background: #b98a68; }
  .popup-wilayah .sumber { color: #75615c; font-size: 12px; line-height: 1.4; }
  .popup-wilayah a.leaflet-popup-close-button { top: 8px; right: 8px; width: 28px; height: 28px; padding: 0; border-radius: 50%; background: rgba(42,21,18,.8); color: #fff; font: 700 18px/27px Arial, sans-serif; }
  /* Tombol Keterangan di pojok kanan atas peta, isinya sama dengan popup wilayah studi */
  .kontrol-keterangan { position: relative; }
  .kontrol-keterangan button { display: block; padding: 8px 12px; border: 2px solid rgba(0,0,0,.2); border-radius: 5px; background: #fff; background-clip: padding-box; color: #2a1512; font: 700 14px/1.3 Barlow, Arial, sans-serif; cursor: pointer; }
  .kontrol-keterangan button i { color: #c5161d; margin-right: 4px; }
  .kontrol-keterangan button:hover, .kontrol-keterangan button[aria-expanded="true"] { background-color: #ffd91a; }
  .kontrol-keterangan button:focus-visible { outline: 3px solid #c5161d; }
  .panel-keterangan { position: absolute; top: calc(100% + 6px); right: 0; width: 290px; max-height: calc(100vh - 125px); overflow-y: auto; border-radius: 12px; background: #fff; box-shadow: 0 3px 14px rgba(0,0,0,.4); font: 14px/1.45 Barlow, Arial, sans-serif; color: #2a1512; }
  .panel-keterangan[hidden] { display: none; }
  .keterangan-terbuka .leaflet-top { z-index: 1001; }
  /* Di HP, tombol peta disembunyikan selama popup terbuka supaya tidak menutupi isinya */
  @media (max-width: 600px) { .popup-terbuka .leaflet-control-container { display: none; } }
</style>
<div class="content">
  <div id="map" style="width: 100%; height: 100vh; min-height: 480px; color:black;"></div>
</div>

<script>
  // Layer Group untuk masing-masing data GeoJSON
  var umkmLayer = new L.LayerGroup();
  var batasPondokBetung = new L.LayerGroup();
  var batasKelurahan = new L.LayerGroup();
  var batasKecamatan = new L.LayerGroup();

  // Fokus peta ke Kelurahan Pondok Betung
  // Layer yang ditulis di "layers" langsung tampil, sisanya bisa dinyalakan dari kontrol layer
  var map = L.map('map', {
    center: [-6.2632, 106.7495],
    zoom: 15,
    zoomControl: false,
    layers: [batasPondokBetung, umkmLayer]
  });

  // 7.1 Basemap (Materi 11)
  var GoogleSatelliteHybrid = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
    maxZoom: 21,
    attribution: 'Map data &copy; Google'
  }).addTo(map);

  var Esri_NatGeoWorldMap = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/NatGeo_World_Map/MapServer/tile/{z}/{y}/{x}', {
    attribution: 'Tiles &copy; Esri &mdash; National Geographic, Esri, DeLorme, NAVTEQ, UNEP-WCMC, USGS, NASA, ESA, METI, NRCAN, GEBCO, NOAA, iPC',
    maxNativeZoom: 16,
    maxZoom: 21
  });

  var GoogleMaps = new L.TileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
    maxZoom: 21,
    opacity: 1.0,
    attribution: 'Map data &copy; Google'
  });

  var GoogleRoads = new L.TileLayer('https://mt1.google.com/vt/lyrs=h&x={x}&y={y}&z={z}', {
    maxZoom: 21,
    opacity: 1.0,
    attribution: 'Map data &copy; Google'
  });

  // Kontrol Layer (Grouped Layer Control)
  var baseLayers = {
    'Google Satellite Hybrid': GoogleSatelliteHybrid,
    'Esri NatGeo World Map': Esri_NatGeoWorldMap,
    'Google Maps': GoogleMaps,
    'Google Roads': GoogleRoads
  };

  var groupedOverlays = {
    "Peta Dasar": {
      'Batas Kelurahan Pondok Betung': batasPondokBetung,
      'Batas Kelurahan Tangsel': batasKelurahan,
      'Batas Kecamatan Tangsel': batasKecamatan
    },
    "Peta Khusus (UMKM)": {
      'UMKM Kuliner': umkmLayer
    }
  };

  L.control.groupedLayers(baseLayers, groupedOverlays).addTo(map);

  // Plugin Materi 9 (MiniMap, Geocoder, Locate, ZoomBar, Coordinates, Scale, Mata Angin)
  var osmUrl = 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}';
  var osmAttrib = 'Tiles &copy; Esri';
  var osm2 = new L.TileLayer(osmUrl, {minZoom: 0, maxZoom: 13, attribution: osmAttrib});
  var rect1 = {color: "#ff1100", weight: 3};
  var rect2 = {color: "#0000AA", weight: 1, opacity: 0, fillOpacity: 0};
  var miniMap = new L.Control.MiniMap(osm2, {
    toggleDisplay: true,
    position: "bottomright",
    aimingRectOptions: rect1,
    shadowRectOptions: rect2
  }).addTo(map);

  L.Control.geocoder({position: "topleft", collapsed: true}).addTo(map);

  var locateControl = L.control.locate({
    position: "topleft",
    drawCircle: true,
    follow: true,
    setView: true,
    keepCurrentZoomLevel: true,
    markerStyle: { weight: 1, opacity: 0.8, fillOpacity: 0.8 },
    circleStyle: { weight: 1, clickable: false },
    icon: "fa fa-location-arrow",
    metric: true,
    strings: {
      title: "Lokasi saya",
      popup: "Anda berada dalam radius {distance} {unit} dari titik ini",
      outsideMapBoundsMsg: "Lokasi Anda di luar batas peta"
    },
    locateOptions: {
      maxZoom: 18,
      watch: true,
      enableHighAccuracy: true,
      maximumAge: 10000,
      timeout: 10000
    }
  }).addTo(map);

  var zoom_bar = new L.Control.ZoomBar({position: 'topleft'}).addTo(map);

  L.control.coordinates({
    position: "bottomleft",
    decimals: 5,
    decimalSeperator: ",",
    labelTemplateLat: "Latitude: {y}",
    labelTemplateLng: "Longitude: {x}"
  }).addTo(map);

  L.control.scale({metric: true, position: "bottomleft"}).addTo(map);

  var north = L.control({position: "bottomleft"});
  north.onAdd = function(map) {
    var div = L.DomUtil.create("div", "info legend");
    div.innerHTML = '<img src="<?=base_url()?>assets/arah-mata-angin.png" style="width:130px; background:rgba(255,255,255,0.8); padding:6px; border-radius:50%; box-shadow:0 2px 6px rgba(0,0,0,0.25);">';
    return div;
  };
  north.addTo(map);

  map.on('popupopen popupclose', function(e) {
    $(map.getContainer()).toggleClass('popup-terbuka', e.type === 'popupopen');
  });

  // Teks dari tabel isian selalu di-escape sebelum masuk ke HTML
  function aman(teks) {
    return $('<i>').text(teks == null ? '' : teks).html().replace(/"/g, '&quot;');
  }

  function barisInfo(ikon, isi) {
    return '<li><i class="' + ikon + '" aria-hidden="true"></i><span>' +
      (isi || '<em>Belum ada data</em>') + '</span></li>';
  }

  // Contoh isian: "Senin-Kamis 10.00-21.00 | Jumat 13.00-21.30"
  function tulisJam(teks) {
    return teks.split('|').map(function(bagian) {
      var cocok = bagian.trim().match(/^([^0-9]*?)\s*(\d.*|tutup)$/i);
      return cocok ? '<b>' + aman(cocok[1]) + '</b> ' + aman(cocok[2]) : aman(bagian.trim());
    }).join('<br>');
  }

  // Popup titik UMKM: foto, skala, halal, harga, alamat, jam, layanan, telepon, rute
  function popupUmkm(feature, layer) {
    var p = feature.properties;
    var urlFoto = '<?=base_url()?>assets/foto_umkm/' + encodeURIComponent(p.foto);
    var titik = layer.getLatLng();
    var urlRute = 'https://www.google.com/maps/dir/?api=1&destination=' + titik.lat + ',' + titik.lng;
    var halal = /^halal$/i.test(p.status_halal);

    var keterangan = p.keterangan_lengkap || p.keterangan;
    var isi = L.DomUtil.create('div');
    isi.innerHTML =
      '<a href="' + urlFoto + '" target="_blank" rel="noopener" title="Buka foto ukuran penuh">' +
      '<img class="foto" src="' + urlFoto + '" alt="Foto ' + aman(p.nama_toko) + '"></a>' +
      '<div class="isi">' +
        '<div class="jenis">' + aman(p.jenis_usaha) + '</div>' +
        '<h3>' + aman(p.nama_toko) + '</h3>' +
        '<div class="label">' +
          '<span class="' + (p.skala_usaha ? 'skala' : 'kosong') + '">' + (aman(p.skala_usaha) || 'Skala belum diisi') + '</span>' +
          '<span class="' + (halal ? 'halal' : 'nonhalal') + '">' + aman(p.status_halal) + '</span>' +
          '<span class="' + (p.kisaran_harga ? 'harga' : 'kosong') + '">' + (aman(p.kisaran_harga) || 'Harga belum diisi') + '</span>' +
        '</div>' +
        '<ul>' +
          barisInfo('fas fa-map-marker-alt', aman(p.alamat)) +
          barisInfo('far fa-clock', p.jam_buka && tulisJam(p.jam_buka)) +
          barisInfo('fas fa-utensils', aman(p.layanan)) +
          barisInfo('fas fa-phone', p.no_telepon && '<a href="tel:' + aman(p.no_telepon.replace(/[^0-9+]/g, '')) + '">' + aman(p.no_telepon) + '</a>') +
        '</ul>' +
        (keterangan ? '<details><summary><i class="fas fa-info-circle" aria-hidden="true"></i>Keterangan' +
          '<i class="fas fa-chevron-down panah" aria-hidden="true"></i></summary>' +
          '<p>' + aman(keterangan) + '</p></details>' : '') +
        '<a class="rute" href="' + urlRute + '" target="_blank" rel="noopener"><i class="fas fa-location-arrow" aria-hidden="true"></i> Arahkan ke Google Maps</a>' +
      '</div>';
    layer.bindPopup(isi, { className: 'popup-umkm', minWidth: 290, maxWidth: 290, maxHeight: Math.max(300, map.getSize().y - 70) });

    // Tinggi popup berubah saat Keterangan dibuka atau ditutup, jadi posisinya dihitung ulang
    $(isi).find('details').on('toggle', function() {
      if (!layer.isPopupOpen()) return;
      layer.getPopup().update();
      if (this.open) this.scrollIntoView({ block: 'nearest' });
    });
    layer.bindTooltip(aman(p.nama_toko), { direction: 'top', offset: [0, -40] });
  }

  // Ikon marker dari file PNG di folder assets/
  var iconUmkm = L.icon({
    iconUrl: '<?=base_url()?>assets/marker_umkm.png',
    iconSize: [33, 42],
    iconAnchor: [16, 40],
    popupAnchor: [0, -38]
  });

  // Bahan popup wilayah studi, diisi setelah masing-masing data selesai dimuat
  var layerStudi, daftarUmkm, pendudukKelurahan = {};

  function perbaruiPopupWilayah() {
    if (!layerStudi) return;
    if (layerStudi.isPopupOpen()) layerStudi.getPopup().update();
    panelKeterangan.innerHTML = popupWilayah(layerStudi);
  }

  function barisWilayah(nama, isi) {
    return '<div><dt>' + nama + '</dt><dd>' + (isi || 'Belum ada data') + '</dd></div>';
  }

  // Contoh hasil: "18 kecil, 2 besar"
  function ringkasSkala(daftar) {
    var jumlah = {};
    daftar.forEach(function(f) {
      var skala = (f.properties.skala_usaha || 'belum diisi').toLowerCase();
      jumlah[skala] = (jumlah[skala] || 0) + 1;
    });
    return Object.keys(jumlah).map(function(skala) {
      return jumlah[skala] + ' ' + aman(skala);
    }).join(', ');
  }

  // Popup wilayah studi: keterangan kelurahan, arti simbol di peta, sumber data
  function popupWilayah(layer) {
    var p = layer.feature.properties;
    var penduduk = pendudukKelurahan[p.KDEPUM];
    return '<div class="kepala">' +
        '<h3>Kelurahan ' + aman(p.NAMOBJ) + '</h3>' +
        'Kecamatan ' + aman(p.WADMKC) + '<br>' + aman(p.WADMKK) + ', ' + aman(p.WADMPR) +
      '</div>' +
      '<div class="isi">' +
        '<h4>Keterangan</h4>' +
        '<dl>' +
          barisWilayah('Luas wilayah', angka(p.LUASWH) + ' ha') +
          barisWilayah('Penduduk', penduduk && angka(penduduk.total_penduduk) + ' jiwa') +
          barisWilayah('UMKM di peta', daftarUmkm && daftarUmkm.length + ' titik') +
          barisWilayah('Skala usaha', daftarUmkm && ringkasSkala(daftarUmkm)) +
        '</dl>' +
        '<h4>Simbol di peta</h4>' +
        '<ul>' +
          '<li><span class="garis"></span>Batas Kelurahan ' + aman(p.NAMOBJ) + '</li>' +
          '<li><img src="<?=base_url()?>assets/marker_umkm.png" alt="">Titik UMKM kuliner</li>' +
        '</ul>' +
        '<div class="sumber">Sumber batas: BIG, 2023.' +
          (penduduk ? '<br>Sumber penduduk: ' + aman(penduduk.sumber_penduduk) + ', ' + aman(penduduk.periode_penduduk) + '.' : '') +
        '</div>' +
      '</div>';
  }

  // Tombol Keterangan: klik untuk membuka, klik lagi untuk menutup
  var panelKeterangan, tombolKeterangan;

  function bukaKeterangan(buka) {
    if (buka) map.closePopup();
    panelKeterangan.hidden = !buka;
    tombolKeterangan.setAttribute('aria-expanded', buka);
    $(map.getContainer()).toggleClass('keterangan-terbuka', buka);
  }

  var kontrolKeterangan = L.control({position: 'topright'});
  kontrolKeterangan.onAdd = function() {
    var div = L.DomUtil.create('div', 'kontrol-keterangan');
    div.innerHTML = '<button type="button" aria-expanded="false" aria-controls="panelKeterangan">' +
      '<i class="fas fa-info-circle" aria-hidden="true"></i> Keterangan</button>' +
      '<div id="panelKeterangan" class="popup-wilayah panel-keterangan" hidden>' +
      '<div class="isi">Memuat data...</div></div>';
    tombolKeterangan = div.firstChild;
    panelKeterangan = div.lastChild;
    L.DomEvent.disableClickPropagation(div);
    L.DomEvent.disableScrollPropagation(div);
    L.DomEvent.on(tombolKeterangan, 'click', function() { bukaKeterangan(panelKeterangan.hidden); });
    return div;
  };
  kontrolKeterangan.addTo(map);
  map.on('popupopen', function() { bukaKeterangan(false); });

  // Data Titik UMKM (GeoJSON + isian assets/detail_umkm.csv)
  $.getJSON("<?=base_url()?>home/data", function(data) {
    L.geoJson(data, {
      pointToLayer: function(feature, latlng) {
        return L.marker(latlng, {icon: iconUmkm});
      },
      onEachFeature: popupUmkm
    }).addTo(umkmLayer);
    daftarUmkm = data.features;
    perbaruiPopupWilayah();
  });

  // Data Poligon 1: Batas Kelurahan Pondok Betung (wilayah studi)
  // Pane sendiri supaya selalu berada di atas batas kelurahan dan kecamatan lain
  map.createPane('paneStudi').style.zIndex = 450;
  $.getJSON("<?=base_url()?>assets/batas_kelurahan_pondok_betung.geojson", function(data) {
    L.geoJson(data, {
      pane: 'paneStudi',
      style: { color: "#ffe600", weight: 3, fillColor: "#fdbb84", fillOpacity: 0.2 },
      onEachFeature: function(feature, layer) {
        layerStudi = layer;
        perbaruiPopupWilayah();
        layer.bindPopup(popupWilayah, {
          className: 'popup-wilayah', minWidth: 290, maxWidth: 290, maxHeight: Math.max(300, map.getSize().y - 70)
        });
      }
    }).addTo(batasPondokBetung);
  });

  // Format angka gaya Indonesia, contoh 34.118 atau 211,6
  function angka(n) {
    return Number(n).toLocaleString('id-ID', { maximumFractionDigits: 1 });
  }

  function infoWilayah(p) {
    return "Luas: " + angka(p.luas_ha) + " ha<br>" +
      "Penduduk: " + angka(p.total_penduduk) + " jiwa (" + p.periode_penduduk + ")<br>" +
      "<small>Sumber penduduk: " + p.sumber_penduduk + "</small>";
  }

  var warnaKecamatan = {
    "Ciputat": "#fec44f",
    "Ciputat Timur": "#78c679",
    "Pamulang": "#756bb1",
    "Pondok Aren": "#fdbb84",
    "Serpong": "#3182bd",
    "Serpong Utara": "#c994c7",
    "Setu": "#c2e699"
  };

  // Data Poligon 2: Batas Kelurahan se-Tangerang Selatan
  $.getJSON("<?=base_url()?>assets/kelurahan_tangsel_lengkap.geojson", function(data) {
    L.geoJson(data, {
      style: function(feature) {
        return {
          color: "#ffffff",
          weight: 1.5,
          fillColor: warnaKecamatan[feature.properties.kecamatan] || "#f7f7f7",
          fillOpacity: 0.35
        };
      },
      onEachFeature: function(feature, layer) {
        var p = feature.properties;
        layer.bindPopup("<b>Kelurahan " + p.kelurahan + "</b><br>Kecamatan " + p.kecamatan + "<br>" + infoWilayah(p));
        pendudukKelurahan[p.kode_kel] = p;
      }
    }).addTo(batasKelurahan);
    perbaruiPopupWilayah();
  });

  // Data Poligon 3: Batas Kecamatan se-Tangerang Selatan
  $.getJSON("<?=base_url()?>assets/kecamatan_tangsel_lengkap.geojson", function(data) {
    L.geoJson(data, {
      style: function(feature) {
        return {
          color: "#ffffff",
          weight: 2.5,
          fillColor: warnaKecamatan[feature.properties.kecamatan] || "#f7f7f7",
          fillOpacity: 0.45
        };
      },
      onEachFeature: function(feature, layer) {
        var p = feature.properties;
        layer.bindPopup("<b>Kecamatan " + p.kecamatan + "</b><br>" + p.kota + ", " + p.provinsi + "<br>" + infoWilayah(p));
      }
    }).addTo(batasKecamatan);
  });
</script>
