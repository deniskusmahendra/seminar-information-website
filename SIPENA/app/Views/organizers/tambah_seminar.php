<?php
// Ambil base URL sama folder aset biar path gambar & CSS aman
$baseUrl = APP_URL;
$assetUrl = ASSET_URL;

// Ambil data panitia dari session buat nama di topbar
$user = isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : null;
$namaPanitia = ($user && !empty($user['nama'])) ? $user['nama'] : 'Panitia';

// Data seminar dari controller: kosong pas tambah, terisi pas edit / gagal validasi
$seminarData = isset($seminar) && is_array($seminar) ? $seminar : array();
$isEdit = !empty($seminarData['id_seminar']);

// Ambil pesan error/sukses dari session (sekali tampil abis itu di-unset)
$pesanError = '';
if (!empty($_SESSION['error'])) {
    $pesanError = $_SESSION['error'];
    unset($_SESSION['error']);
}

$pesanSukses = '';
if (!empty($_SESSION['success'])) {
    $pesanSukses = $_SESSION['success'];
    unset($_SESSION['success']);
}

// Helper kecil buat ngambil nilai field dengan aman
$nilai = static function (array $data, string $key): string {
    return isset($data[$key]) ? (string) $data[$key] : '';
};

$statusTerpilih = $nilai($seminarData, 'status');
if (!in_array($statusTerpilih, array('Aktif', 'Selesai'), true)) {
    $statusTerpilih = 'Aktif';
}

// Teks & aksi form beda antara mode tambah dan edit
$judulHalaman = $isEdit ? 'Edit Seminar' : 'Tambah Seminar';
$subjudulHalaman = $isEdit
    ? 'Perbarui informasi seminar yang Anda selenggarakan.'
    : 'Lengkapi informasi seminar yang akan Anda selenggarakan.';
$formAction = $isEdit ? 'update_seminar' : 'store_seminar';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($judulHalaman) ?> - SIPENA</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Bevan&family=Mulish:wght@400;600;700&display=swap"
    rel="stylesheet"
  />

  <!-- CSS dasar sidebar/topbar, lalu CSS khusus form seminar -->
  <link rel="stylesheet" href="<?= $assetUrl ?>/css/dashboard_panitia.css" />
  <link rel="stylesheet" href="<?= $assetUrl ?>/css/tambah_seminar.css" />
</head>
<body class="collapsed">

  <!-- Sidebar navigasi kiri -->
  <aside class="sidebar" id="sidebar" aria-label="Navigasi utama">
    <div class="sidebar-header">
      <a href="<?= $baseUrl ?>?page=dashboard" aria-label="Dashboard SIPENA">
        <img src="<?= $assetUrl ?>/assets/logo.png" alt="Logo SIPENA" class="logo logo-sidebar" />
      </a>
      <button type="button" class="btn-close" id="btnClose" aria-label="Tutup menu">&times;</button>
    </div>

    <nav class="menu">
      <a href="<?= $baseUrl ?>?page=dashboard" class="menu-item">
        <img src="<?= $assetUrl ?>/assets/dashboard.png" alt="" aria-hidden="true" />
        <span>Dashboard</span>
      </a>

      <a href="<?= $baseUrl ?>?page=kelola_seminar" class="menu-item active">
        <img src="<?= $assetUrl ?>/assets/kelolaSeminar.png" alt="" aria-hidden="true" />
        <span>Kelola Seminar</span>
      </a>

      <a href="<?= $baseUrl ?>?page=data_peserta" class="menu-item">
        <img src="<?= $assetUrl ?>/assets/dataPeserta.png" alt="" aria-hidden="true" />
        <span>Data Peserta</span>
      </a>

      <a href="<?= $baseUrl ?>?page=kelola_pendaftaran" class="menu-item">
        <img src="<?= $assetUrl ?>/assets/logoDaftar.png" alt="" aria-hidden="true" />
        <span>Pendaftaran</span>
      </a>

      <a href="<?= $baseUrl ?>?page=profile" class="menu-item">
        <img src="<?= $assetUrl ?>/assets/user-white.png" alt="" aria-hidden="true" />
        <span>Profil Saya</span>
      </a>
    </nav>

    <a href="<?= $baseUrl ?>?page=logout" class="menu-item menu-exit">
      <img src="<?= $assetUrl ?>/assets/exit.png" alt="" aria-hidden="true" />
      <span>Keluar</span>
    </a>
  </aside>

  <!-- Konten utama bagian kanan -->
  <div class="main" id="main">

    <!-- Topbar burger menu + dropdown profil -->
    <header class="topbar">
      <div class="topbar-left">
        <button type="button" class="btn-burger" id="btnBurger" aria-label="Buka menu" aria-expanded="false">
          <span></span><span></span><span></span>
        </button>
        <a href="<?= $baseUrl ?>?page=dashboard" aria-label="Dashboard SIPENA">
          <img src="<?= $assetUrl ?>/assets/logo.png" alt="Logo SIPENA" class="logo logo-topbar" />
        </a>
      </div>

      <!-- Profil + dropdown -->
      <div class="profile" id="profile">
        <button type="button" class="profile-btn" id="profileBtn" aria-haspopup="true" aria-expanded="false">
          <img src="<?= $assetUrl ?>/assets/profile-icon.jpeg" alt="" class="profile-icon" />
          <span class="profile-name"><?= htmlspecialchars($namaPanitia) ?></span>
          <img src="<?= $assetUrl ?>/assets/dropDown.png" alt="" class="chevron" />
        </button>

        <ul class="dropdown" id="dropdown">
          <li><a href="<?= $baseUrl ?>?page=profile">Profil Panitia (<?= htmlspecialchars($namaPanitia) ?>)</a></li>
          <li class="divider"></li>
          <li><a href="<?= $baseUrl ?>?page=logout" class="danger">Keluar</a></li>
        </ul>
      </div>
    </header>

    <!-- Isi utama halaman tambah/edit seminar -->
    <main class="content">
      <section class="page-header">
        <h1><?= htmlspecialchars($judulHalaman) ?></h1>
        <p class="subtitle"><?= htmlspecialchars($subjudulHalaman) ?></p>
      </section>

      <!-- Notif error/sukses abis submit form -->
      <?php if ($pesanError !== ''): ?>
        <div class="alert alert-error"><?= htmlspecialchars($pesanError) ?></div>
      <?php endif; ?>

      <?php if ($pesanSukses !== ''): ?>
        <div class="alert alert-success"><?= htmlspecialchars($pesanSukses) ?></div>
      <?php endif; ?>

      <!-- Form seminar: action beda buat tambah (store) sama edit (update) -->
      <form action="<?= $baseUrl ?>" method="POST" class="seminar-form">
        <input type="hidden" name="action" value="<?= $formAction ?>" />

        <?php if ($isEdit): ?>
          <input type="hidden" name="id_seminar" value="<?= (int) $seminarData['id_seminar'] ?>" />
        <?php endif; ?>

        <div class="field full">
          <label for="nama_seminar">Nama Seminar</label>
          <input
            type="text"
            id="nama_seminar"
            name="nama_seminar"
            value="<?= htmlspecialchars($nilai($seminarData, 'nama_seminar')) ?>"
            placeholder="Contoh: Seminar Inovasi Digital dalam Pelayanan Publik"
            maxlength="200"
            required
          />
        </div>

        <div class="field full">
          <label for="deskripsi">Deskripsi</label>
          <textarea
            id="deskripsi"
            name="deskripsi"
            placeholder="Jelaskan tema, tujuan, dan pembicara seminar..."
            required
          ><?= htmlspecialchars($nilai($seminarData, 'deskripsi')) ?></textarea>
        </div>

        <div class="field">
          <label for="tanggal">Tanggal</label>
          <input
            type="date"
            id="tanggal"
            name="tanggal"
            value="<?= htmlspecialchars($nilai($seminarData, 'tanggal')) ?>"
            required
          />
        </div>

        <div class="field">
          <label for="waktu">Waktu</label>
          <input
            type="text"
            id="waktu"
            name="waktu"
            value="<?= htmlspecialchars($nilai($seminarData, 'waktu')) ?>"
            placeholder="Contoh: 08.00 - 12.00 WIB"
            maxlength="50"
            required
          />
        </div>

        <div class="field">
          <label for="lokasi">Lokasi</label>
          <input
            type="text"
            id="lokasi"
            name="lokasi"
            value="<?= htmlspecialchars($nilai($seminarData, 'lokasi')) ?>"
            placeholder="Contoh: Aula Kampus A UNJ"
            maxlength="150"
            required
          />
        </div>

        <div class="field">
          <label for="kuota">Kuota Peserta</label>
          <input
            type="number"
            id="kuota"
            name="kuota"
            value="<?= htmlspecialchars($nilai($seminarData, 'kuota')) ?>"
            placeholder="Contoh: 100"
            min="1"
            step="1"
            required
          />
        </div>

        <div class="field full">
          <label for="status">Status</label>
          <select id="status" name="status" required>
            <option value="Aktif" <?= $statusTerpilih === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
            <option value="Selesai" <?= $statusTerpilih === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
          </select>
        </div>

        <div class="form-actions">
          <a href="<?= $baseUrl ?>?page=kelola_seminar" class="button button-cancel">Batal</a>
          <button type="submit" class="button button-primary">
            <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Seminar' ?>
          </button>
        </div>
      </form>
    </main>
  </div>

  <script>
    // Buka-tutup sidebar pas tombol burger/close diklik atau pas pencet Esc
    const body = document.body;
    const btnBurger = document.getElementById('btnBurger');
    const btnClose = document.getElementById('btnClose');

    function setSidebarState(isOpen) {
      body.classList.toggle('collapsed', !isOpen);
      btnBurger.setAttribute('aria-expanded', isOpen);
    }

    btnBurger.addEventListener('click', (e) => {
      e.stopPropagation();
      setSidebarState(body.classList.contains('collapsed'));
    });

    btnClose.addEventListener('click', () => setSidebarState(false));

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !body.classList.contains('collapsed')) {
        setSidebarState(false);
      }
    });

    // Buka-tutup dropdown profil, terus nutup sendiri kalo klik di luar
    const profile = document.getElementById('profile');
    const profileBtn = document.getElementById('profileBtn');

    profileBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      const open = profile.classList.toggle('open');
      profileBtn.setAttribute('aria-expanded', open);
    });

    document.addEventListener('click', (e) => {
      if (!profile.contains(e.target)) {
        profile.classList.remove('open');
        profileBtn.setAttribute('aria-expanded', 'false');
      }
    });
  </script>
</body>
</html>
