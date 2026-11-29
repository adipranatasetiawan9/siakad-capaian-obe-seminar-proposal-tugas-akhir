<?php
$page_title = 'Data Mahasiswa';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/database.php';

$total_mahasiswa = $pdo->query("SELECT COUNT(*) FROM mahasiswa")->fetchColumn();
$semester = $pdo->query("SELECT semester FROM mahasiswa ORDER BY id_mahasiswa LIMIT 1")->fetchColumn() ?? '-';
$avg_presensi = $pdo->query("SELECT ROUND((SUM(status='Hadir') / COUNT(*)) * 100, 1) FROM presensi")->fetchColumn() ?? 0;
$avg_obe = $pdo->query("SELECT ROUND(AVG(nilai_capaian), 1) FROM capaian_obe")->fetchColumn() ?? 0;

$data_mahasiswa = $pdo->query("
    SELECT
        m.npm, m.nama, m.kelas, m.status,
        (SELECT ROUND((SUM(status='Hadir') / COUNT(*)) * 100, 1) FROM presensi WHERE id_mahasiswa = m.id_mahasiswa) AS presensi,
        (SELECT ROUND(AVG(nilai), 1) FROM tugas WHERE id_mahasiswa = m.id_mahasiswa) AS tugas,
        (SELECT ROUND(AVG(nilai_capaian), 1) FROM capaian_obe WHERE id_mahasiswa = m.id_mahasiswa) AS obe
    FROM mahasiswa m
    ORDER BY m.id_mahasiswa
")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Data Mahasiswa</h4>
        <small class="text-muted">Rekap performa presensi, tugas, dan capaian OBE mahasiswa</small>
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
                <div class="text-muted small">Semester</div>
                <div class="fs-4 fw-bold"><?= $semester ?></div>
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
                <div class="text-muted small">Rata-rata OBE</div>
                <div class="fs-4 fw-bold text-success"><?= $avg_obe ?>%</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header fw-semibold">Daftar Mahasiswa Terdaftar</div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>NPM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Kelas</th>
                    <th>Presensi</th>
                    <th>Tugas</th>
                    <th>Capaian OBE</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($data_mahasiswa as $m): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($m['npm']) ?></td>
                    <td><?= htmlspecialchars($m['nama']) ?></td>
                    <td><?= htmlspecialchars($m['kelas']) ?></td>
                    <td><?= $m['presensi'] ?? 0 ?>%</td>
                    <td><?= $m['tugas'] ?? 0 ?></td>
                    <td><?= $m['obe'] ?? 0 ?>%</td>
                    <td><span class="badge bg-success"><?= htmlspecialchars($m['status']) ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
