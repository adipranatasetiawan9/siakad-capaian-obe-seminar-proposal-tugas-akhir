<?php
session_start();
require_once __DIR__ . '/includes/database.php';

if (isset($_SESSION['user'])) {
    $r = $_SESSION['user']['role'];
    header('Location: ' . ($r === 'mahasiswa' ? '/index.php' : ($r === 'admin' ? '/baak/periode_nilai.php' : '/dosen/index.php')));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $st = $pdo->prepare("SELECT * FROM users WHERE username = ? AND status = 'Aktif' LIMIT 1");
    $st->execute([$username]);
    $user = $st->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = [
            'id_user'      => $user['id_user'],
            'username'     => $user['username'],
            'nama'         => $user['nama'],
            'role'         => $user['role'],
            'id_mahasiswa' => $user['id_mahasiswa'],
            'id_dosen'     => $user['id_dosen'],
        ];
        $r = $user['role'];
        header('Location: ' . ($r === 'mahasiswa' ? '/index.php' : ($r === 'admin' ? '/baak/periode_nilai.php' : '/dosen/index.php')));
        exit;
    } else {
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SIAKAD</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3" style="background-color: #ecf0f5;">

<div class="card" style="max-width: 350px; width: 100%;">
    <div class="card-header fw-bold text-primary">
        <i class="bi bi-lock-fill me-1"></i>Login Sistem
    </div>
    <div class="card-body p-3">
        <?php if ($error): ?>
        <div class="alert alert-danger py-1 px-2 small mb-2"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-2">
                <label class="form-label fw-semibold mb-1">Username</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" id="inpUser" class="form-control" placeholder="Username / NPM" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold mb-1">Password</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="bi bi-key"></i></span>
                    <input type="password" name="password" id="inpPass" class="form-control" placeholder="Password" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">
                <i class="bi bi-box-arrow-in-right me-1"></i>Login
            </button>
        </form>

        <hr class="my-2">
        <div class="d-flex flex-wrap gap-1 justify-content-between">
            <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2" style="font-size: 11px;" onclick="isiAkun('2023020100100','mhs123')">Mahasiswa</button>
            <button type="button" class="btn btn-outline-success btn-sm py-0 px-2" style="font-size: 11px;" onclick="isiAkun('dosen','dosen123')">Dosen 1</button>
            <button type="button" class="btn btn-outline-success btn-sm py-0 px-2" style="font-size: 11px;" onclick="isiAkun('aminollah','dosen123')">Dosen 2</button>
            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" style="font-size: 11px;" onclick="isiAkun('baak','baak123')">BAAK</button>
        </div>
    </div>
</div>

<script>
function isiAkun(u, p) {
    document.getElementById('inpUser').value = u;
    document.getElementById('inpPass').value = p;
}
</script>
</body>
</html>
