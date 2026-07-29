<?php
session_start();

if (!isset($_SESSION['admin_username'])) {
    header('Location: login.php');
    exit;
}

require_once '../db/config.php';
require_once '../db/queries.php';


/*
|--------------------------------------------------------------------------
| AMBIL ID DAN DATA
|--------------------------------------------------------------------------
*/
$id = isset($_GET['id'])
    ? (int)$_GET['id']
    : 0;

$data = $id
    ? get_kegiatan_by_id($id)
    : null;

$isEdit = $data !== null;


/*
|--------------------------------------------------------------------------
| DEFAULT UNTUK TAMBAH DATA BARU
|--------------------------------------------------------------------------
*/
if (!$isEdit) {
    $data = [
        'judul'          => '',
        'tag'            => 'Sosialisasi',
        'tag_warna'      => 'hijau',
        'jenis'          => 'artikel',
        'deskripsi'      => '',
        'gambar_utama'   => '',
        'galeri'         => '',
        'link_eksternal' => '',
        'urutan'         => 0,
    ];
}


/*
|--------------------------------------------------------------------------
| PASTIKAN NILAI NULL TIDAK MASUK KE HTML
|--------------------------------------------------------------------------
*/
$data['judul'] =
    $data['judul'] ?? '';

$data['tag'] =
    $data['tag'] ?? 'Sosialisasi';

$data['tag_warna'] =
    $data['tag_warna'] ?? 'hijau';

$data['jenis'] =
    $data['jenis'] ?? 'artikel';

$data['deskripsi'] =
    $data['deskripsi'] ?? '';

$data['gambar_utama'] =
    $data['gambar_utama'] ?? '';

$data['galeri'] =
    $data['galeri'] ?? '';

$data['link_eksternal'] =
    $data['link_eksternal'] ?? '';

$data['urutan'] =
    $data['urutan'] ?? 0;


$admin_title =
    $isEdit
        ? 'Edit Kegiatan'
        : 'Tambah Kegiatan';

include '../includes/admin_header.php';
?>


<style>

  :root {
    --kg-green: #17734a;
    --kg-green-dark: #0f4f33;
    --kg-green-light: #e8f5ee;
    --kg-border: #e2e5e2;
    --kg-text: #1c1f1e;
    --kg-muted: #8a938e;
  }

  .kg-wrap {
    max-width: 760px;
    margin: 0 auto;
    padding: 32px 24px 60px;
    font-family: 'Segoe UI', Arial, sans-serif;
    color: var(--kg-text);
  }

  .kg-crumb {
    font-size: 12.5px;
    color: var(--kg-muted);
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .kg-wrap h1 {
    font-size: 24px;
    font-weight: 800;
    margin: 0 0 4px;
    color: #10221a;
    letter-spacing: -0.3px;
  }

  .kg-subtitle {
    font-size: 13.5px;
    color: var(--kg-muted);
    margin: 0 0 24px;
  }

  .kg-form {
    background: #fff;
    border-radius: 16px;
    padding: 32px;
    box-shadow: 0 1px 2px rgba(16,34,26,0.04), 0 8px 24px rgba(16,34,26,0.06);
    border: 1px solid var(--kg-border);
  }

  .kg-section-title {
    font-size: 11.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: var(--kg-green);
    margin: 0 0 16px;
    padding-bottom: 10px;
    border-bottom: 1px solid var(--kg-border);
  }

  .kg-section-title:not(:first-child) {
    margin-top: 30px;
  }

  .kg-field {
    margin-bottom: 20px;
  }

  .kg-field:last-child {
    margin-bottom: 0;
  }

  .kg-field label {
    display: block;
    font-weight: 700;
    font-size: 13.5px;
    color: #2a2f2d;
    margin-bottom: 7px;
  }

  .kg-field .hint {
    font-weight: 400;
    color: var(--kg-muted);
    font-size: 12px;
    margin-left: 6px;
  }

  .kg-field input[type=text],
  .kg-field input[type=url],
  .kg-field input[type=number],
  .kg-field select,
  .kg-field textarea {
    width: 100%;
    padding: 11px 14px;
    border: 1.5px solid var(--kg-border);
    border-radius: 10px;
    font-size: 14px;
    font-family: inherit;
    color: var(--kg-text);
    background: #fbfcfb;
    box-sizing: border-box;
    transition: border-color .15s ease, box-shadow .15s ease, background .15s ease;
  }

  .kg-field input[type=text]::placeholder,
  .kg-field input[type=url]::placeholder,
  .kg-field textarea::placeholder {
    color: #b3bab6;
  }

  .kg-field input[type=text]:hover,
  .kg-field input[type=url]:hover,
  .kg-field input[type=number]:hover,
  .kg-field select:hover,
  .kg-field textarea:hover {
    border-color: #c7ceca;
  }

  .kg-field input[type=text]:focus,
  .kg-field input[type=url]:focus,
  .kg-field input[type=number]:focus,
  .kg-field select:focus,
  .kg-field textarea:focus {
    outline: none;
    border-color: var(--kg-green);
    background: #fff;
    box-shadow: 0 0 0 3.5px rgba(23,115,74,0.12);
  }

  .kg-field select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='9' viewBox='0 0 14 9'%3E%3Cpath d='M1 1L7 7L13 1' stroke='%23667069' stroke-width='1.8' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    padding-right: 38px;
    cursor: pointer;
  }

  .kg-field textarea {
    min-height: 140px;
    resize: vertical;
    line-height: 1.6;
  }

  .kg-row {
    display: flex;
    gap: 16px;
  }

  .kg-row > div {
    flex: 1;
    min-width: 0;
  }

  .kg-current-img {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 10px;
    padding: 8px;
    background: var(--kg-green-light);
    border-radius: 10px;
  }

  .kg-current-img img {
    width: 80px;
    height: 56px;
    object-fit: cover;
    border-radius: 7px;
    border: 1px solid rgba(23,115,74,0.15);
  }

  .kg-current-gallery {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    padding: 10px;
    background: var(--kg-green-light);
    border-radius: 10px 10px 0 0;
  }

  .kg-current-gallery img {
    width: 60px;
    height: 44px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid rgba(23,115,74,0.15);
  }

  .kg-gallery-note {
    font-size: 12px;
    color: var(--kg-muted);
    background: var(--kg-green-light);
    padding: 8px 10px;
    border-radius: 0 0 10px 10px;
    margin: 0 0 10px;
  }

  .kg-file {
    position: relative;
  }

  .kg-file input[type=file] {
    width: 100%;
    font-size: 13.5px;
    color: var(--kg-muted);
    padding: 14px;
    border: 1.5px dashed #c7d2cc;
    border-radius: 10px;
    background: #fbfcfb;
    box-sizing: border-box;
    cursor: pointer;
    transition: border-color .15s ease, background .15s ease;
  }

  .kg-file input[type=file]:hover {
    border-color: var(--kg-green);
    background: var(--kg-green-light);
  }

  .kg-file input[type=file]::file-selector-button {
    padding: 8px 16px;
    margin-right: 14px;
    border: none;
    border-radius: 7px;
    background: var(--kg-green);
    color: #fff;
    font-weight: 700;
    font-size: 13px;
    cursor: pointer;
    transition: background .15s ease;
  }

  .kg-file input[type=file]::file-selector-button:hover {
    background: var(--kg-green-dark);
  }

  .kg-submit-row {
    display: flex;
    gap: 12px;
    margin-top: 30px;
    padding-top: 22px;
    border-top: 1px solid var(--kg-border);
  }

  .kg-btn {
    padding: 12px 26px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 14px;
    border: none;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: background .15s ease, transform .1s ease, box-shadow .15s ease;
  }

  .kg-btn.primary {
    background: var(--kg-green);
    color: #fff;
    box-shadow: 0 2px 8px rgba(23,115,74,0.28);
  }

  .kg-btn.primary:hover {
    background: var(--kg-green-dark);
    box-shadow: 0 4px 12px rgba(23,115,74,0.35);
  }

  .kg-btn.primary:active {
    transform: translateY(1px);
  }

  .kg-btn.secondary {
    background: #f1f2f1;
    color: #4a504c;
  }

  .kg-btn.secondary:hover {
    background: #e6e8e6;
  }

  #jenisEksternalFields,
  #jenisArtikelFields {
    display: none;
  }

</style>


<div class="kg-wrap">

  <div class="kg-crumb">
    <a href="kegiatan-list.php" style="color:inherit; text-decoration:none;">Kegiatan</a>
    <span>/</span>
    <span><?php echo $isEdit ? 'Edit' : 'Tambah Baru'; ?></span>
  </div>

  <h1>
    <?php
    echo $isEdit
        ? 'Edit Kegiatan'
        : 'Tambah Kegiatan Baru';
    ?>
  </h1>

  <p class="kg-subtitle">
    <?php
    echo $isEdit
        ? 'Perbarui informasi kegiatan di bawah ini.'
        : 'Lengkapi detail kegiatan untuk ditampilkan di website.';
    ?>
  </p>


  <!--
  |--------------------------------------------------------------------------
  | FORM
  |--------------------------------------------------------------------------
  -->

  <form
    class="kg-form"
    action="./kegiatan-save.php"
    method="POST"
    enctype="multipart/form-data"
  >


    <?php if ($isEdit): ?>

      <input
        type="hidden"
        name="id"
        value="<?php echo (int)$id; ?>"
      >

    <?php endif; ?>


    <div class="kg-section-title">Informasi Utama</div>

    <!-- JUDUL -->

    <div class="kg-field">

      <label>
        Judul Kegiatan
      </label>

      <input
        type="text"
        name="judul"
        required
        value="<?php echo htmlspecialchars($data['judul'], ENT_QUOTES, 'UTF-8'); ?>"
        placeholder="Misal: Sosialisasi Sensus Ekonomi 2026"
      >

    </div>


    <!-- TAG DAN WARNA -->

    <div class="kg-row">

      <div class="kg-field">

        <label>
          Label / Tag
        </label>

        <input
          type="text"
          name="tag"
          required
          value="<?php echo htmlspecialchars($data['tag'], ENT_QUOTES, 'UTF-8'); ?>"
          placeholder="Misal: Sosialisasi"
        >

      </div>


      <div class="kg-field">

        <label>
          Warna Tag
        </label>

        <select name="tag_warna">

          <option
            value="hijau"
            <?php echo $data['tag_warna'] === 'hijau' ? 'selected' : ''; ?>
          >
            Hijau
          </option>

          <option
            value="emas"
            <?php echo $data['tag_warna'] === 'emas' ? 'selected' : ''; ?>
          >
            Emas
          </option>

          <option
            value="biru"
            <?php echo $data['tag_warna'] === 'biru' ? 'selected' : ''; ?>
          >
            Biru (dengan titik "live")
          </option>

        </select>

      </div>

    </div>


    <!-- JENIS KEGIATAN -->

    <div class="kg-field">

      <label>
        Tipe Kegiatan
      </label>

      <select
        name="jenis"
        id="jenisSelect"
      >

        <option
          value="artikel"
          <?php echo $data['jenis'] === 'artikel' ? 'selected' : ''; ?>
        >
          Artikel biasa (punya halaman detail di website ini)
        </option>

        <option
          value="eksternal"
          <?php echo $data['jenis'] === 'eksternal' ? 'selected' : ''; ?>
        >
          Link eksternal (klik langsung buka link luar, misal dashboard)
        </option>

      </select>

    </div>


    <!-- DESKRIPSI -->

    <div class="kg-field">

      <label>
        Deskripsi

        <span class="hint">
          Pisahkan paragraf dengan 1 baris kosong (Enter 2x)
        </span>

      </label>

      <textarea
        name="deskripsi"
        required
        placeholder="Tulis ringkasan kegiatan di sini..."
      ><?php echo htmlspecialchars($data['deskripsi'], ENT_QUOTES, 'UTF-8'); ?></textarea>

    </div>


    <!--
    |--------------------------------------------------------------------------
    | FIELD ARTIKEL
    |--------------------------------------------------------------------------
    -->

    <div id="jenisArtikelFields">

      <div class="kg-section-title">Media</div>


      <!-- GAMBAR UTAMA -->

      <div class="kg-field">

        <label>

          Gambar Utama

          <span class="hint">
            JPG/PNG, muncul di kartu listing &amp; halaman detail
          </span>

        </label>


        <?php if (!empty($data['gambar_utama'])): ?>

          <div class="kg-current-img">

            <img
              src="../assets/img/kegiatan/<?php echo htmlspecialchars($data['gambar_utama'], ENT_QUOTES, 'UTF-8'); ?>"
              alt=""
            >

            <span style="
              font-size:12.5px;
              color:#4a504c;
            ">
              Gambar saat ini.<br>
              Upload baru untuk mengganti.
            </span>

          </div>

        <?php endif; ?>


        <div class="kg-file">
          <input
            type="file"
            name="gambar_utama"
            accept="image/jpeg,image/png,image/webp"
          >
        </div>

      </div>


      <!-- GALERI -->

      <div class="kg-field">

        <label>

          Galeri Tambahan

          <span class="hint">
            Opsional, bisa pilih beberapa foto sekaligus
          </span>

        </label>


        <?php if (!empty($data['galeri'])): ?>

          <div class="kg-current-gallery">

            <?php
            foreach (
              explode(',', $data['galeri'])
              as $g
            ):

              $g = trim($g);

              if ($g === '') {
                continue;
              }
            ?>

              <img
                src="../assets/img/kegiatan/<?php echo htmlspecialchars($g, ENT_QUOTES, 'UTF-8'); ?>"
                alt=""
              >

            <?php endforeach; ?>

          </div>


          <div class="kg-gallery-note">

            Galeri saat ini.
            Upload baru akan MENAMBAH,
            bukan mengganti.

          </div>

        <?php endif; ?>


        <div class="kg-file">
          <input
            type="file"
            name="galeri[]"
            accept="image/jpeg,image/png,image/webp"
            multiple
          >
        </div>

      </div>

    </div>


    <!--
    |--------------------------------------------------------------------------
    | FIELD EKSTERNAL
    |--------------------------------------------------------------------------
    -->

    <div id="jenisEksternalFields">

      <div class="kg-section-title">Link Tujuan</div>

      <div class="kg-field">

        <label>
          Link Tujuan
        </label>


        <input
          type="url"
          name="link_eksternal"
          id="linkEksternal"
          value="<?php echo htmlspecialchars($data['link_eksternal'], ENT_QUOTES, 'UTF-8'); ?>"
          placeholder="https://..."
        >

      </div>

    </div>


    <!-- URUTAN -->

    <div class="kg-section-title">Pengaturan Tampilan</div>

    <div class="kg-field">

      <label>

        Urutan Tampil

        <span class="hint">
          Angka kecil tampil lebih dulu
        </span>

      </label>


      <input
        type="number"
        name="urutan"
        value="<?php echo (int)$data['urutan']; ?>"
      >

    </div>


    <!-- TOMBOL -->

    <div class="kg-submit-row">

      <button
        type="submit"
        class="kg-btn primary"
      >
        Simpan
      </button>


      <a
        href="kegiatan-list.php"
        class="kg-btn secondary"
      >
        Batal
      </a>

    </div>


  </form>

</div>


<script>

(function () {

  var select =
    document.getElementById('jenisSelect');

  var artikelFields =
    document.getElementById('jenisArtikelFields');

  var eksternalFields =
    document.getElementById('jenisEksternalFields');

  var linkEksternal =
    document.getElementById('linkEksternal');


  function toggle() {

    /*
    |--------------------------------------------------------------------------
    | JIKA EKSTERNAL
    |--------------------------------------------------------------------------
    */

    if (
      select.value === 'eksternal'
    ) {

      artikelFields.style.display =
        'none';

      eksternalFields.style.display =
        'block';


      /*
      | Aktifkan input link
      */

      linkEksternal.disabled =
        false;


      /*
      | Link wajib diisi
      */

      linkEksternal.required =
        true;


    } else {


      /*
      |--------------------------------------------------------------------------
      | JIKA ARTIKEL
      |--------------------------------------------------------------------------
      */

      artikelFields.style.display =
        'block';

      eksternalFields.style.display =
        'none';


      /*
      | Nonaktifkan input link
      |
      | Ini bagian PENTING.
      |
      | Browser tidak akan memvalidasi
      | input yang disabled.
      */

      linkEksternal.disabled =
        true;


      linkEksternal.required =
        false;


      /*
      | Kosongkan link supaya tidak
      | ikut tersimpan sebagai link eksternal
      */

      linkEksternal.value =
        '';

    }

  }


  /*
  |--------------------------------------------------------------------------
  | JALANKAN SAAT HALAMAN DIBUKA
  |--------------------------------------------------------------------------
  */

  select.addEventListener(
    'change',
    toggle
  );


  toggle();

})();

</script>


<?php
include '../includes/admin_footer.php';
?>