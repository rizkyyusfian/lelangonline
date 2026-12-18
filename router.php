<?php
// Route only the demo's pages and static assets when running the PHP development server.
if (PHP_SAPI !== 'cli-server') {
    http_response_code(404);
    exit;
}
$path = rawurldecode(explode('?', $_SERVER['REQUEST_URI'], 2)[0]);
if (in_array($path, [
    '/', '/index.php', '/add.php', '/home.php', '/detail.php', '/login.php', '/register.php',
    '/process/add_process.php', '/process/home_process.php', '/process/detail_process.php',
    '/process/login_process.php', '/process/register_process.php',
], true)) return false;

if (!str_contains($path, '..') && !str_contains($path, '\\')
    && preg_match('#^/(assets|style|folder_item)/[^\x00]+\.(css|js|png|jpe?g|gif|svg|webp|ico|woff2?|ttf|eot)$#iD', $path)
    && is_file(__DIR__ . $path)) return false;

http_response_code(404);
echo 'Not found';
