<?php
$page_title = 'Dashboard Dosen';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/database.php';

$total_mahasiswa = $pdo->query("SELECT COUNT(*) FROM mahasiswa")->fetchColumn();
$avg_presensi = $pdo->query("SELECT ROUND((SUM(status='Hadir') / COUNT(*)) * 100, 1) FROM presensi")->fetchColumn() ?? 0;
$avg_tugas = $pdo->query("SELECT ROUND(AVG(nilai), 1) FROM tugas")->fetchColumn() ?? 0;
$avg_obe = $pdo->query("SELECT ROUND(AVG(nilai_capaian), 1) FROM capaian_obe")->fetchColumn() ?? 0;

function statusDariNilai($nilai) {
    if ($nilai >= 80) return 'Baik';
    if ($nilai >= 60) return 'Cukup';
    return 'Kurang';
}

$data_matkul = $pdo->query("
    SELECT mk.nama_matkul, mk.sumber,
        (SELECT ROUND(AVG(nilai_capaian), 1) FROM capaian_obe WHERE id_matkul = mk.id_matkul) AS obe
    FROM matakuliah mk ORDER BY mk.sumber DESC, mk.id_matkul
")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Dashboard Dosen</h4>
        <small class="text-muted">Ringkasan presensi, tugas, dan capaian pembelajaran kelas</small>
    </div>
    <span class="badge bg-secondary">Dosen</span>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Total Mahasiswa</div>
                <div class="fs-4 fw-bold"><?= $total_mahasiswa ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Rata-rata Presensi</div>
                <div class="fs-4 fw-bold text-primary"><?= $avg_presensi ?>%</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Rata-rata Nilai Tugas</div>
                <div class="fs-4 fw-bold"><?= $avg_tugas ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Capaian OBE</div>
                <div class="fs-4 fw-bold text-success"><?= $avg_obe ?>%</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header fw-semibold">Ringkasan Indikator Akademik</div>
            <div class="card-body table-responsive p-0">
                <table class="table table-bordered table-striped table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Indikator</th>
                            <th>Hasil</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Presensi Mahasiswa</td>
                            <td><?= $avg_presensi ?>%</td>
                            <td><span class="badge bg-success"><?= statusDariNilai($avg_presensi) ?></span></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Nilai Tugas</td>
                            <td><?= $avg_tugas ?></td>
                            <td><span class="badge bg-success"><?= statusDariNilai($avg_tugas) ?></span></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Capaian Pembelajaran OBE</td>
                            <td><?= $avg_obe ?>%</td>
                            <td><span class="badge bg-warning text-dark"><?= statusDariNilai($avg_obe) ?></span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header fw-semibold">Capaian OBE per Mata Kuliah</div>
            <div class="card-body">
                <?php foreach ($data_matkul as $mk): $obe = $mk['obe'] ?? 0; ?>
                <div class="mb-2">
                    <div class="d-flex justify-content-between small mb-1">
                        <span><?= htmlspecialchars($mk['nama_matkul']) ?></span>
                        <strong><?= $obe ?>%</strong>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-primary" style="width: <?= $obe ?>%;"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
