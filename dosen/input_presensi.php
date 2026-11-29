<?php
$page_title = 'Absensi & Koreksi Kehadiran Dosen';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/database.php';

$user_login = $_SESSION['user'] ?? null;
$id_dosen_login = ($user_login && $user_login['role'] === 'dosen') ? (int)$user_login['id_dosen'] : 0;

if ($id_dosen_login > 0) {
    $st_mk = $pdo->prepare("SELECT mk.id_matkul, mk.kode_matkul, mk.nama_matkul, mk.sumber, u.nama AS nama_dosen FROM matakuliah mk LEFT JOIN users u ON u.id_dosen = mk.id_dosen AND u.role = 'dosen' WHERE mk.id_dosen = ? ORDER BY mk.id_matkul");
    $st_mk->execute([$id_dosen_login]);
    $daftar_mk = $st_mk->fetchAll();
} else {
    $daftar_mk = $pdo->query("SELECT mk.id_matkul, mk.kode_matkul, mk.nama_matkul, mk.sumber, u.nama AS nama_dosen FROM matakuliah mk LEFT JOIN users u ON u.id_dosen = mk.id_dosen AND u.role = 'dosen' ORDER BY mk.sumber DESC, mk.id_matkul")->fetchAll();
}

$pesan = '';
$id_matkul = (int)($_GET['id_matkul'] ?? $_POST['id_matkul'] ?? ($daftar_mk[0]['id_matkul'] ?? 0));
$tanggal = $_GET['tanggal'] ?? $_POST['tanggal'] ?? date('Y-m-d');
$pertemuan_ke = (int)($_POST['pertemuan_ke'] ?? 1);
$jenis = $_POST['jenis'] ?? 'Tatap Muka';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'simpan_presensi') {
    $status_list = $_POST['status'] ?? [];

    $cek_rtm = $pdo->prepare("SELECT id_rtm FROM rtm WHERE id_matkul = ? AND pertemuan_ke = ?");
    $cek_rtm->execute([$id_matkul, $pertemuan_ke]);
    $id_rtm = $cek_rtm->fetchColumn();

    if ($id_rtm) {
        $pdo->prepare("UPDATE rtm SET jenis = ?, tgl_realisasi = ? WHERE id_rtm = ?")->execute([$jenis, $tanggal, $id_rtm]);
    } else {
        $pdo->prepare("INSERT INTO rtm (id_matkul, pertemuan_ke, jenis, tgl_rencana, tgl_realisasi) VALUES (?, ?, ?, ?, ?)")
            ->execute([$id_matkul, $pertemuan_ke, $jenis, $tanggal, $tanggal]);
    }

    $cek_p = $pdo->prepare("SELECT id_presensi FROM presensi WHERE id_mahasiswa = ? AND id_matkul = ? AND tanggal = ?");
    $upd_p = $pdo->prepare("UPDATE presensi SET status = ? WHERE id_presensi = ?");
    $ins_p = $pdo->prepare("INSERT INTO presensi (id_mahasiswa, id_matkul, tanggal, status) VALUES (?, ?, ?, ?)");

    foreach ($status_list as $idm => $st_hadir) {
        $cek_p->execute([$idm, $id_matkul, $tanggal]);
        $idp = $cek_p->fetchColumn();
        if ($idp) {
            $upd_p->execute([$st_hadir, $idp]);
        } else {
            $ins_p->execute([$idm, $id_matkul, $tanggal, $st_hadir]);
        }
    }
    $pesan = 'Absensi mahasiswa tanggal ' . $tanggal . ' berhasil disimpan / diperbarui.';
}

$mahasiswa = $pdo->query("SELECT id_mahasiswa, npm, nama FROM mahasiswa ORDER BY id_mahasiswa")->fetchAll();
$presensi_map = [];
$st = $pdo->prepare("SELECT id_mahasiswa, status FROM presensi WHERE id_matkul = ? AND tanggal = ?");
$st->execute([$id_matkul, $tanggal]);
foreach ($st->fetchAll() as $r) {
    $presensi_map[$r['id_mahasiswa']] = $r['status'];
}

$riwayat_tgl = $pdo->prepare("SELECT tanggal, SUM(status='Hadir') AS jml_hadir, SUM(status='Izin') AS jml_izin, SUM(status='Sakit') AS jml_sakit, SUM(status='Alpa') AS jml_alpa FROM presensi WHERE id_matkul = ? GROUP BY tanggal ORDER BY tanggal DESC");
$riwayat_tgl->execute([$id_matkul]);
$list_tgl = $riwayat_tgl->fetchAll();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $pertemuan_ke = min(16, count($list_tgl) + 1);
}

require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0"><i class="bi bi-calendar-plus text-primary me-1"></i>Absensi &amp; Ubah Kehadiran Mahasiswa</h4>
        <small class="text-muted">Target 16 Pertemuan (Bobot 15%) &bull; Sakit: -2 poin &bull; Izin: -3 poin &bull; Alpa: -4 poin</small>
    </div>
    <span class="badge bg-primary">Dosen Pengampu</span>
</div>

<?php if ($pesan): ?>
<div class="alert alert-success py-2 small"><?= htmlspecialchars($pesan) ?></div>
<?php endif; ?>

<div class="card mb-3">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Mata Kuliah Diampu</label>
                <select name="id_matkul" class="form-select form-select-sm" onchange="this.form.submit()">
                    <?php foreach ($daftar_mk as $mk): ?>
                    <option value="<?= $mk['id_matkul'] ?>" <?= $mk['id_matkul'] == $id_matkul ? 'selected' : '' ?>>
                        <?= htmlspecialchars($mk['kode_matkul']) ?> - <?= htmlspecialchars($mk['nama_matkul']) ?> (<?= htmlspecialchars($mk['nama_dosen'] ?? 'Dosen') ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Tanggal Pertemuan</label>
                <input type="date" name="tanggal" class="form-control form-control-sm" value="<?= htmlspecialchars($tanggal) ?>">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-outline-primary btn-sm w-100">Muat / Ubah Absensi</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header fw-semibold">Daftar Kehadiran Tanggal: <?= htmlspecialchars($tanggal) ?></div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="aksi" value="simpan_presensi">
                    <input type="hidden" name="id_matkul" value="<?= $id_matkul ?>">
                    <input type="hidden" name="tanggal" value="<?= htmlspecialchars($tanggal) ?>">

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Pertemuan Ke- (1 s.d. 16)</label>
                            <input type="number" name="pertemuan_ke" min="1" max="16" class="form-control form-control-sm" value="<?= $pertemuan_ke ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Jenis Pertemuan</label>
                            <select name="jenis" class="form-select form-select-sm">
                                <option value="Tatap Muka" <?= $jenis === 'Tatap Muka' ? 'selected' : '' ?>>Tatap Muka</option>
                                <option value="UTS" <?= $jenis === 'UTS' ? 'selected' : '' ?>>UTS</option>
                                <option value="UAS" <?= $jenis === 'UAS' ? 'selected' : '' ?>>UAS</option>
                            </select>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm align-middle">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NPM</th>
                                    <th>Nama Mahasiswa</th>
                                    <th style="width: 155px;">Status Kehadiran</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($mahasiswa as $m):
                                    $idm = $m['id_mahasiswa'];
                                    $cur = $presensi_map[$idm] ?? 'Hadir';
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($m['npm']) ?></td>
                                    <td><?= htmlspecialchars($m['nama']) ?></td>
                                    <td>
                                        <select name="status[<?= $idm ?>]" class="form-select form-select-sm">
                                            <?php foreach (['Hadir', 'Izin', 'Sakit', 'Alpa'] as $opt): ?>
                                            <option value="<?= $opt ?>" <?= $cur === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-save me-1"></i>Simpan / Ubah Absensi
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header fw-semibold">Riwayat Pertemuan (Klik Ubah)</div>
            <div class="card-body table-responsive p-0">
                <table class="table table-bordered table-sm align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>H / I / S / A</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$list_tgl): ?>
                        <tr><td colspan="3" class="text-center text-muted py-2">Belum ada riwayat absensi.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($list_tgl as $rt): ?>
                        <tr>
                            <td><?= htmlspecialchars($rt['tanggal']) ?></td>
                            <td><?= $rt['jml_hadir'] ?>/<?= $rt['jml_izin'] ?>/<?= $rt['jml_sakit'] ?>/<?= $rt['jml_alpa'] ?></td>
                            <td>
                                <a href="?id_matkul=<?= $id_matkul ?>&tanggal=<?= urlencode($rt['tanggal']) ?>" class="btn btn-outline-primary btn-sm py-0 px-2">Ubah</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
