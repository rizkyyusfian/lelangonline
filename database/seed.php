<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
if (getenv('DB_DATABASE') !== 'p7_lelangonline') {
    fwrite(STDERR, "Set DB_DATABASE=p7_lelangonline to seed the local demo.\n");
    exit(1);
}

$db = require __DIR__ . '/connect.php';
$db->begin_transaction();
try {
    $count = $db->query('SELECT COUNT(*) FROM users')->fetch_row()[0];
    if ($count > 0) {
        $db->rollback();
        echo "Accounts already exist. No records changed.\n";
        exit;
    }
    $user = $db->prepare('INSERT INTO users (iduser,name,password) VALUES (?,?,?)');
    foreach (['seller' => 'Nara Demo', 'bidder_a' => 'Mira Demo', 'bidder_b' => 'Raka Demo'] as $id => $name) {
        // Synthetic owners are read-only. Register a separate account to participate.
        $user->execute([$id, $name, password_hash(bin2hex(random_bytes(24)), PASSWORD_DEFAULT)]);
    }
    $lot = $db->prepare("INSERT INTO items (iduser_owner,name,date_posting,price_initial,status,image_extension)
        VALUES ('seller',?,NOW(),?,?,'svg')");
    $offer = $db->prepare('INSERT INTO biddings (iduser,iditem,price_offer,is_winner) VALUES (?,?,?,?)');
    foreach ([
        ['Kamera Saku', 850000, 'OPEN', 875000, 920000],
        ['Radio Meja', 230000, 'OPEN', 250000, 275000],
        ['Jam Dinding', 120000, 'SOLD', 130000, 155000],
    ] as [$name, $price, $status, $first, $last]) {
        if (!is_file(__DIR__ . "/../folder_item/$name.svg")) throw new RuntimeException('Missing artwork.');
        $lot->execute([$name, $price, $status]);
        $item = $db->insert_id;
        $offer->execute(['bidder_a', $item, $first, 0]);
        $offer->execute(['bidder_b', $item, $last, (int) ($status === 'SOLD')]);
    }
    $db->commit();
    echo "Seeded 3 fictional users, 3 items and 6 bids.\n";
} catch (Throwable $error) {
    $db->rollback();
    fwrite(STDERR, "Seed failed. Check the empty schema and sample illustrations.\n");
    exit(1);
}
