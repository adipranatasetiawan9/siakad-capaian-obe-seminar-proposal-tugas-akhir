<?php
$uri = $_SERVER['REQUEST_URI'] ?? '';
function nav_aktif($path, $uri) {
    return strpos($uri, $path) !== false ? 'active' : '';
}
$user_login  = $_SESSION['user'];
$nama_tampil = $user_login['nama'];
$role_aktif  = $user_login['role'];
$home_url    = $role_aktif === 'mahasiswa' ? '/index.php' : ($role_aktif === 'admin' ? '/baak/periode_nilai.php' : '/dosen/index.php');
?>
<nav class="navbar navbar-dark navbar-simat sticky-top px-2 py-1">
    <div class="container-fluid px-1">
        <div class="d-flex align-items-center gap-2">
            <a class="navbar-brand fw-bold mb-0 fs-6" href="<?= $home_url ?>">
                <i class="bi bi-mortarboard-fill me-1"></i>SIAKAD | OBE-EWS
            </a>
            <button class="btn btn-outline-light btn-sm py-0 px-2" type="button" id="btnMenu">
                <i class="bi bi-list"></i> MENU
            </button>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-success d-none d-sm-inline">
                <i class="bi bi-calendar-check me-1"></i>Thn. Akademik: 2026/2027 Ganjil
            </span>
            <span class="text-white small d-none d-md-inline">
                <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($nama_tampil) ?>
            </span>
            <a href="/logout.php" class="btn btn-danger btn-sm py-0 px-2">
                <i class="bi bi-box-arrow-right"></i> Keluar
            </a>
        </div>
    </div>
</nav>

<div class="d-flex" id="wrapper">
    <div class="sidebar-simat d-none d-md-block" id="sidebarMenu">
        <?php if ($role_aktif === 'admin'): ?>
        <div class="sidebar-heading"><i class="bi bi-building-gear me-1"></i>Portal BAAK (SIMAT)</div>
        <a href="/baak/periode_nilai.php" class="<?= nav_aktif('/baak/periode_nilai.php', $uri) ?>"><i class="bi bi-shield-lock"></i>Periode Input Nilai</a>
        <?php endif; ?>

        <?php if ($role_aktif === 'mahasiswa'): ?>
        <div class="sidebar-heading"><i class="bi bi-person-badge me-1"></i>Portal Mahasiswa</div>
        <a href="/index.php" class="<?= ($uri === '/' || $uri === '/index.php') ? 'active' : '' ?>"><i class="bi bi-speedometer2"></i>Dashboard Mahasiswa</a>
        <a href="/mahasiswa/index.php" class="<?= nav_aktif('/mahasiswa/index.php', $uri) ?>"><i class="bi bi-person-vcard"></i>Profil Mahasiswa</a>
        <a href="/mahasiswa/jadwal.php" class="<?= nav_aktif('/mahasiswa/jadwal.php', $uri) ?>"><i class="bi bi-calendar3"></i>Jadwal &amp; Perkuliahan</a>
        <a href="/mahasiswa/presensi.php" class="<?= nav_aktif('/mahasiswa/presensi.php', $uri) ?>"><i class="bi bi-clipboard-check"></i>Absensi Mahasiswa</a>
        <a href="/mahasiswa/tugas.php" class="<?= nav_aktif('/mahasiswa/tugas.php', $uri) ?>"><i class="bi bi-journal-text"></i>Tugas Kuliah</a>
        <a href="/mahasiswa/capaian.php" class="<?= nav_aktif('/mahasiswa/capaian.php', $uri) ?>"><i class="bi bi-bullseye"></i>Capaian OBE</a>
        <?php endif; ?>

        <?php if ($role_aktif === 'dosen'): ?>
        <div class="sidebar-heading"><i class="bi bi-briefcase me-1"></i>Portal Dosen Pengampu</div>
        <a href="/dosen/index.php" class="<?= nav_aktif('/dosen/index.php', $uri) ?>"><i class="bi bi-grid-1x2"></i>Dashboard Dosen</a>
        <a href="/dosen/mahasiswa.php" class="<?= nav_aktif('/dosen/mahasiswa.php', $uri) ?>"><i class="bi bi-people"></i>Data Mahasiswa</a>
        <a href="/dosen/input_presensi.php" class="<?= nav_aktif('/dosen/input_presensi.php', $uri) ?>"><i class="bi bi-calendar-plus"></i>Absensi &amp; Ubah Kehadiran</a>
        <a href="/dosen/presensi.php" class="<?= nav_aktif('/dosen/presensi.php', $uri) ?>"><i class="bi bi-person-check"></i>Rekap Presensi (16 Pert.)</a>
        <a href="/dosen/input_tugas.php" class="<?= nav_aktif('/dosen/input_tugas.php', $uri) ?>"><i class="bi bi-pencil-square"></i>Input Tugas Mingguan</a>
        <a href="/dosen/tugas.php" class="<?= nav_aktif('/dosen/tugas.php', $uri) ?>"><i class="bi bi-list-check"></i>Monitoring Tugas</a>
        <a href="/dosen/input_nilai.php" class="<?= nav_aktif('/dosen/input_nilai.php', $uri) ?>"><i class="bi bi-calculator"></i>Input Nilai Semester</a>
        <a href="/dosen/format_penilaian.php" class="<?= nav_aktif('/dosen/format_penilaian.php', $uri) ?>"><i class="bi bi-sliders"></i>Format Penilaian</a>
        <a href="/dosen/cpmk.php" class="<?= nav_aktif('/dosen/cpmk.php', $uri) ?>"><i class="bi bi-diagram-3"></i>Pemetaan CPMK</a>
        <a href="/dosen/peringatan.php" class="<?= nav_aktif('/dosen/peringatan.php', $uri) ?>"><i class="bi bi-exclamation-triangle"></i>Peringatan Dini</a>
        <a href="/dosen/evaluasi.php" class="<?= nav_aktif('/dosen/evaluasi.php', $uri) ?>"><i class="bi bi-bar-chart-line"></i>Evaluasi SAW</a>
        <?php endif; ?>
    </div>

    <div class="flex-grow-1 p-3" id="pageContent">
