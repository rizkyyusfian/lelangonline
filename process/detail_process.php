<?php
session_start();
$owner = $_SESSION['mylogin_userid'] ?? null;
$id = (int) ($_GET['iditem'] ?? 0);
$bidder = $_GET['iduser_owner'] ?? '';
if (!$owner || !isset($_POST['btnWin']) || !is_string($bidder)) {
    http_response_code(403);
    exit;
}
$db = require __DIR__ . '/../database/connect.php';
$stmt = $db->prepare("UPDATE items i
    JOIN biddings b ON b.iditem=i.iditem
    LEFT JOIN biddings higher ON higher.iditem=i.iditem AND higher.price_offer>b.price_offer
    SET i.status='SOLD', b.is_winner=1
    WHERE i.iditem=? AND i.iduser_owner=? AND i.status='OPEN'
      AND b.iduser=? AND higher.iduser IS NULL");
$stmt->execute([$id, $owner, $bidder]);
if (!$stmt->affected_rows) {
    http_response_code(403);
    exit;
}
header("Location: ../detail.php?iditem=$id");
