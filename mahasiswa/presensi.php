<?php
$page_title = 'Absensi & Skor Kehadiran Mahasiswa';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/database.php';

$id_mhs = (int)($_SESSION['user']['id_mahasiswa'] ?? 1);

$rekap_mk = $pdo->prepare("
    SELECT mk.kode_matkul, mk.nama_matkul,
           SUM(p.status='Hadir') AS h,
           SUM(p.status='Sakit') AS s,
           SUM(p.status='Izin') AS iz,
           SUM(p.status='Alpa') AS al,
           COUNT(p.id_presensi) AS tot
    FROM matakuliah mk
    LEFT JOIN presensi p ON p.id_matkul = mk.id_matkul AND p.id_mahasiswa = ?
    GROUP BY mk.id_matkul
    ORDER BY mk.sumber DESC, mk.id_matkul
");
$rekap_mk->execute([$id_mhs]);
$list_mk = $rekap_mk->fetchAll();

$riwayat = $pdo->prepare("
    SELECT p.tanggal, mk.kode_matkul, mk.nama_matkul, p.status
    FROM presensi p
    JOIN matakuliah mk ON mk.id_matkul = p.id_matkul
    WHERE p.id_mahasiswa = ?
    ORDER BY p.tanggal DESC, p.id_presensi DESC
    LIMIT 25
");
$riwayat->execute([$id_mhs]);
$list_riwayat = $riwayat->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0"><i class="bi bi-clipboard-check text-primary me-1"></i>Absensi &amp; Perhitungan Poin Kehadiran</h4>
        <small class="text-muted">Ketentuan: Hadir (0), Sakit (-2 poin), Izin (-3 poin), Alpa tanpa kabar (-4 poin)</small>
    </div>
    <span class="badge bg-primary">Mahasiswa</span>
</div>

<div class="card mb-3">
    <div class="card-header fw-semibold">Rekap Kehadiran &amp; Skor Presensi per Mata Kuliah</div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped table-sm align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Mata Kuliah</th>
                    <th>Hadir</th>
                    <th>Sakit (-2)</th>
                    <th>Izin (-3)</th>
                    <th>Alpa (-4)</th>
                    <th>Total Potongan</th>
                    <th>Skor Presensi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($list_mk as $r):
                    $h = (int)$r['h']; $s = (int)$r['s']; $iz = (int)$r['iz']; $al = (int)$r['al'];
                    $pot = ($s * 2) + ($iz * 3) + ($al * 4);
                    $skor = $r['tot'] > 0 ? max(0, 100 - $pot) : 100;
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($r['kode_matkul']) ?></td>
                    <td><?= htmlspecialchars($r['nama_matkul']) ?></td>
                    <td><?= $h ?></td>
                    <td><?= $s ?></td>
                    <td><?= $iz ?></td>
                    <td><?= $al ?></td>
                    <td class="text-danger fw-semibold">-<?= $pot ?> poin</td>
                    <td><span class="badge bg-<?= $skor >= 85 ? 'success' : ($skor >= 75 ? 'warning text-dark' : 'danger') ?>"><?= $skor ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header fw-semibold">Riwayat Presensi Terbaru</div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped table-sm align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Mata Kuliah</th>
                    <th>Status</th>
                    <th>Pengurangan Poin</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($list_riwayat as $rw):
                    $st = $rw['status'];
                    $pot_txt = $st === 'Sakit' ? '-2 poin' : ($st === 'Izin' ? '-3 poin' : ($st === 'Alpa' ? '-4 poin' : '0 poin'));
                    $bg = $st === 'Hadir' ? 'success' : ($st === 'Sakit' ? 'info text-dark' : ($st === 'Izin' ? 'warning text-dark' : 'danger'));
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($rw['tanggal']) ?></td>
                    <td><?= htmlspecialchars($rw['kode_matkul']) ?> - <?= htmlspecialchars($rw['nama_matkul']) ?></td>
                    <td><span class="badge bg-<?= $bg ?>"><?= htmlspecialchars($st) ?></span></td>
                    <td><?= $pot_txt ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
