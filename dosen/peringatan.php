<?php
$page_title = 'Sistem Peringatan Dini (Early Warning System)';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/database.php';

$mahasiswa = $pdo->query("SELECT id_mahasiswa, npm, nama FROM mahasiswa ORDER BY id_mahasiswa")->fetchAll();
$hasil_ews = [];
$jml_aman = 0; $jml_waspada = 0; $jml_kritis = 0;

foreach ($mahasiswa as $m) {
    $idm = $m['id_mahasiswa'];

    $st_p = $pdo->prepare("
        SELECT id_matkul,
               SUM(status='Hadir') AS h,
               SUM(status='Sakit') AS s,
               SUM(status='Izin') AS iz,
               SUM(status='Alpa') AS al
        FROM presensi
        WHERE id_mahasiswa = ?
        GROUP BY id_matkul
    ");
    $st_p->execute([$idm]);
    $rows_p = $st_p->fetchAll();

    $h = 0; $s = 0; $iz = 0; $al = 0;
    $sum_skor = 0; $cnt_mk = 0;
    foreach ($rows_p as $rp) {
        $h  += (int)$rp['h'];
        $s  += (int)$rp['s'];
        $iz += (int)$rp['iz'];
        $al += (int)$rp['al'];
        $sum_skor += max(0, 100 - ($rp['s'] * 2) - ($rp['iz'] * 3) - ($rp['al'] * 4));
        $cnt_mk++;
    }
    $skor_presensi = $cnt_mk > 0 ? round($sum_skor / $cnt_mk, 1) : 100;
    $potongan_absen = ($s * 2) + ($iz * 3) + ($al * 4);

    $st_t = $pdo->prepare("
        SELECT AVG(nilai) AS rata_nilai,
               SUM(status_pengumpulan='Terlambat') AS t_telat,
               SUM(status_pengumpulan='Tidak Lengkap') AS t_kurang
        FROM tugas
        WHERE id_mahasiswa = ?
    ");
    $st_t->execute([$idm]);
    $rt = $st_t->fetch();
    $rata_tugas = round((float)($rt['rata_nilai'] ?? 0), 1);
    $t_telat    = (int)($rt['t_telat'] ?? 0);
    $t_kurang   = (int)($rt['t_kurang'] ?? 0);

    if ($skor_presensi < 75 || $al >= 3 || ($rata_tugas > 0 && $rata_tugas < 60)) {
        $level = 'Kritis';
        $badge = 'danger';
        $saran = 'Panggil pembimbingan PA & wajib perbaikan tugas';
        $jml_kritis++;
    } elseif ($skor_presensi < 88 || $al >= 1 || $t_telat > 0 || $t_kurang > 0 || ($rata_tugas > 0 && $rata_tugas < 75)) {
        $level = 'Waspada';
        $badge = 'warning text-dark';
        $saran = 'Teguran akademik & pantau kehadiran/tugas mingguan';
        $jml_waspada++;
    } else {
        $level = 'Aman';
        $badge = 'success';
        $saran = 'Pertahankan kedisiplinan kehadiran & tugas';
        $jml_aman++;
    }

    $hasil_ews[] = [
        'npm'            => $m['npm'],
        'nama'           => $m['nama'],
        'rincian_absen'  => "$h H / $s S / $iz I / $al A",
        'potongan_absen' => $potongan_absen,
        'skor_presensi'  => $skor_presensi,
        'rata_tugas'     => $rata_tugas,
        'ket_tugas'      => ($t_telat + $t_kurang) > 0 ? "$t_telat Telat, $t_kurang Tdk Lengkap" : 'Lengkap & Tepat Waktu',
        'level'          => $level,
        'badge'          => $badge,
        'saran'          => $saran,
    ];
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0"><i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>Peringatan Dini Akademik (Early Warning System)</h4>
        <small class="text-muted">Deteksi otomatis berdasarkan potongan kehadiran (Sakit -2, Izin -3, Alpa -4) dan ketepatan tugas mingguan</small>
    </div>
    <span class="badge bg-secondary">EWS Dosen</span>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="info-box">
            <div class="info-box-icon bg-primary"><i class="bi bi-people"></i></div>
            <div class="info-box-content">
                <div class="text-muted small">Total Mahasiswa</div>
                <div class="fs-5 fw-bold"><?= count($hasil_ews) ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="info-box">
            <div class="info-box-icon bg-success"><i class="bi bi-shield-check"></i></div>
            <div class="info-box-content">
                <div class="text-muted small">Status Aman</div>
                <div class="fs-5 fw-bold"><?= $jml_aman ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="info-box">
            <div class="info-box-icon bg-warning text-dark"><i class="bi bi-exclamation-circle"></i></div>
            <div class="info-box-content">
                <div class="text-muted small">Status Waspada</div>
                <div class="fs-5 fw-bold"><?= $jml_waspada ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="info-box">
            <div class="info-box-icon bg-danger"><i class="bi bi-x-octagon"></i></div>
            <div class="info-box-content">
                <div class="text-muted small">Status Kritis</div>
                <div class="fs-5 fw-bold"><?= $jml_kritis ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header fw-semibold">Hasil Analisis Risiko Pembelajaran Mahasiswa</div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped table-sm align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NPM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Kehadiran (H/S/I/A)</th>
                    <th>Potongan</th>
                    <th>Skor Presensi</th>
                    <th>Rata Tugas</th>
                    <th>Status Tugas</th>
                    <th>Risiko</th>
                    <th>Tindak Lanjut</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($hasil_ews as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['npm']) ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= $row['rincian_absen'] ?></td>
                    <td class="text-danger fw-semibold">-<?= $row['potongan_absen'] ?></td>
                    <td class="fw-bold"><?= $row['skor_presensi'] ?></td>
                    <td><?= $row['rata_tugas'] ?></td>
                    <td><small><?= htmlspecialchars($row['ket_tugas']) ?></small></td>
                    <td><span class="badge bg-<?= $row['badge'] ?>"><?= $row['level'] ?></span></td>
                    <td><small><?= htmlspecialchars($row['saran']) ?></small></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
