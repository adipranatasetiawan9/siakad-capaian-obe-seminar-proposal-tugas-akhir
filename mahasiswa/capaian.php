<?php
$page_title = 'Capaian OBE';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/database.php';

$stmt = $pdo->prepare("SELECT id_mahasiswa FROM mahasiswa WHERE npm = ? LIMIT 1");
$stmt->execute(["2023020100100"]);
$id_mahasiswa = $stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT mk.nama_matkul, c.cpmk, c.nilai_capaian
    FROM capaian_obe c
    JOIN matakuliah mk ON mk.id_matkul = c.id_matkul
    WHERE c.id_mahasiswa = ?
    ORDER BY mk.id_matkul, c.cpmk
");
$stmt->execute([$id_mahasiswa]);
$data_capaian = $stmt->fetchAll();

function statusCapaian($n) {
    return $n >= 80 ? 'Tercapai' : 'Dalam Proses';
}

$total_capaian = count($data_capaian);
$tercapai = 0;
foreach ($data_capaian as $c) {
    if ($c['nilai_capaian'] >= 80) $tercapai++;
}
$dalam_proses = $total_capaian - $tercapai;
$avg_capaian = $total_capaian ? round(array_sum(array_column($data_capaian, 'nilai_capaian')) / $total_capaian, 1) : 0;
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Capaian Pembelajaran (OBE)</h4>
        <small class="text-muted">Monitoring ketercapaian CPMK per mata kuliah</small>
    </div>
    <span class="badge bg-primary">Semester 7</span>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Total Indikator</div>
                <div class="fs-4 fw-bold"><?= $total_capaian ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Tercapai (&ge;80%)</div>
                <div class="fs-4 fw-bold text-success"><?= $tercapai ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Dalam Proses</div>
                <div class="fs-4 fw-bold text-warning"><?= $dalam_proses ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Rata-rata Capaian</div>
                <div class="fs-4 fw-bold text-primary"><?= $avg_capaian ?>%</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header fw-semibold">Daftar Indikator Capaian OBE</div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Kode CPMK</th>
                    <th>Mata Kuliah</th>
                    <th>Persentase</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($data_capaian as $c):
                    $st = statusCapaian($c['nilai_capaian']);
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($c['cpmk']) ?></td>
                    <td><?= htmlspecialchars($c['nama_matkul']) ?></td>
                    <td><?= $c['nilai_capaian'] ?>%</td>
                    <td><span class="badge bg-<?= $st === 'Tercapai' ? 'success' : 'warning text-dark' ?>"><?= $st ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
