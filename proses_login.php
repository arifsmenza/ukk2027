<?php
session_start();
require_once 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['login'])) {
    header("Location: index.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    $_SESSION['error'] = "Username dan password wajib diisi.";
    header("Location: index.php");
    exit;
}

$sql = "SELECT id_user, nama_lengkap, username, password, role, status_aktif 
        FROM tb_user 
        WHERE username = ? 
        LIMIT 1";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    $_SESSION['error'] = "Username tidak ditemukan.";
    header("Location: index.php");
    exit;
}

// Cek status aktif
if ((int)$user['status_aktif'] !== 1) {
    $_SESSION['error'] = "Akun Anda sedang nonaktif. Hubungi administrator.";
    header("Location: index.php");
    exit;
}

// Verifikasi password (mendukung hash maupun plaintext pada data awal)
$passwordValid = password_verify($password, $user['password']) || hash_equals($user['password'], $password);

if (!$passwordValid) {
    $_SESSION['error'] = "Password yang Anda masukkan salah.";
    header("Location: index.php");
    exit;
}

// Regenerate session ID untuk mencegah session fixation
session_regenerate_id(true);

$_SESSION['login']        = true;
$_SESSION['id_user']      = $user['id_user'];
$_SESSION['nama_lengkap'] = $user['nama_lengkap'];
$_SESSION['username']     = $user['username'];
$_SESSION['role']         = strtolower(trim($user['role']));

switch ($_SESSION['role']) {
    case 'admin':
        header("Location: admin/index.php");
        break;
    case 'petugas':
        header("Location: petugas/index.php");
        break;
    case 'owner':
        header("Location: owner/index.php");
        break;
    default:
        session_unset();
        session_destroy();
        session_start();
        $_SESSION['error'] = "Role akun tidak dikenali.";
        header("Location: index.php");
        break;
}
exit;