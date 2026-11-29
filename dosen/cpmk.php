<?php
$page_title = 'Pemetaan CPMK & Capaian OBE';
require_once __DIR__ . '/../includes/database.php';

$pesan = '';
$tipe_pesan = 'success';

$daftar_mk = $pdo->query("SELECT id_matkul, kode_matkul, nama_matkul, sumber FROM matakuliah ORDER BY sumber DESC, id_matkul")->fetchAll();
$id_matkul = (int)($_GET['id_matkul'] ?? $_POST['id_matkul'] ?? ($daftar_mk[0]['id_matkul'] ?? 0));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'tambah_cpmk' && $id_matkul > 0) {
        $kode = trim($_POST['kode'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        if ($kode !== '') {
            $ins = $pdo->prepare("INSERT INTO cpmk (id_matkul, kode, deskripsi) VALUES (?, ?, ?)");
            $ins->execute([$id_matkul, $kode, $deskripsi]);
            $pesan = 'CPMK berhasil ditambahkan.';
        }
    }

    if ($aksi === 'simpan_pemetaan') {
        $id_cpmk = (int)($_POST['id_cpmk'] ?? 0);
        $bobot = [
            'Absensi' => (float)($_POST['p_absensi'] ?? 0),
            'Tugas'   => (float)($_POST['p_tugas'] ?? 0),
            'UTS'     => (float)($_POST['p_uts'] ?? 0),
            'UAS'     => (float)($_POST['p_uas'] ?? 0),
        ];
        if (abs(array_sum($bobot) - 100) > 0.01) {
            $pesan = 'Total bobot pemetaan komponen ke CPMK harus 100%.';
            $tipe_pesan = 'danger';
        } elseif ($id_cpmk > 0) {
            $pdo->prepare("DELETE FROM pemetaan_cpmk WHERE id_cpmk = ?")->execute([$id_cpmk]);
            $ins = $pdo->prepare("INSERT INTO pemetaan_cpmk (id_cpmk, komponen, bobot) VALUES (?, ?, ?)");
            foreach ($bobot as $k => $b) {
                if ($b > 0) {
                    $ins->execute([$id_cpmk, $k, $b]);
                }
            }
            $pesan = 'Pemetaan komponen ke CPMK berhasil disimpan.';
        }
    }

    if ($aksi === 'hitung_obe' && $id_matkul > 0) {
        $aturan = [];
        foreach ($pdo->query("SELECT status, poin FROM aturan_absensi")->fetchAll() as $a) {
            $aturan[$a['status']] = (float)$a['poin'];
        }
        $bobot_mk = [];
        $st = $pdo->prepare("SELECT komponen, bobot FROM format_penilaian WHERE id_matkul = ?");
        $st->execute([$id_matkul]);
        foreach ($st->fetchAll() as $b) {
            $bobot_mk[$b['komponen']] = (float)$b['bobot'];
        }

        $daftar_cpmk = $pdo->prepare("SELECT id_cpmk, kode FROM cpmk WHERE id_matkul = ?");
        $daftar_cpmk->execute([$id_matkul]);
        $list_cpmk = $daftar_cpmk->fetchAll();

        $mahasiswa = $pdo->query("SELECT id_mahasiswa FROM mahasiswa")->fetchAll();
        $cek_obe = $pdo->prepare("SELECT id_capaian FROM capaian_obe WHERE id_mahasiswa = ? AND id_matkul = ? AND cpmk = ?");
        $upd_obe = $pdo->prepare("UPDATE capaian_obe SET nilai_capaian = ? WHERE id_capaian = ?");
        $ins_obe = $pdo->prepare("INSERT INTO capaian_obe (id_mahasiswa, id_matkul, cpmk, nilai_capaian) VALUES (?, ?, ?, ?)");

        foreach ($mahasiswa as $m) {
            $idm = $m['id_mahasiswa'];

            $q = $pdo->prepare("SELECT status, COUNT(*) AS n FROM presensi WHERE id_matkul = ? AND id_mahasiswa = ? GROUP BY status");
            $q->execute([$id_matkul, $idm]);
            $hit = [];
            $tot_p = 0;
            foreach ($q->fetchAll() as $h) {
                $hit[$h['status']] = (int)$h['n'];
                $tot_p += (int)$h['n'];
            }
            $skor_komp = ['Absensi' => 0, 'Tugas' => 0, 'UTS' => 0, 'UAS' => 0];
            $w_abs = $bobot_mk['Absensi'] ?? 15;
            if ($tot_p > 0 && $w_abs > 0) {
                $potong = 0;
                foreach ($aturan as $s => $pt) { $potong += $pt * ($hit[$s] ?? 0); }
                $skor_komp['Absensi'] = (max(0, $w_abs - $potong) / $w_abs) * 100;
            }

            $q = $pdo->prepare("SELECT AVG(nilai) FROM tugas WHERE id_matkul = ? AND id_mahasiswa = ?");
            $q->execute([$id_matkul, $idm]);
            $skor_komp['Tugas'] = (float)($q->fetchColumn() ?? 0);

            foreach (['UTS', 'UAS'] as $k) {
                $q = $pdo->prepare("SELECT nilai FROM nilai_komponen WHERE id_matkul = ? AND id_mahasiswa = ? AND komponen = ?");
                $q->execute([$id_matkul, $idm, $k]);
                $skor_komp[$k] = (float)($q->fetchColumn() ?? 0);
            }

            foreach ($list_cpmk as $cp) {
                $qp = $pdo->prepare("SELECT komponen, bobot FROM pemetaan_cpmk WHERE id_cpmk = ?");
                $qp->execute([$cp['id_cpmk']]);
                $nilai_cpmk = 0;
                foreach ($qp->fetchAll() as $pm) {
                    $nilai_cpmk += ($skor_komp[$pm['komponen']] ?? 0) * ((float)$pm['bobot'] / 100);
                }
                $nilai_cpmk = round($nilai_cpmk, 2);

                $cek_obe->execute([$idm, $id_matkul, $cp['kode']]);
                $idc = $cek_obe->fetchColumn();
                if ($idc) { $upd_obe->execute([$nilai_cpmk, $idc]); }
                else { $ins_obe->execute([$idm, $id_matkul, $cp['kode'], $nilai_cpmk]); }
            }
        }
        $pesan = 'Perhitungan capaian OBE berdasarkan pemetaan CPMK berhasil disinkronkan ke database.';
    }
}

$st = $pdo->prepare("SELECT id_cpmk, kode, deskripsi FROM cpmk WHERE id_matkul = ? ORDER BY id_cpmk");
$st->execute([$id_matkul]);
$cpmk_list = $st->fetchAll();

$pemetaan_map = [];
foreach ($cpmk_list as $cp) {
    $qp = $pdo->prepare("SELECT komponen, bobot FROM pemetaan_cpmk WHERE id_cpmk = ?");
    $qp->execute([$cp['id_cpmk']]);
    foreach ($qp->fetchAll() as $pm) {
        $pemetaan_map[$cp['id_cpmk']][$pm['komponen']] = (float)$pm['bobot'];
    }
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Pemetaan CPMK &amp; Capaian OBE</h4>
        <small class="text-muted">Konfigurasi indikator CPMK dan bobot komponen penilaian</small>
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
                <button type="submit" class="btn btn-outline-primary w-100">Tampilkan CPMK</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header fw-semibold">Tambah CPMK Baru</div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="aksi" value="tambah_cpmk">
                    <input type="hidden" name="id_matkul" value="<?= $id_matkul ?>">
                    <div class="mb-2">
                        <label class="form-label">Kode CPMK</label>
                        <input type="text" name="kode" class="form-control" placeholder="Contoh: CPMK-1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi Capaian</label>
                        <textarea name="deskripsi" class="form-control" rows="2" placeholder="Deskripsi singkat kemampuan mahasiswa"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Tambah CPMK</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Daftar &amp; Pemetaan Bobot CPMK (%)</span>
                <form method="post" class="m-0">
                    <input type="hidden" name="aksi" value="hitung_obe">
                    <input type="hidden" name="id_matkul" value="<?= $id_matkul ?>">
                    <button type="submit" class="btn btn-success btn-sm">Hitung &amp; Sinkronkan Capaian OBE</button>
                </form>
            </div>
            <div class="card-body">
                <?php if (!$cpmk_list): ?>
                    <p class="text-muted mb-0">Belum ada CPMK untuk mata kuliah ini.</p>
                <?php endif; ?>
                <?php foreach ($cpmk_list as $cp): $idc = $cp['id_cpmk']; ?>
                <form method="post" class="border rounded p-2 mb-2 bg-white">
                    <input type="hidden" name="aksi" value="simpan_pemetaan">
                    <input type="hidden" name="id_matkul" value="<?= $id_matkul ?>">
                    <input type="hidden" name="id_cpmk" value="<?= $idc ?>">
                    <div class="mb-2">
                        <strong><?= htmlspecialchars($cp['kode']) ?></strong>
                        <span class="text-muted small">- <?= htmlspecialchars($cp['deskripsi'] ?? '') ?></span>
                    </div>
                    <div class="row g-2 align-items-end">
                        <div class="col-6 col-sm-2">
                            <label class="form-label small mb-1">Absensi</label>
                            <input type="number" step="0.01" name="p_absensi" class="form-control form-control-sm" value="<?= $pemetaan_map[$idc]['Absensi'] ?? 0 ?>">
                        </div>
                        <div class="col-6 col-sm-2">
                            <label class="form-label small mb-1">Tugas</label>
                            <input type="number" step="0.01" name="p_tugas" class="form-control form-control-sm" value="<?= $pemetaan_map[$idc]['Tugas'] ?? 0 ?>">
                        </div>
                        <div class="col-6 col-sm-2">
                            <label class="form-label small mb-1">UTS</label>
                            <input type="number" step="0.01" name="p_uts" class="form-control form-control-sm" value="<?= $pemetaan_map[$idc]['UTS'] ?? 0 ?>">
                        </div>
                        <div class="col-6 col-sm-2">
                            <label class="form-label small mb-1">UAS</label>
                            <input type="number" step="0.01" name="p_uas" class="form-control form-control-sm" value="<?= $pemetaan_map[$idc]['UAS'] ?? 0 ?>">
                        </div>
                        <div class="col-12 col-sm-4">
                            <button type="submit" class="btn btn-outline-primary btn-sm w-100">Simpan Bobot</button>
                        </div>
                    </div>
                </form>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
