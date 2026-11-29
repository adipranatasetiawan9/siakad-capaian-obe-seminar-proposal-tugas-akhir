<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header('Location: /login.php');
    exit;
}

$role_user = $_SESSION['user']['role'] ?? '';
$uri_now   = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

if ($role_user === 'mahasiswa') {
    if (strpos($uri_now, '/dosen/') === 0 || strpos($uri_now, '/baak/') === 0) {
        header('Location: /index.php');
        exit;
    }
} elseif ($role_user === 'dosen') {
    if ($uri_now === '/' || $uri_now === '/index.php' || strpos($uri_now, '/mahasiswa/') === 0 || strpos($uri_now, '/baak/') === 0) {
        header('Location: /dosen/index.php');
        exit;
    }
} elseif ($role_user === 'admin') {
    if ($uri_now === '/' || $uri_now === '/index.php' || strpos($uri_now, '/mahasiswa/') === 0 || strpos($uri_now, '/dosen/') === 0) {
        header('Location: /baak/periode_nilai.php');
        exit;
    }
}

$page_title = $page_title ?? 'SIAKAD OBE & EWS - UIM';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
