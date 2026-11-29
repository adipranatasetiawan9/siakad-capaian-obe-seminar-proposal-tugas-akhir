<?php
$page_title = 'Monitoring Tugas';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/database.php';

$total_tugas = $pdo->query("SELECT COUNT(*) FROM tugas")->fetchColumn();
$avg_nilai = $pdo->query("SELECT ROUND(AVG(nilai), 1) FROM tugas")->fetchColumn() ?? 0;
$nilai_tertinggi = $pdo->query("SELECT MAX(nilai) FROM tugas")->fetchColumn() ?? 0;
$nilai_terendah = $pdo->query("SELECT MIN(nilai) FROM tugas")->fetchColumn() ?? 0;

$data_tugas = $pdo->query("
    SELECT t.nama_tugas, t.nilai, mk.nama_matkul
    FROM tugas t
    JOIN matakuliah mk ON mk.id_matkul = t.id_matkul
    ORDER BY mk.id_matkul, t.id_tugas
")->fetchAll();

function statusNilai($nilai) {
    if ($nilai >= 80) return 'Baik';
    if ($nilai >= 60) return 'Cukup';
    return 'Kurang';
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Monitoring Tugas</h4>
        <small class="text-muted">Rekap nilai tugas mahasiswa seluruh mata kuliah</small>
    </div>
    <span class="badge bg-secondary">Dosen</span>
</div>

<div class="row g-3 mb-3">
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
                <div class="text-muted small">Rata-rata Nilai</div>
                <div class="fs-4 fw-bold text-primary"><?= $avg_nilai ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Nilai Tertinggi</div>
                <div class="fs-4 fw-bold text-success"><?= $nilai_tertinggi ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Nilai Terendah</div>
                <div class="fs-4 fw-bold text-warning"><?= $nilai_terendah ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header fw-semibold">Rekap Nilai Tugas Perkuliahan</div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Mata Kuliah</th>
                    <th>Nama Tugas</th>
                    <th>Nilai</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($data_tugas as $t):
                    $st = statusNilai($t['nilai']);
                    $bg = $st === 'Baik' ? 'success' : ($st === 'Cukup' ? 'warning text-dark' : 'danger');
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($t['nama_matkul']) ?></td>
                    <td><?= htmlspecialchars($t['nama_tugas']) ?></td>
                    <td><?= $t['nilai'] ?></td>
                    <td><span class="badge bg-<?= $bg ?>"><?= $st ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
