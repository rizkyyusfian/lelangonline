<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
$owner = $_SESSION['mylogin_userid'] ?? null;
if (!$owner) {
    http_response_code(403);
    exit;
}
function rejectUpload(string $message): never {
    $_SESSION['statusAdd'] = $message;
    header('Location: ../add.php');
    exit;
}
$name = trim((string) ($_POST['itemname'] ?? ''));
$price = filter_input(INPUT_POST, 'itemprice', FILTER_VALIDATE_INT);
$file = $_FILES['itempicture'] ?? [];
if (!preg_match('/^[\pL\pN _-]{1,45}$/uD', $name) || $price < 1 || $price > 1000000000
    || ($file['error'] ?? 1) !== UPLOAD_ERR_OK || $file['size'] > 5000000) {
    rejectUpload('Check item name, price and image (maximum 5 MB).');
}
$type = @getimagesize($file['tmp_name'])[2] ?? null;
$ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png'][$type] ?? null;
if (!$ext) rejectUpload('Choose a JPEG or PNG image.');
$db = require __DIR__ . '/../database/connect.php';
$folder = __DIR__ . '/../folder_item';
if (!is_dir($folder) && !mkdir($folder, 0755)) rejectUpload('Upload directory unavailable.');
$path = "$folder/$name.$ext";
$output = @fopen($path, 'xb');
if (!$output) rejectUpload('Choose another item name.');
try {
    $written = stream_copy_to_stream(fopen($file['tmp_name'], 'rb'), $output);
    fclose($output);
    if ($written !== $file['size']) throw new RuntimeException();
    $stmt = $db->prepare("INSERT INTO items(iduser_owner,name,date_posting,price_initial,status,image_extension)
                          VALUES(?,?,?,?,'OPEN',?)");
    $stmt->execute([$owner, $name, date('Y-m-d H:i:s'), $price, $ext]);
} catch (Throwable $error) {
    unlink($path);
    rejectUpload('Could not save item.');
}
$_SESSION['statusAdd'] = 'Item successfully added.';
header('Location: ../home.php');
