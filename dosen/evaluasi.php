<?php
$page_title = 'Evaluasi Pembelajaran (SAW)';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/database.php';

$bobot_presensi = 0.3;
$bobot_tugas    = 0.4;
$bobot_obe      = 0.3;

$sql = "
    SELECT
        mk.id_matkul,
        mk.nama_matkul,
        mk.sumber,
        (SELECT ROUND((SUM(status='Hadir') / COUNT(*)) * 100, 2)
            FROM presensi WHERE id_matkul = mk.id_matkul) AS presensi_persen,
        (SELECT ROUND(AVG(nilai), 2)
            FROM tugas WHERE id_matkul = mk.id_matkul) AS rata_tugas,
        (SELECT ROUND(AVG(nilai_capaian), 2)
            FROM capaian_obe WHERE id_matkul = mk.id_matkul) AS obe_persen
    FROM matakuliah mk
    ORDER BY mk.sumber DESC, mk.id_matkul
";
$data_matkul = $pdo->query($sql)->fetchAll();

foreach ($data_matkul as &$row) {
    $norm_presensi = ($row['presensi_persen'] ?? 0) / 100;
    $norm_tugas    = ($row['rata_tugas'] ?? 0) / 100;
    $norm_obe      = ($row['obe_persen'] ?? 0) / 100;

    $skor = ($norm_presensi * $bobot_presensi)
          + ($norm_tugas * $bobot_tugas)
          + ($norm_obe * $bobot_obe);

    $row['skor_saw'] = round($skor * 100, 2);
    $row['status']   = $skor >= 0.80 ? 'Baik' : ($skor >= 0.60 ? 'Cukup' : 'Kurang');
}
unset($row);

$jumlah = count($data_matkul);
$avg_presensi = $jumlah ? round(array_sum(array_column($data_matkul, 'presensi_persen')) / $jumlah, 1) : 0;
$avg_tugas    = $jumlah ? round(array_sum(array_column($data_matkul, 'rata_tugas')) / $jumlah, 1) : 0;
$avg_obe      = $jumlah ? round(array_sum(array_column($data_matkul, 'obe_persen')) / $jumlah, 1) : 0;
$avg_skor     = $jumlah ? round(array_sum(array_column($data_matkul, 'skor_saw')) / $jumlah, 1) : 0;
$status_umum  = $avg_skor >= 80 ? 'Baik' : ($avg_skor >= 60 ? 'Cukup' : 'Kurang');

$label_chart = array_column($data_matkul, 'nama_matkul');
$skor_chart  = array_column($data_matkul, 'skor_saw');
$obe_chart   = array_map(fn($r) => (float)($r['obe_persen'] ?? 0), $data_matkul);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0"><i class="bi bi-bar-chart-line-fill text-primary me-1"></i>Evaluasi Pembelajaran (SAW)</h4>
        <small class="text-muted">Bobot kriteria: Presensi 30%, Tugas 40%, Capaian OBE 30%</small>
    </div>
    <button onclick="window.print()" class="btn btn-primary btn-sm no-print">
        <i class="bi bi-printer me-1"></i>Cetak Laporan
    </button>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="info-box">
            <div class="info-box-icon bg-primary"><i class="bi bi-person-check"></i></div>
            <div class="info-box-content">
                <div class="text-muted small">Rata-rata Presensi</div>
                <div class="fs-5 fw-bold"><?= $avg_presensi ?>%</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="info-box">
            <div class="info-box-icon bg-info"><i class="bi bi-journal-check"></i></div>
            <div class="info-box-content">
                <div class="text-muted small">Rata-rata Tugas</div>
                <div class="fs-5 fw-bold"><?= $avg_tugas ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="info-box">
            <div class="info-box-icon bg-success"><i class="bi bi-bullseye"></i></div>
            <div class="info-box-content">
                <div class="text-muted small">Rata-rata OBE</div>
                <div class="fs-5 fw-bold"><?= $avg_obe ?>%</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="info-box">
            <div class="info-box-icon bg-warning text-dark"><i class="bi bi-award"></i></div>
            <div class="info-box-content">
                <div class="text-muted small">Skor SAW (<?= $status_umum ?>)</div>
                <div class="fs-5 fw-bold"><?= $avg_skor ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header fw-semibold"><i class="bi bi-graph-up me-1"></i>Grafik Perbandingan Skor SAW &amp; Capaian OBE per Mata Kuliah</div>
    <div class="card-body">
        <canvas id="chartSaw" height="110"></canvas>
    </div>
</div>

<div class="card">
    <div class="card-header fw-semibold"><i class="bi bi-table me-1"></i>Rekapitulasi Evaluasi Pembelajaran</div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped table-sm align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Mata Kuliah</th>
                    <th>Sumber</th>
                    <th>Presensi</th>
                    <th>Nilai Tugas</th>
                    <th>Capaian OBE</th>
                    <th>Skor SAW</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($data_matkul as $row):
                    $bg = $row['status'] === 'Baik' ? 'success' : ($row['status'] === 'Cukup' ? 'warning text-dark' : 'danger');
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama_matkul']) ?></td>
                    <td><span class="badge bg-<?= $row['sumber'] === 'SIMAT' ? 'primary' : 'secondary' ?>"><?= htmlspecialchars($row['sumber']) ?></span></td>
                    <td><?= $row['presensi_persen'] ?? 0 ?>%</td>
                    <td><?= $row['rata_tugas'] ?? 0 ?></td>
                    <td><?= $row['obe_persen'] ?? 0 ?>%</td>
                    <td class="fw-bold"><?= $row['skor_saw'] ?></td>
                    <td><span class="badge bg-<?= $bg ?>"><?= $row['status'] ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="/js/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chartSaw'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($label_chart) ?>,
        datasets: [
            {
                label: 'Skor SAW',
                data: <?= json_encode($skor_chart) ?>,
                backgroundColor: '#00569c'
            },
            {
                label: 'Capaian OBE (%)',
                data: <?= json_encode($obe_chart) ?>,
                backgroundColor: '#198754'
            }
        ]
    },
    options: {
        responsive: true,
        scales: { y: { beginAtZero: true, max: 100 } }
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
