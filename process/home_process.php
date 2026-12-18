<?php
session_start();
$owner = $_SESSION['mylogin_userid'] ?? null;
$id = (int) ($_GET['iditem'] ?? 0);
if (!$owner || (!isset($_POST['btnCancel']) && !isset($_POST['btnOpen']))) {
    http_response_code(403);
    exit;
}
[$from, $to] = isset($_POST['btnCancel']) ? ['OPEN', 'CANCEL'] : ['CANCEL', 'OPEN'];
$db = require __DIR__ . '/../database/connect.php';
$stmt = $db->prepare('UPDATE items SET status=? WHERE iditem=? AND iduser_owner=? AND status=?');
$stmt->execute([$to, $id, $owner, $from]);
if (!$stmt->affected_rows) {
    http_response_code(403);
    exit;
}
header('Location: ../home.php');
