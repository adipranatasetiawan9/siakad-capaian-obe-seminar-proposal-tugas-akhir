<?php
require_once __DIR__ . "/../includes/database.php";

$page_title = "Profil Mahasiswa";

$stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE npm = ? LIMIT 1");
$stmt->execute(["2023020100100"]);
$mahasiswa = $stmt->fetch();

if (!$mahasiswa) {
    die("Data mahasiswa tidak ditemukan.");
}

require_once __DIR__ . "/../includes/header.php";
require_once __DIR__ . "/../includes/navbar.php";
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Profil Mahasiswa</h4>
        <small class="text-muted">Program Studi Teknik Informatika</small>
    </div>
    <span class="badge bg-primary">Mahasiswa</span>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">NPM</div>
                <div class="fs-5 fw-bold"><?= htmlspecialchars($mahasiswa["npm"]) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Semester</div>
                <div class="fs-5 fw-bold"><?= htmlspecialchars($mahasiswa["semester"]) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small">Status Akademik</div>
                <div class="fs-5 fw-bold text-success"><?= htmlspecialchars($mahasiswa["status"]) ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header fw-semibold">Biodata Mahasiswa</div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered mb-0">
            <tbody>
                <tr>
                    <th class="table-light" style="width: 220px;">NPM</th>
                    <td><?= htmlspecialchars($mahasiswa["npm"]) ?></td>
                </tr>
                <tr>
                    <th class="table-light">Nama Lengkap</th>
                    <td><?= htmlspecialchars($mahasiswa["nama"]) ?></td>
                </tr>
                <tr>
                    <th class="table-light">Kelas</th>
                    <td><?= htmlspecialchars($mahasiswa["kelas"]) ?></td>
                </tr>
                <tr>
                    <th class="table-light">Semester</th>
                    <td><?= htmlspecialchars($mahasiswa["semester"]) ?></td>
                </tr>
                <tr>
                    <th class="table-light">Email</th>
                    <td><?= htmlspecialchars($mahasiswa["email"]) ?></td>
                </tr>
                <tr>
                    <th class="table-light">Status</th>
                    <td><span class="badge bg-success"><?= htmlspecialchars($mahasiswa["status"]) ?></span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>
