<?php
$page_title = 'Input Nilai Akhir Semester (Pedoman SIMAT BAAK)';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/database.php';

$cfg = $pdo->query("SELECT * FROM pengaturan_baak LIMIT 1")->fetch();
$periode_dibuka = (($cfg['status_input_nilai'] ?? 'Dibuka') === 'Dibuka');

$user_login = $_SESSION['user'] ?? null;
$id_dosen_login = ($user_login && $user_login['role'] === 'dosen') ? (int)$user_login['id_dosen'] : 0;
$nama_penginput = $user_login['nama'] ?? 'Dosen Pengampu';

if ($id_dosen_login > 0) {
    $st_mk = $pdo->prepare("SELECT id_matkul, kode_matkul, nama_matkul FROM matakuliah WHERE id_dosen = ? ORDER BY id_matkul");
    $st_mk->execute([$id_dosen_login]);
    $daftar_mk = $st_mk->fetchAll();
} else {
    $daftar_mk = $pdo->query("SELECT id_matkul, kode_matkul, nama_matkul FROM matakuliah ORDER BY sumber DESC, id_matkul")->fetchAll();
}

$id_matkul = (int)($_GET['id_matkul'] ?? $_POST['id_matkul'] ?? ($daftar_mk[0]['id_matkul'] ?? 0));
$pesan = '';

function hitung_grade($na) {
    if ($na >= 85) return 'A';
    if ($na >= 80) return 'B+';
    if ($na >= 70) return 'B';
    if ($na >= 65) return 'C+';
    if ($na >= 55) return 'C';
    if ($na >= 40) return 'D';
    return 'E';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $periode_dibuka) {
    $uts_list = $_POST['uts'] ?? [];
    $uas_list = $_POST['uas'] ?? [];
    $p_list   = $_POST['skor_presensi'] ?? [];
    $t_list   = $_POST['skor_tugas'] ?? [];

    $sql_up = "INSERT INTO nilai_akhir (id_mahasiswa, id_matkul, id_dosen, tahun_akademik, skor_presensi, skor_tugas, nilai_uts, nilai_uas, nilai_akhir, grade, updated_by)
               VALUES (?, ?, ?, '2026/2027 Ganjil', ?, ?, ?, ?, ?, ?, ?)
               ON DUPLICATE KEY UPDATE
               skor_presensi = VALUES(skor_presensi),
               skor_tugas = VALUES(skor_tugas),
               nilai_uts = VALUES(nilai_uts),
               nilai_uas = VALUES(nilai_uas),
               nilai_akhir = VALUES(nilai_akhir),
               grade = VALUES(grade),
               updated_by = VALUES(updated_by)";
    $st_up = $pdo->prepare($sql_up);

    foreach ($uts_list as $idm => $v_uts) {
        $sp  = (float)($p_list[$idm] ?? 0);
        $st  = (float)($t_list[$idm] ?? 0);
        $uts = (float)$v_uts;
        $uas = (float)($uas_list[$idm] ?? 0);

        $na = round(($sp * 0.15) + ($st * 0.15) + ($uts * 0.30) + ($uas * 0.40), 2);
        $gr = hitung_grade($na);
        $st_up->execute([$idm, $id_matkul, $id_dosen_login ?: null, $sp, $st, $uts, $uas, $na, $gr, $nama_penginput]);
    }
    $pesan = 'Nilai akhir semester (Presensi 15% + Tugas 15% + UTS 30% + UAS 40%) berhasil disimpan.';
}

$mahasiswa = $pdo->query("SELECT id_mahasiswa, npm, nama FROM mahasiswa ORDER BY id_mahasiswa")->fetchAll();
$saved_map = [];
$st_s = $pdo->prepare("SELECT * FROM nilai_akhir WHERE id_matkul = ?");
$st_s->execute([$id_matkul]);
foreach ($st_s->fetchAll() as $r) {
    $saved_map[$r['id_mahasiswa']] = $r;
}

require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0"><i class="bi bi-calculator text-primary me-1"></i>Input Nilai Akhir Semester (Pedoman SIMAT)</h4>
        <small class="text-muted">Presensi 15% (Sakit -2, Izin -3, Alpa -4) + Tugas 15% + UTS 30% + UAS 40% = 100%</small>
    </div>
    <span class="badge bg-<?= $periode_dibuka ? 'success' : 'danger' ?>">
        Status BAAK: <?= $periode_dibuka ? 'PERIODE DIBUKA' : 'PERIODE DIKUNCI' ?>
    </span>
</div>

<?php if (!$periode_dibuka): ?>
<div class="alert alert-danger py-2 small">
    <i class="bi bi-lock-fill me-1"></i><strong>Penginputan Nilai Dikunci oleh BAAK.</strong> Dosen hanya dapat menginput atau mengubah nilai akhir semester pada jadwal resmi yang dibuka BAAK.
</div>
<?php endif; ?>

<?php if ($pesan): ?>
<div class="alert alert-success py-2 small"><?= htmlspecialchars($pesan) ?></div>
<?php endif; ?>

<div class="card mb-3">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-md-8">
                <label class="form-label fw-semibold">Pilih Mata Kuliah</label>
                <select name="id_matkul" class="form-select form-select-sm" onchange="this.form.submit()">
                    <?php foreach ($daftar_mk as $mk): ?>
                    <option value="<?= $mk['id_matkul'] ?>" <?= $mk['id_matkul'] == $id_matkul ? 'selected' : '' ?>>
                        <?= htmlspecialchars($mk['kode_matkul']) ?> - <?= htmlspecialchars($mk['nama_matkul']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 text-muted small">
                Jadwal BAAK: <?= htmlspecialchars($cfg['tgl_mulai_nilai'] ?? '-') ?> s.d. <?= htmlspecialchars($cfg['tgl_selesai_nilai'] ?? '-') ?>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header fw-semibold">Rekap &amp; Input Nilai Akhir Semester</div>
    <div class="card-body">
        <form method="post">
            <input type="hidden" name="id_matkul" value="<?= $id_matkul ?>">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-sm align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NPM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Rincian (H/S/I/A)</th>
                            <th>Skor Presensi (15%)</th>
                            <th>Skor Tugas (15%)</th>
                            <th style="width: 95px;">UTS (30%)</th>
                            <th style="width: 95px;">UAS (40%)</th>
                            <th>Nilai Akhir</th>
                            <th>Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($mahasiswa as $m):
                            $idm = $m['id_mahasiswa'];

                            $st_p = $pdo->prepare("SELECT SUM(status='Hadir') AS h, SUM(status='Sakit') AS s, SUM(status='Izin') AS iz, SUM(status='Alpa') AS al, COUNT(*) AS tot FROM presensi WHERE id_mahasiswa = ? AND id_matkul = ?");
                            $st_p->execute([$idm, $id_matkul]);
                            $rp = $st_p->fetch();
                            $h  = (int)($rp['h'] ?? 0);
                            $s  = (int)($rp['s'] ?? 0);
                            $iz = (int)($rp['iz'] ?? 0);
                            $al = (int)($rp['al'] ?? 0);

                            if (($rp['tot'] ?? 0) > 0) {
                                $skor_p = max(0, min(100, 100 - ($s * 2) - ($iz * 3) - ($al * 4)));
                            } else {
                                $skor_p = 100;
                            }

                            $st_t = $pdo->prepare("SELECT AVG(nilai) FROM tugas WHERE id_mahasiswa = ? AND id_matkul = ?");
                            $st_t->execute([$idm, $id_matkul]);
                            $skor_t = round((float)($st_t->fetchColumn() ?: 0), 2);

                            $uts_val = $saved_map[$idm]['nilai_uts'] ?? 0;
                            $uas_val = $saved_map[$idm]['nilai_uas'] ?? 0;
                            $na_val  = round(($skor_p * 0.15) + ($skor_t * 0.15) + ($uts_val * 0.30) + ($uas_val * 0.40), 2);
                            $gr_val  = hitung_grade($na_val);
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($m['npm']) ?></td>
                            <td><?= htmlspecialchars($m['nama']) ?></td>
                            <td><small><?= "$h / $s / $iz / $al" ?></small></td>
                            <td>
                                <input type="hidden" name="skor_presensi[<?= $idm ?>]" value="<?= $skor_p ?>">
                                <span class="badge bg-info text-dark"><?= $skor_p ?></span>
                                <small class="text-muted">(<?= round($skor_p * 0.15, 2) ?>)</small>
                            </td>
                            <td>
                                <input type="hidden" name="skor_tugas[<?= $idm ?>]" value="<?= $skor_t ?>">
                                <span class="badge bg-secondary"><?= $skor_t ?></span>
                                <small class="text-muted">(<?= round($skor_t * 0.15, 2) ?>)</small>
                            </td>
                            <td>
                                <input type="number" step="0.01" min="0" max="100" name="uts[<?= $idm ?>]" class="form-control form-control-sm" value="<?= $uts_val ?>" <?= $periode_dibuka ? '' : 'disabled' ?>>
                            </td>
                            <td>
                                <input type="number" step="0.01" min="0" max="100" name="uas[<?= $idm ?>]" class="form-control form-control-sm" value="<?= $uas_val ?>" <?= $periode_dibuka ? '' : 'disabled' ?>>
                            </td>
                            <td class="fw-bold"><?= $na_val ?></td>
                            <td><span class="badge bg-<?= in_array($gr_val, ['A','B+','B']) ? 'success' : ($gr_val === 'E' ? 'danger' : 'warning text-dark') ?>"><?= $gr_val ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if ($periode_dibuka): ?>
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="bi bi-check2-circle me-1"></i>Simpan Nilai Akhir Semester
            </button>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
