<?php
$page_title = 'Kontrol Periode Input Nilai - BAAK';
require_once __DIR__ . '/../includes/database.php';

$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status_input_nilai'] ?? 'Dibuka';
    $mulai  = $_POST['tgl_mulai_nilai'] ?? date('Y-m-d');
    $selesai = $_POST['tgl_selesai_nilai'] ?? date('Y-m-d');
    $ket    = trim($_POST['keterangan'] ?? '');

    $pdo->prepare("UPDATE pengaturan_baak SET status_input_nilai = ?, tgl_mulai_nilai = ?, tgl_selesai_nilai = ?, keterangan = ? WHERE id_pengaturan = 1")
        ->execute([$status, $mulai, $selesai, $ket]);
    $pesan = 'Pengaturan periode input nilai akhir semester berhasil diperbarui oleh BAAK.';
}

$cfg = $pdo->query("SELECT * FROM pengaturan_baak LIMIT 1")->fetch();
$rekap_nilai = $pdo->query("
    SELECT mk.kode_matkul, mk.nama_matkul, u.nama AS nama_dosen, COUNT(na.id_nilai) AS jml_dinilai
    FROM matakuliah mk
    LEFT JOIN users u ON u.id_dosen = mk.id_dosen AND u.role = 'dosen'
    LEFT JOIN nilai_akhir na ON na.id_matkul = mk.id_matkul
    GROUP BY mk.id_matkul
    ORDER BY mk.id_matkul
")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0"><i class="bi bi-shield-lock-fill text-primary me-1"></i>Kontrol Periode Input Nilai (BAAK SIMAT)</h4>
        <small class="text-muted">Otoritas Biro Administrasi Akademik dan Kemahasiswaan (BAAK) Universitas Islam Madura</small>
    </div>
    <span class="badge bg-primary">BAAK UIM</span>
</div>

<?php if ($pesan): ?>
<div class="alert alert-success py-2 small"><?= htmlspecialchars($pesan) ?></div>
<?php endif; ?>

<div class="card mb-3">
    <div class="card-header fw-semibold">Jadwal &amp; Status Pengisian Nilai Akhir Semester</div>
    <div class="card-body">
        <form method="post" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Status Input Nilai Dosen</label>
                <select name="status_input_nilai" class="form-select form-select-sm">
                    <option value="Dibuka" <?= ($cfg['status_input_nilai'] ?? '') === 'Dibuka' ? 'selected' : '' ?>>DIBUKA (Dosen Dapat Input)</option>
                    <option value="Dikunci" <?= ($cfg['status_input_nilai'] ?? '') === 'Dikunci' ? 'selected' : '' ?>>DIKUNCI (Tutup Sementara)</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Tanggal Mulai</label>
                <input type="date" name="tgl_mulai_nilai" class="form-control form-control-sm" value="<?= htmlspecialchars($cfg['tgl_mulai_nilai'] ?? '') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Tanggal Selesai</label>
                <input type="date" name="tgl_selesai_nilai" class="form-control form-control-sm" value="<?= htmlspecialchars($cfg['tgl_selesai_nilai'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Keterangan Pedoman</label>
                <input type="text" name="keterangan" class="form-control form-control-sm" value="<?= htmlspecialchars($cfg['keterangan'] ?? '') ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-save me-1"></i>Simpan</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header fw-semibold">Status Penginputan Nilai oleh Seluruh Dosen Pengampu</div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped table-sm align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Mata Kuliah</th>
                    <th>Dosen Pengampu</th>
                    <th>Mahasiswa Dinilai</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($rekap_nilai as $r): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($r['kode_matkul']) ?></td>
                    <td><?= htmlspecialchars($r['nama_matkul']) ?></td>
                    <td><?= htmlspecialchars($r['nama_dosen'] ?? 'Dosen Pengampu') ?></td>
                    <td><span class="badge bg-<?= $r['jml_dinilai'] > 0 ? 'success' : 'secondary' ?>"><?= $r['jml_dinilai'] ?> Mahasiswa</span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
