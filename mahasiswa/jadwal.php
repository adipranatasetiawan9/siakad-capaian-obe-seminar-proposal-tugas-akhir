<?php
$page_title = 'Jadwal Perkuliahan';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/database.php';

$data_jadwal = $pdo->query("
    SELECT mk.kode_matkul, mk.hari, mk.jam, mk.nama_matkul, mk.ruang, mk.sumber, d.nama AS nama_dosen
    FROM matakuliah mk
    JOIN dosen d ON d.id_dosen = mk.id_dosen
    ORDER BY FIELD(mk.hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'), mk.jam
")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Jadwal Perkuliahan</h4>
        <small class="text-muted">Teknik Informatika A23 - Semester 7</small>
    </div>
    <span class="badge bg-primary">Aktif</span>
</div>

<div class="card">
    <div class="card-header fw-semibold">Jadwal Mingguan Mata Kuliah</div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Kode</th>
                    <th>Mata Kuliah</th>
                    <th>Dosen Pengampu</th>
                    <th>Ruang</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data_jadwal as $j): ?>
                <tr>
                    <td><?= htmlspecialchars($j['hari'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($j['jam'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($j['kode_matkul'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($j['nama_matkul']) ?></td>
                    <td><?= htmlspecialchars($j['nama_dosen']) ?></td>
                    <td><?= htmlspecialchars($j['ruang'] ?? '-') ?></td>
                    <td><span class="badge bg-success">Aktif</span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
