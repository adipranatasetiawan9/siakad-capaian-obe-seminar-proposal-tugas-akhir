<?php
$page_title = 'Format Penilaian & Nilai Komponen';
require_once __DIR__ . '/../includes/database.php';

$pesan = '';
$tipe_pesan = 'success';

$daftar_mk = $pdo->query("SELECT id_matkul, kode_matkul, nama_matkul, sumber FROM matakuliah ORDER BY sumber DESC, id_matkul")->fetchAll();
$id_matkul = (int)($_GET['id_matkul'] ?? $_POST['id_matkul'] ?? ($daftar_mk[0]['id_matkul'] ?? 0));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'simpan_format' && $id_matkul > 0) {
        $bobot_input = [
            'Absensi' => (float)($_POST['bobot_absensi'] ?? 0),
            'Tugas'   => (float)($_POST['bobot_tugas'] ?? 0),
            'UTS'     => (float)($_POST['bobot_uts'] ?? 0),
            'UAS'     => (float)($_POST['bobot_uas'] ?? 0),
        ];
        $total = array_sum($bobot_input);

        if (abs($total - 100) > 0.01) {
            $pesan = 'Total bobot harus 100%. Total saat ini: ' . $total . '%.';
            $tipe_pesan = 'danger';
        } else {
            $del = $pdo->prepare("DELETE FROM format_penilaian WHERE id_matkul = ?");
            $del->execute([$id_matkul]);

            $ins = $pdo->prepare("INSERT INTO format_penilaian (id_matkul, komponen, bobot) VALUES (?, ?, ?)");
            foreach ($bobot_input as $komp => $b) {
                $ins->execute([$id_matkul, $komp, $b]);
            }
            $pesan = 'Format penilaian berhasil disimpan.';
        }
    }

    if ($aksi === 'simpan_nilai' && $id_matkul > 0) {
        $nilai_uts = $_POST['uts'] ?? [];
        $nilai_uas = $_POST['uas'] ?? [];

        $cek = $pdo->prepare("SELECT id_nilai FROM nilai_komponen WHERE id_mahasiswa = ? AND id_matkul = ? AND komponen = ?");
        $upd = $pdo->prepare("UPDATE nilai_komponen SET nilai = ? WHERE id_nilai = ?");
        $ins = $pdo->prepare("INSERT INTO nilai_komponen (id_mahasiswa, id_matkul, komponen, nilai) VALUES (?, ?, ?, ?)");

        foreach ($nilai_uts as $idm => $v) {
            if ($v !== '') {
                $cek->execute([$idm, $id_matkul, 'UTS']);
                $idn = $cek->fetchColumn();
                if ($idn) { $upd->execute([(float)$v, $idn]); }
                else { $ins->execute([$idm, $id_matkul, 'UTS', (float)$v]); }
            }
        }
        foreach ($nilai_uas as $idm => $v) {
            if ($v !== '') {
                $cek->execute([$idm, $id_matkul, 'UAS']);
                $idn = $cek->fetchColumn();
                if ($idn) { $upd->execute([(float)$v, $idn]); }
                else { $ins->execute([$idm, $id_matkul, 'UAS', (float)$v]); }
            }
        }
        $pesan = 'Nilai UTS dan UAS berhasil diperbarui.';
    }
}

$bobot_saat_ini = ['Absensi' => 0, 'Tugas' => 0, 'UTS' => 0, 'UAS' => 0];
$st = $pdo->prepare("SELECT komponen, bobot FROM format_penilaian WHERE id_matkul = ?");
$st->execute([$id_matkul]);
foreach ($st->fetchAll() as $r) {
    $bobot_saat_ini[$r['komponen']] = (float)$r['bobot'];
}

$mahasiswa = $pdo->query("SELECT id_mahasiswa, npm, nama FROM mahasiswa ORDER BY id_mahasiswa")->fetchAll();
$nilai_map = [];
$st = $pdo->prepare("SELECT id_mahasiswa, komponen, nilai FROM nilai_komponen WHERE id_matkul = ?");
$st->execute([$id_matkul]);
foreach ($st->fetchAll() as $r) {
    $nilai_map[$r['id_mahasiswa']][$r['komponen']] = (float)$r['nilai'];
}

$rekap_format = $pdo->query("
    SELECT mk.kode_matkul, mk.nama_matkul, mk.sumber,
           SUM(CASE WHEN fp.komponen='Absensi' THEN fp.bobot ELSE 0 END) AS absensi,
           SUM(CASE WHEN fp.komponen='Tugas' THEN fp.bobot ELSE 0 END) AS tugas,
           SUM(CASE WHEN fp.komponen='UTS' THEN fp.bobot ELSE 0 END) AS uts,
           SUM(CASE WHEN fp.komponen='UAS' THEN fp.bobot ELSE 0 END) AS uas
    FROM matakuliah mk
    LEFT JOIN format_penilaian fp ON fp.id_matkul = mk.id_matkul
    GROUP BY mk.id_matkul
    ORDER BY mk.sumber DESC, mk.id_matkul
")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Format Penilaian &amp; Nilai Komponen</h4>
        <small class="text-muted">Pengaturan persentase bobot penilaian dan input nilai UTS/UAS</small>
    </div>
    <span class="badge bg-secondary">Dosen</span>
</div>

<?php if ($pesan): ?>
<div class="alert alert-<?= $tipe_pesan ?> alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($pesan) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="card mb-3">
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-md-8">
                <label class="form-label fw-semibold">Pilih Mata Kuliah</label>
                <select name="id_matkul" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($daftar_mk as $mk): ?>
                    <option value="<?= $mk['id_matkul'] ?>" <?= $mk['id_matkul'] == $id_matkul ? 'selected' : '' ?>>
                        [<?= htmlspecialchars($mk['sumber']) ?>] <?= htmlspecialchars($mk['kode_matkul']) ?> - <?= htmlspecialchars($mk['nama_matkul']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-outline-primary w-100">Tampilkan Data</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header fw-semibold">Bobot Penilaian Mata Kuliah (%)</div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="aksi" value="simpan_format">
                    <input type="hidden" name="id_matkul" value="<?= $id_matkul ?>">
                    <div class="mb-2">
                        <label class="form-label">Absensi (%)</label>
                        <input type="number" step="0.01" name="bobot_absensi" class="form-control" value="<?= $bobot_saat_ini['Absensi'] ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Tugas (%)</label>
                        <input type="number" step="0.01" name="bobot_tugas" class="form-control" value="<?= $bobot_saat_ini['Tugas'] ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">UTS (%)</label>
                        <input type="number" step="0.01" name="bobot_uts" class="form-control" value="<?= $bobot_saat_ini['UTS'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">UAS (%)</label>
                        <input type="number" step="0.01" name="bobot_uas" class="form-control" value="<?= $bobot_saat_ini['UAS'] ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Bobot Penilaian</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header fw-semibold">Rekap Bobot Seluruh Mata Kuliah</div>
            <div class="card-body table-responsive p-0">
                <table class="table table-bordered table-striped table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Mata Kuliah</th>
                            <th>Sumber</th>
                            <th>Absensi</th>
                            <th>Tugas</th>
                            <th>UTS</th>
                            <th>UAS</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rekap_format as $rf): 
                            $tot = $rf['absensi'] + $rf['tugas'] + $rf['uts'] + $rf['uas'];
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($rf['nama_matkul']) ?></td>
                            <td><span class="badge bg-<?= $rf['sumber'] === 'SIMAT' ? 'primary' : 'secondary' ?>"><?= htmlspecialchars($rf['sumber']) ?></span></td>
                            <td><?= number_format($rf['absensi'], 0) ?>%</td>
                            <td><?= number_format($rf['tugas'], 0) ?>%</td>
                            <td><?= number_format($rf['uts'], 0) ?>%</td>
                            <td><?= number_format($rf['uas'], 0) ?>%</td>
                            <td><strong><?= number_format($tot, 0) ?>%</strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header fw-semibold">Input Nilai UTS &amp; UAS Mahasiswa</div>
    <div class="card-body">
        <form method="post">
            <input type="hidden" name="aksi" value="simpan_nilai">
            <input type="hidden" name="id_matkul" value="<?= $id_matkul ?>">
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>NPM</th>
                            <th>Nama Mahasiswa</th>
                            <th style="width: 140px;">Nilai UTS</th>
                            <th style="width: 140px;">Nilai UAS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($mahasiswa as $m): $idm = $m['id_mahasiswa']; ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($m['npm']) ?></td>
                            <td><?= htmlspecialchars($m['nama']) ?></td>
                            <td>
                                <input type="number" step="0.01" min="0" max="100" name="uts[<?= $idm ?>]" class="form-control form-control-sm" value="<?= $nilai_map[$idm]['UTS'] ?? '' ?>">
                            </td>
                            <td>
                                <input type="number" step="0.01" min="0" max="100" name="uas[<?= $idm ?>]" class="form-control form-control-sm" value="<?= $nilai_map[$idm]['UAS'] ?? '' ?>">
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Nilai UTS &amp; UAS</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
