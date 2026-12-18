<?php
session_start();

if (($_GET['action'] ?? '') === 'logout') {
    $_SESSION = [];
    session_destroy();
    header('Location: ../login.php');
    exit;
}

$iduser = $_POST['idlogin'] ?? '';
$password = $_POST['passlogin'] ?? '';
if (is_string($iduser) && is_string($password) && $iduser !== '' && $password !== ''
    && strlen($password) <= 72 && !str_contains($password, "\0")) {
    try {
        $mysqli = require __DIR__ . '/../database/connect.php';
        $stmt = $mysqli->prepare('SELECT iduser, name, password FROM users WHERE iduser = ?');
        $stmt->bind_param('s', $iduser);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        if ($row && password_verify($password, (string) $row['password'])) {
            session_regenerate_id(true);
            $_SESSION['mylogin_username'] = $row['name'];
            $_SESSION['mylogin_userid'] = $row['iduser'];
            header('Location: ../home.php');
            exit;
        }
    } catch (mysqli_sql_exception $error) {
        $_SESSION['error'] = 'Login tidak tersedia. Coba lagi nanti.';
        header('Location: ../login.php');
        exit;
    }
}

$_SESSION['error'] = 'Salah User ID/password';
header('Location: ../login.php');
