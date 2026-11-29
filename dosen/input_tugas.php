<?php
$page_title = 'Input Tugas Mingguan & Pengurangan Poin';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/database.php';

$user_login = $_SESSION['user'] ?? null;
$id_dosen_login = ($user_login && $user_login['role'] === 'dosen') ? (int)$user_login['id_dosen'] : 0;

if ($id_dosen_login > 0) {
    $st_mk = $pdo->prepare("SELECT id_matkul, kode_matkul, nama_matkul FROM matakuliah WHERE id_dosen = ? ORDER BY id_matkul");
    $st_mk->execute([$id_dosen_login]);
    $daftar_mk = $st_mk->fetchAll();
} else {
    $daftar_mk = $pdo->query("SELECT id_matkul, kode_matkul, nama_matkul FROM matakuliah ORDER BY sumber DESC, id_matkul")->fetchAll();
}

$pesan = '';
$id_matkul = (int)($_GET['id_matkul'] ?? $_POST['id_matkul'] ?? ($daftar_mk[0]['id_matkul'] ?? 0));
$nama_tugas = trim($_GET['nama_tugas'] ?? $_POST['nama_tugas'] ?? 'Tugas Mingguan 1');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'simpan_tugas') {
    $nilai_list  = $_POST['nilai'] ?? [];
    $status_list = $_POST['status_pengumpulan'] ?? [];

    if ($nama_tugas !== '' && $id_matkul > 0) {
        $cek = $pdo->prepare("SELECT id_tugas FROM tugas WHERE id_mahasiswa = ? AND id_matkul = ? AND nama_tugas = ?");
        $upd = $pdo->prepare("UPDATE tugas SET nilai = ?, status_pengumpulan = ? WHERE id_tugas = ?");
        $ins = $pdo->prepare("INSERT INTO tugas (id_mahasiswa, id_matkul, nama_tugas, nilai, status_pengumpulan) VALUES (?, ?, ?, ?, ?)");

        foreach ($nilai_list as $idm => $v) {
            if ($v !== '') {
                $st_kumpul = $status_list[$idm] ?? 'Tepat Waktu';
                $nilai_awal = (float)$v;
                if ($st_kumpul === 'Terlambat') {
                    $nilai_akhir_tgs = max(0, $nilai_awal - 10);
                } elseif ($st_kumpul === 'Tidak Lengkap') {
                    $nilai_akhir_tgs = max(0, $nilai_awal - 15);
                } else {
                    $nilai_akhir_tgs = $nilai_awal;
                }

                $cek->execute([$idm, $id_matkul, $nama_tugas]);
                $idt = $cek->fetchColumn();
                if ($idt) {
                    $upd->execute([$nilai_akhir_tgs, $st_kumpul, $idt]);
                } else {
                    $ins->execute([$idm, $id_matkul, $nama_tugas, $nilai_akhir_tgs, $st_kumpul]);
                }
            }
        }
        $pesan = 'Nilai ' . $nama_tugas . ' (termasuk penyesuaian keterlambatan/kelengkapan) berhasil disimpan.';
    }
}

$mahasiswa = $pdo->query("SELECT id_mahasiswa, npm, nama FROM mahasiswa ORDER BY id_mahasiswa")->fetchAll();
$nilai_map = [];
$st = $pdo->prepare("SELECT id_mahasiswa, nilai, status_pengumpulan FROM tugas WHERE id_matkul = ? AND nama_tugas = ?");
$st->execute([$id_matkul, $nama_tugas]);
foreach ($st->fetchAll() as $r) {
    $nilai_map[$r['id_mahasiswa']] = $r;
}

$daftar_tugas_mk = $pdo->prepare("SELECT nama_tugas, ROUND(AVG(nilai), 1) AS rata FROM tugas WHERE id_matkul = ? GROUP BY nama_tugas ORDER BY nama_tugas");
$daftar_tugas_mk->execute([$id_matkul]);
$rekap_tugas = $daftar_tugas_mk->fetchAll();

require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0"><i class="bi bi-pencil-square text-primary me-1"></i>Input Tugas Harian / Mingguan (Bobot 15%)</h4>
        <small class="text-muted">Tepat Waktu: Nilai penuh &bull; Terlambat: -10 poin &bull; Tidak Lengkap: -15 poin</small>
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
                        <?= htmlspecialchars($mk['kode_matkul']) ?> - <?= htmlspecialchars($mk['nama_matkul']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Judul Tugas Mingguan</label>
                <input type="text" name="nama_tugas" class="form-control form-control-sm" value="<?= htmlspecialchars($nama_tugas) ?>" required>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary btn-sm w-100">Muat Nilai</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header fw-semibold">Penilaian: <?= htmlspecialchars($nama_tugas) ?></div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="aksi" value="simpan_tugas">
                    <input type="hidden" name="id_matkul" value="<?= $id_matkul ?>">
                    <input type="hidden" name="nama_tugas" value="<?= htmlspecialchars($nama_tugas) ?>">

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm align-middle">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NPM</th>
                                    <th>Nama Mahasiswa</th>
                                    <th>Status Pengumpulan</th>
                                    <th style="width: 115px;">Nilai Awal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($mahasiswa as $m):
                                    $idm = $m['id_mahasiswa'];
                                    $cur_val = $nilai_map[$idm]['nilai'] ?? '';
                                    $cur_st  = $nilai_map[$idm]['status_pengumpulan'] ?? 'Tepat Waktu';
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($m['npm']) ?></td>
                                    <td><?= htmlspecialchars($m['nama']) ?></td>
                                    <td>
                                        <select name="status_pengumpulan[<?= $idm ?>]" class="form-select form-select-sm">
                                            <option value="Tepat Waktu" <?= $cur_st === 'Tepat Waktu' ? 'selected' : '' ?>>Tepat Waktu (0 potongan)</option>
                                            <option value="Terlambat" <?= $cur_st === 'Terlambat' ? 'selected' : '' ?>>Terlambat (-10 poin)</option>
                                            <option value="Tidak Lengkap" <?= $cur_st === 'Tidak Lengkap' ? 'selected' : '' ?>>Tidak Lengkap (-15 poin)</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" min="0" max="100" name="nilai[<?= $idm ?>]" class="form-control form-control-sm" value="<?= $cur_val ?>">
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-save me-1"></i>Simpan Nilai Tugas
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header fw-semibold">Daftar Tugas Tersimpan</div>
            <div class="card-body table-responsive p-0">
                <table class="table table-bordered table-sm align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nama Tugas</th>
                            <th>Rata-rata</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$rekap_tugas): ?>
                        <tr><td colspan="3" class="text-center text-muted py-2">Belum ada tugas tersimpan.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($rekap_tugas as $rt): ?>
                        <tr>
                            <td><?= htmlspecialchars($rt['nama_tugas']) ?></td>
                            <td><?= $rt['rata'] ?></td>
                            <td><a href="?id_matkul=<?= $id_matkul ?>&nama_tugas=<?= urlencode($rt['nama_tugas']) ?>" class="btn btn-outline-primary btn-sm py-0 px-2">Ubah</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
