<?php
$page_title = 'Dashboard | Sistem Informasi Perkuliahan';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
require_once __DIR__ . '/includes/database.php';

$stmt = $pdo->prepare("SELECT id_mahasiswa FROM mahasiswa WHERE npm = ? LIMIT 1");
$stmt->execute(["2023020100100"]);
$id_mahasiswa = $stmt->fetchColumn();

$total_matkul = $pdo->query("SELECT COUNT(*) FROM matakuliah")->fetchColumn();

$stmt = $pdo->prepare("SELECT ROUND((SUM(status='Hadir') / COUNT(*)) * 100, 1) FROM presensi WHERE id_mahasiswa = ?");
$stmt->execute([$id_mahasiswa]);
$presensi = $stmt->fetchColumn() ?? 0;

$stmt = $pdo->prepare("SELECT COUNT(*) FROM tugas WHERE id_mahasiswa = ?");
$stmt->execute([$id_mahasiswa]);
$total_tugas = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT ROUND(AVG(nilai), 1) FROM tugas WHERE id_mahasiswa = ?");
$stmt->execute([$id_mahasiswa]);
$avg_tugas = $stmt->fetchColumn() ?? 0;

$stmt = $pdo->prepare("SELECT ROUND(AVG(nilai_capaian), 1) FROM capaian_obe WHERE id_mahasiswa = ?");
$stmt->execute([$id_mahasiswa]);
$avg_obe = $stmt->fetchColumn() ?? 0;

$stmt = $pdo->prepare("
    SELECT t.nama_tugas, t.nilai, mk.nama_matkul
    FROM tugas t
    JOIN matakuliah mk ON mk.id_matkul = t.id_matkul
    WHERE t.id_mahasiswa = ?
    ORDER BY t.id_tugas DESC
    LIMIT 5
");
$stmt->execute([$id_mahasiswa]);
$aktivitas_terbaru = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Dashboard Perkuliahan</h4>
        <small class="text-muted">Ringkasan aktivitas akademik Semester Ganjil 2026/2027</small>
    </div>
    <span class="badge bg-primary">Mahasiswa</span>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Total Mata Kuliah</div>
                <div class="fs-4 fw-bold"><?= $total_matkul ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Persentase Presensi</div>
                <div class="fs-4 fw-bold text-primary"><?= $presensi ?>%</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Total Tugas</div>
                <div class="fs-4 fw-bold"><?= $total_tugas ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Rata-rata Capaian OBE</div>
                <div class="fs-4 fw-bold text-success"><?= $avg_obe ?>%</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header fw-semibold">Aktivitas Tugas Terbaru</div>
            <div class="card-body table-responsive p-0">
                <table class="table table-bordered table-striped table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Mata Kuliah</th>
                            <th>Tugas</th>
                            <th>Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($aktivitas_terbaru as $a): ?>
                        <tr>
                            <td><?= htmlspecialchars($a['nama_matkul']) ?></td>
                            <td><?= htmlspecialchars($a['nama_tugas']) ?></td>
                            <td><?= $a['nilai'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header fw-semibold">Progres Pembelajaran</div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Kehadiran</span>
                        <strong><?= $presensi ?>%</strong>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar" style="width: <?= $presensi ?>%;"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Rata-rata Tugas</span>
                        <strong><?= $avg_tugas ?></strong>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-info" style="width: <?= $avg_tugas ?>%;"></div>
                    </div>
                </div>
                <div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Capaian OBE</span>
                        <strong><?= $avg_obe ?>%</strong>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-success" style="width: <?= $avg_obe ?>%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
