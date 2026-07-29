<?php
/**
 * peta-tematik.php
 * Menampilkan peta tematik sanitasi Kelurahan Ciptomulyo.
 *
 * Rekap sanitasi & titik lokasi diambil LANGSUNG dari database (tabel
 * survei_rt & drainase_rusak_titik) setiap halaman dibuka — jadi begitu
 * ada data baru ditambahkan lewat panel admin (/admin), peta ini otomatis
 * ter-update tanpa perlu ubah kode atau timpa file apa pun.
 *
 * Batas wilayah RW (geometri poligon) tetap dari file statis
 * data/rw_boundaries.geojson, karena garis batas administratif jarang
 * berubah — hanya kondisi sanitasinya yang dinamis dari database.
 */

require_once 'db/queries.php';

$page_title  = "Peta Tematik Sanitasi";
$active_menu = "peta";

// ---- Ambil rekap sanitasi & titik lokasi dari database ----
$rekap       = get_rekap_per_rw();
$tpsPoints   = get_tps_points();
$rusakPoints = get_rusak_points();

$rekapByRw = [];
foreach ($rekap as $r) { $rekapByRw[$r['rw']] = $r; }

// ---- Gabungkan rekap ke properti geojson batas wilayah ----
$boundaryPath = __DIR__ . '/data/rw_boundaries.geojson';
$geojson = json_decode(file_get_contents($boundaryPath), true);
foreach ($geojson['features'] as &$feature) {
    $rwStr = $feature['properties']['rw'] ?? '';
    $rwNum = (int) preg_replace('/\D/', '', $rwStr);
    $feature['properties']['rw_num'] = $rwNum;
    $feature['properties']['sanitasi'] = $rekapByRw[$rwNum] ?? null;
}
unset($feature);

$geojson_data = json_encode($geojson);
$tps_data     = json_encode($tpsPoints);
$rusak_data   = json_encode($rusakPoints);

include 'includes/header.php';
?>

<div class="stats-bar" id="stats-bar">
  <div class="stat-card">
    <div class="stat-value" data-target="0" id="stat-rw">0</div>
    <div class="stat-label">Total RW</div>
  </div>
  <div class="stat-card">
    <div class="stat-value" data-target="0" id="stat-rt">0</div>
    <div class="stat-label">RT Disurvei</div>
  </div>
  <div class="stat-card">
    <div class="stat-value" data-target="0" id="stat-tps">0</div>
    <div class="stat-label">Titik TPS/TPA</div>
  </div>
  <div class="stat-card">
    <div class="stat-value" data-target="0" id="stat-rusak">0</div>
    <div class="stat-label">Titik Drainase Rusak</div>
  </div>
</div>

<div id="map">
  <button class="panel-toggle" id="panelToggle" type="button">☰ Filter Peta</button>
  <div class="panel" id="mapPanel">
    <h3>Peta Tematik Sanitasi</h3>
    <p class="sub">Kel. Ciptomulyo, Kec. Sukun, Kota Malang</p>

    <label>Warna wilayah (choropleth):</label>
    <select id="indicator">
      <option value="genangan">% RT dengan Genangan Air</option>
      <option value="tersumbat">% Drainase Sering Tersumbat</option>
      <option value="rusak_berat">% Drainase Rusak Berat</option>
      <option value="limbah_lingkungan">% Limbah Tinja Langsung ke Lingkungan</option>
      <option value="limbah_septic">% Limbah Tinja ke Septic Tank</option>
      <option value="jamban">% RT Punya Jamban Komunal</option>
      <option value="tps_tpa">% RT Punya TPS/TPA</option>
    </select>

    <label>Lompat ke wilayah:</label>
    <select id="jump-rw">
      <option value="">— Pilih RW —</option>
    </select>

    <label>Tampilkan titik lokasi:</label>
    <div class="layer-toggle">
      <input type="checkbox" id="toggle-tps" checked>
      <span class="swatch-dot" style="background:#2980b9;"></span> TPS/TPA
    </div>
    <div class="layer-toggle">
      <input type="checkbox" id="toggle-rusak" checked>
      <span class="swatch-dot" style="background:#8e44ad;"></span> Drainase rusak berat
    </div>
    <p style="font-size:10.5px;color:#999;margin:8px 0 0;line-height:1.4;">
      Titik dengan koordinat GPS di luar batas kelurahan otomatis disaring dan tidak ditampilkan.
    </p>
  </div>

  <div class="legend" id="legend"></div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/leaflet.markercluster.js"></script>
<script>
// Data disuntik langsung dari PHP (dibaca dari /data/*.json saat halaman diminta)
const geodataRaw     = <?php echo $geojson_data; ?>;
const tpsPointsRaw   = <?php echo $tps_data; ?>;
const rusakPointsRaw = <?php echo $rusak_data; ?>;

// ---- Filter titik yang berada di luar bounding box wilayah (jaga-jaga jika data belum bersih) ----
function computeBounds(geojson) {
  let minx=Infinity, miny=Infinity, maxx=-Infinity, maxy=-Infinity;
  function walk(coords) {
    if (typeof coords[0] === 'number') {
      const [x, y] = coords;
      if (x < minx) minx = x; if (x > maxx) maxx = x;
      if (y < miny) miny = y; if (y > maxy) maxy = y;
    } else {
      coords.forEach(walk);
    }
  }
  geojson.features.forEach(f => walk(f.geometry.coordinates));
  return { minx, miny, maxx, maxy };
}
const bounds = computeBounds(geodataRaw);
const PAD = 0.001;
function inBounds(p) {
  return p.lon >= bounds.minx - PAD && p.lon <= bounds.maxx + PAD &&
         p.lat >= bounds.miny - PAD && p.lat <= bounds.maxy + PAD;
}
const geodata     = geodataRaw;
const tpsPoints    = tpsPointsRaw.filter(inBounds);
const rusakPoints  = rusakPointsRaw.filter(inBounds);

const indicatorMeta = {
  genangan:          { label: '% RT dengan Genangan Air',              goodLow: true },
  tersumbat:         { label: '% Drainase Sering Tersumbat',            goodLow: true },
  rusak_berat:       { label: '% Drainase Rusak Berat',                 goodLow: true },
  limbah_lingkungan: { label: '% Limbah Tinja Langsung ke Lingkungan',  goodLow: true },
  limbah_septic:     { label: '% Limbah Tinja ke Septic Tank',          goodLow: false },
  jamban:            { label: '% RT Punya Jamban Komunal',              goodLow: false },
  tps_tpa:           { label: '% RT Punya TPS/TPA',                     goodLow: false },
};

const rampBad  = ['#f1faee', '#ffd6a5', '#ff9f68', '#f4623a', '#c1121f'];
const rampGood = ['#fbeee6', '#ffe3b3', '#c9e4ca', '#87bba2', '#2d6a4f'];

function getColor(value, goodLow) {
  const ramp = goodLow ? rampBad : rampGood;
  if (value === null || value === undefined || isNaN(value)) return '#cccccc';
  if (value === 0) return ramp[0];
  if (value <= 20) return ramp[1];
  if (value <= 40) return ramp[2];
  if (value <= 60) return ramp[3];
  return ramp[4];
}

// ===== Kartu ringkasan statistik (animasi angka naik) =====
function animateCount(el, target, duration = 900) {
  const start = 0;
  const startTime = performance.now();
  function tick(now) {
    const progress = Math.min((now - startTime) / duration, 1);
    const eased = 1 - Math.pow(1 - progress, 3);
    el.textContent = Math.round(start + (target - start) * eased);
    if (progress < 1) requestAnimationFrame(tick);
  }
  requestAnimationFrame(tick);
}
const totalRT = geodata.features.reduce((sum, f) => sum + (f.properties.sanitasi?.jumlah_rt || 0), 0);
animateCount(document.getElementById('stat-rw'), geodata.features.length);
animateCount(document.getElementById('stat-rt'), totalRT);
animateCount(document.getElementById('stat-tps'), tpsPoints.length);
animateCount(document.getElementById('stat-rusak'), rusakPoints.length);

// ===== Peta =====
const map = L.map('map', { zoomControl: false });
L.control.zoom({ position: 'topright' }).addTo(map);

// ===== Basemap: Satelit / Jalan / Hybrid (switcher kayak Google Maps) =====
// Catatan: pakai tile Google (mt0-mt3.google.com) — lebih stabil/reliable
// dibanding layanan gratis Esri yang sering diblokir sebagian jaringan/ISP.
const gSub = ['0','1','2','3'];
const satelliteLayer = L.tileLayer('https://mt{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
  subdomains: gSub, maxZoom: 20, attribution: '&copy; Google'
});
const hybridLayer = L.tileLayer('https://mt{s}.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
  subdomains: gSub, maxZoom: 20, attribution: '&copy; Google'
});
const streetLayer = L.tileLayer('https://mt{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
  subdomains: gSub, maxZoom: 20, attribution: '&copy; Google'
});

const baseMaps = {
  "Hybrid (Satelit + Jalan)": hybridLayer,
  "Satelit": satelliteLayer,
  "Jalan": streetLayer
};
L.control.layers(baseMaps, null, { position: 'bottomright', collapsed: false }).addTo(map);

hybridLayer.addTo(map); // default tampilan

let currentIndicator = 'genangan';
let geojsonLayer;
let labelLayer = L.layerGroup().addTo(map);
let rwLayerById = {};

function styleFeature(feature) {
  const s = feature.properties.sanitasi || {};
  const meta = indicatorMeta[currentIndicator];
  const val = s[currentIndicator];
  return { color: '#ffffff', weight: 2, fillColor: getColor(val, meta.goodLow), fillOpacity: 0.55 };
}

function popupContent(feature) {
  const p = feature.properties;
  const s = p.sanitasi || {};
  function bar(label, val, goodLow) {
    const v = (val === null || val === undefined) ? 0 : val;
    const color = getColor(v, goodLow);
    return `<div class="popup-bar-row">
      <div class="popup-bar-label">${label}</div>
      <div class="popup-bar-track"><div class="popup-bar-fill" style="width:${v}%;background:${color};"></div></div>
      <div class="popup-bar-val">${val ?? '-'}%</div>
    </div>`;
  }
  return `<h4>${p.rw} — ${s.jumlah_rt ?? '-'} RT disurvei</h4>
    ${bar('Genangan air', s.genangan, true)}
    ${bar('Drainase tersumbat', s.tersumbat, true)}
    ${bar('Drainase rusak berat', s.rusak_berat, true)}
    <div class="popup-section-title">Pengelolaan limbah tinja</div>
    ${bar('→ Septic tank', s.limbah_septic, false)}
    ${bar('→ Sebagian septic tank', s.limbah_sebagian, true)}
    ${bar('→ Langsung ke lingkungan', s.limbah_lingkungan, true)}
    <div class="popup-section-title">Fasilitas</div>
    ${bar('Jamban komunal ada', s.jamban, false)}
    ${bar('TPS/TPA ada', s.tps_tpa, false)}`;
}

function renderLabels() {
  labelLayer.clearLayers();
  geodata.features.forEach(feature => {
    const layer = L.geoJSON(feature);
    const center = layer.getBounds().getCenter();
    const s = feature.properties.sanitasi || {};
    const val = s[currentIndicator];
    const marker = L.marker(center, {
      icon: L.divIcon({ className: 'rw-label', html: `${feature.properties.rw}<br>${val ?? '-'}%`, iconSize: [64, 30] }),
      interactive: false
    });
    labelLayer.addLayer(marker);
  });
}

function renderLegend() {
  const meta = indicatorMeta[currentIndicator];
  const ramp = meta.goodLow ? rampBad : rampGood;
  const labels = ['0%', '1–20%', '21–40%', '41–60%', '61–100%'];
  let html = `<b>${meta.label}</b>`;
  ramp.forEach((c, i) => { html += `<div class="legend-row"><div class="legend-swatch" style="background:${c}"></div>${labels[i]}</div>`; });
  document.getElementById('legend').innerHTML = html;
}

function drawChoropleth() {
  if (geojsonLayer) map.removeLayer(geojsonLayer);
  rwLayerById = {};
  geojsonLayer = L.geoJSON(geodata, {
    style: styleFeature,
    onEachFeature: function (feature, layer) {
      layer.bindPopup(popupContent(feature));
      layer.on({
        mouseover: e => { e.target.setStyle({ weight: 3.5, fillOpacity: 0.8 }); e.target.bringToFront(); },
        mouseout: e => geojsonLayer.resetStyle(e.target),
        click: e => map.flyToBounds(e.target.getBounds(), { padding: [60, 60], duration: 0.6 })
      });
      rwLayerById[feature.properties.rw_num] = layer;
    }
  }).addTo(map);
  renderLabels();
  renderLegend();
}

// ===== Dropdown "Lompat ke wilayah" =====
const jumpSelect = document.getElementById('jump-rw');
geodata.features
  .slice()
  .sort((a, b) => a.properties.rw_num - b.properties.rw_num)
  .forEach(f => {
    const opt = document.createElement('option');
    opt.value = f.properties.rw_num;
    opt.textContent = f.properties.rw;
    jumpSelect.appendChild(opt);
  });
jumpSelect.addEventListener('change', e => {
  const rwNum = e.target.value;
  if (!rwNum || !rwLayerById[rwNum]) return;
  const layer = rwLayerById[rwNum];
  map.flyToBounds(layer.getBounds(), { padding: [60, 60], duration: 0.7 });
  setTimeout(() => layer.openPopup(), 700);
});

const tpsIcon = L.divIcon({ className: '', html: `<div style="background:#2980b9;width:14px;height:14px;border-radius:50%;border:2px solid #fff;box-shadow:0 1px 4px rgba(0,0,0,0.4);"></div>`, iconSize: [14,14] });
const rusakIcon = L.divIcon({ className: '', html: `<div style="background:#8e44ad;width:14px;height:14px;border-radius:50%;border:2px solid #fff;box-shadow:0 1px 4px rgba(0,0,0,0.4);"></div>`, iconSize: [14,14] });

const tpsCluster = L.markerClusterGroup({
  iconCreateFunction: cluster => L.divIcon({
    html: `<div class="cluster-tps" style="width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;"><div style="width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;">${cluster.getChildCount()}</div></div>`,
    className: '', iconSize: [40,40]
  })
});
tpsPoints.forEach(p => {
  const m = L.marker([p.lat, p.lon], { icon: tpsIcon });
  m.bindPopup(`<b>TPS/TPA</b><br>RW ${p.rw} · RT ${p.rt}`);
  tpsCluster.addLayer(m);
});

const rusakCluster = L.markerClusterGroup({
  iconCreateFunction: cluster => L.divIcon({
    html: `<div class="cluster-rusak" style="width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;"><div style="width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;">${cluster.getChildCount()}</div></div>`,
    className: '', iconSize: [40,40]
  })
});

rusakPoints.forEach(p => {
    const m = L.marker([p.lat, p.lon], { icon: rusakIcon });

    let fotoHtml = "";

    if (p.dokumentasi && p.dokumentasi.trim() !== "") {
        fotoHtml = `
            <br>
            <img src="${p.dokumentasi}"
                 style="width:220px;max-width:100%;margin-top:8px;border-radius:8px;">
        `;
    } else {
        fotoHtml = `
            <br>
            <div style="
                margin-top:8px;
                padding:8px;
                background:#f5f5f5;
                border:1px solid #ddd;
                border-radius:6px;
                text-align:center;
                color:#666;
                font-size:13px;
            ">
                📷 Belum ada dokumentasi foto
            </div>
        `;
    }

    m.bindPopup(`
        <b>Titik Drainase Rusak Berat</b><br>
        RW ${p.rw} · RT ${p.rt} (titik ${p.titik})
        ${fotoHtml}
    `);

    rusakCluster.addLayer(m);
});

map.addLayer(tpsCluster);
map.addLayer(rusakCluster);

document.getElementById('toggle-tps').addEventListener('change', e => {
  if (e.target.checked) map.addLayer(tpsCluster); else map.removeLayer(tpsCluster);
});
document.getElementById('toggle-rusak').addEventListener('change', e => {
  if (e.target.checked) map.addLayer(rusakCluster); else map.removeLayer(rusakCluster);
});
document.getElementById('indicator').addEventListener('change', (e) => {
  currentIndicator = e.target.value;
  drawChoropleth();
});

drawChoropleth();
map.fitBounds(L.geoJSON(geodata).getBounds(), { padding: [40, 40] });

// ===== Toggle panel filter di layar HP (biar peta tidak ketutupan panel) =====
(function () {
  var toggleBtn = document.getElementById('panelToggle');
  var panel = document.getElementById('mapPanel');
  if (!toggleBtn || !panel) return;
  toggleBtn.addEventListener('click', function () {
    var isOpen = panel.classList.toggle('open');
    toggleBtn.textContent = isOpen ? '✕ Tutup' : '☰ Filter Peta';
  });
})();
</script>

<?php include 'includes/footer.php'; ?>