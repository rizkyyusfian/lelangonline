<?php
session_start();

$iduser = $_POST['idreg'] ?? '';
$name = $_POST['namereg'] ?? '';
$password = $_POST['passreg'] ?? '';
if (!is_string($iduser) || !is_string($name) || trim($iduser) === '' || trim($name) === ''
    || strlen($iduser) > 45 || strlen($name) > 45) {
    $_SESSION['error'] = 'Isi ID dan nama hingga 45 byte.';
} elseif (!is_string($password) || strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
    $_SESSION['error'] = 'Gunakan kata sandi sepanjang 8 sampai 72 byte.';
} elseif ($password !== ($_POST['passregrepeat'] ?? null)) {
    $_SESSION['error'] = 'Password tidak sama';
} else {
    try {
        $mysqli = require __DIR__ . '/../database/connect.php';
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $mysqli->prepare('INSERT INTO users (iduser, name, password) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $iduser, $name, $hash);
        $stmt->execute();
        $_SESSION['statusReg'] = 'Akun Berhasil Dibuat. Silahkan Login';
        header('Location: ../login.php');
        exit;
    } catch (mysqli_sql_exception $error) {
        $_SESSION['error'] = 'Pendaftaran gagal. Periksa ID atau coba lagi nanti.';
    }
}
header('Location: ../register.php');
