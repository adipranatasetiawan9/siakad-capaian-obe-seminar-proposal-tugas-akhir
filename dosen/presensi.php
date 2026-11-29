<?php
$page_title = 'Rekap & Monitoring Presensi';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/database.php';

$rekap_mk = $pdo->query("
    SELECT mk.id_matkul, mk.nama_matkul,
           COUNT(DISTINCT p.tanggal) AS jml_pertemuan,
           SUM(p.status='Hadir') AS h,
           SUM(p.status='Sakit') AS s,
           SUM(p.status='Izin') AS iz,
           SUM(p.status='Alpa') AS al,
           COUNT(p.id_presensi) AS tot
    FROM matakuliah mk
    LEFT JOIN presensi p ON p.id_matkul = mk.id_matkul
    GROUP BY mk.id_matkul
    ORDER BY mk.id_matkul
")->fetchAll();

$mhs_list = $pdo->query("SELECT id_mahasiswa, npm, nama FROM mahasiswa ORDER BY id_mahasiswa")->fetchAll();
$rekap_mhs = [];
$perlu_perhatian = 0;

foreach ($mhs_list as $m) {
    $idm = $m['id_mahasiswa'];
    $st = $pdo->prepare("
        SELECT id_matkul,
               SUM(status='Hadir') AS h,
               SUM(status='Sakit') AS s,
               SUM(status='Izin') AS iz,
               SUM(status='Alpa') AS al,
               COUNT(*) AS tot
        FROM presensi
        WHERE id_mahasiswa = ?
        GROUP BY id_matkul
    ");
    $st->execute([$idm]);
    $rows = $st->fetchAll();

    $tot_h = 0; $tot_s = 0; $tot_iz = 0; $tot_al = 0; $tot_all = 0;
    $sum_skor = 0; $cnt_mk = 0;
    foreach ($rows as $r) {
        $tot_h   += (int)$r['h'];
        $tot_s   += (int)$r['s'];
        $tot_iz  += (int)$r['iz'];
        $tot_al  += (int)$r['al'];
        $tot_all += (int)$r['tot'];
        $skor_mk  = max(0, 100 - ($r['s'] * 2) - ($r['iz'] * 3) - ($r['al'] * 4));
        $sum_skor += $skor_mk;
        $cnt_mk++;
    }

    $persen_hadir = $tot_all > 0 ? round(($tot_h / $tot_all) * 100, 1) : 100;
    $rata_skor    = $cnt_mk > 0 ? round($sum_skor / $cnt_mk, 1) : 100;
    $potongan     = ($tot_s * 2) + ($tot_iz * 3) + ($tot_al * 4);

    if ($persen_hadir < 80 || $rata_skor < 85) {
        $perlu_perhatian++;
    }

    $rekap_mhs[] = [
        'npm'          => $m['npm'],
        'nama'         => $m['nama'],
        'h'            => $tot_h,
        's'            => $tot_s,
        'iz'           => $tot_iz,
        'al'           => $tot_al,
        'potongan'     => $potongan,
        'persen_hadir' => $persen_hadir,
        'rata_skor'    => $rata_skor,
    ];
}

$tot_pertemuan_all = array_sum(array_column($rekap_mk, 'jml_pertemuan'));
$avg_hadir_all = count($rekap_mhs) ? round(array_sum(array_column($rekap_mhs, 'persen_hadir')) / count($rekap_mhs), 1) : 0;
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0"><i class="bi bi-person-check text-primary me-1"></i>Monitoring Presensi &amp; Potongan Poin</h4>
        <small class="text-muted">Aturan Pengurangan Poin: Sakit (-2), Izin (-3), Alpa tanpa kabar (-4)</small>
    </div>
    <span class="badge bg-secondary">Dosen</span>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="info-box">
            <div class="info-box-icon bg-primary"><i class="bi bi-people"></i></div>
            <div class="info-box-content">
                <div class="text-muted small">Total Mahasiswa</div>
                <div class="fs-5 fw-bold"><?= count($rekap_mhs) ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="info-box">
            <div class="info-box-icon bg-info"><i class="bi bi-calendar-event"></i></div>
            <div class="info-box-content">
                <div class="text-muted small">Total Pertemuan</div>
                <div class="fs-5 fw-bold"><?= $tot_pertemuan_all ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="info-box">
            <div class="info-box-icon bg-success"><i class="bi bi-check2-all"></i></div>
            <div class="info-box-content">
                <div class="text-muted small">Rata-rata Hadir</div>
                <div class="fs-5 fw-bold"><?= $avg_hadir_all ?>%</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="info-box">
            <div class="info-box-icon bg-warning text-dark"><i class="bi bi-exclamation-circle"></i></div>
            <div class="info-box-content">
                <div class="text-muted small">Perlu Perhatian</div>
                <div class="fs-5 fw-bold"><?= $perlu_perhatian ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header fw-semibold">Rekap Presensi per Mata Kuliah</div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped table-sm align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Mata Kuliah</th>
                    <th>Pertemuan</th>
                    <th>Hadir</th>
                    <th>Sakit (-2)</th>
                    <th>Izin (-3)</th>
                    <th>Alpa (-4)</th>
                    <th>Rata-rata Hadir</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($rekap_mk as $r):
                    $persen = $r['tot'] > 0 ? round(($r['h'] / $r['tot']) * 100, 1) : 0;
                    $st_lbl = $persen >= 80 ? 'Baik' : ($persen >= 60 ? 'Cukup' : 'Kurang');
                    $bg     = $persen >= 80 ? 'success' : ($persen >= 60 ? 'warning text-dark' : 'danger');
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($r['nama_matkul']) ?></td>
                    <td><?= (int)$r['jml_pertemuan'] ?></td>
                    <td><?= (int)$r['h'] ?></td>
                    <td><?= (int)$r['s'] ?></td>
                    <td><?= (int)$r['iz'] ?></td>
                    <td><?= (int)$r['al'] ?></td>
                    <td><?= $persen ?>%</td>
                    <td><span class="badge bg-<?= $bg ?>"><?= $st_lbl ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header fw-semibold">Rekap Skor Presensi &amp; Potongan Ketidakhadiran Mahasiswa</div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped table-sm align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NPM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Hadir</th>
                    <th>Sakit (-2)</th>
                    <th>Izin (-3)</th>
                    <th>Alpa (-4)</th>
                    <th>Total Potongan</th>
                    <th>Skor Presensi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($rekap_mhs as $rm):
                    $aman = ($rm['persen_hadir'] >= 80 && $rm['rata_skor'] >= 85);
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($rm['npm']) ?></td>
                    <td><?= htmlspecialchars($rm['nama']) ?></td>
                    <td><?= $rm['h'] ?></td>
                    <td><?= $rm['s'] ?></td>
                    <td><?= $rm['iz'] ?></td>
                    <td><?= $rm['al'] ?></td>
                    <td class="text-danger fw-semibold">-<?= $rm['potongan'] ?> poin</td>
                    <td class="fw-bold"><?= $rm['rata_skor'] ?></td>
                    <td><span class="badge bg-<?= $aman ? 'success' : 'warning text-dark' ?>"><?= $aman ? 'Baik' : 'Perlu Perhatian' ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
