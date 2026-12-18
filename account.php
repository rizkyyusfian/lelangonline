<?php
session_start();
if (isset($_SESSION['mylogin_userid'])) {
    header('Location: home.php');
    exit;
}
$register ??= false;
$title = $register ? 'Create account' : 'Sign in';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $title ?> · Auksien Online</title>
<link rel="stylesheet" href="assets/css/auction.css">
</head>
<body>
<main>
    <section>
        <strong>Auksien Online</strong>
        <h1>From first bid<br>to final sale.</h1>
        <p>List an item, compare offers and select the highest bidder.</p>
    </section>
    <form action="process/<?= $register ? 'register' : 'login' ?>_process.php" method="post">
        <h2><?= $title ?></h2>
        <?php foreach (['error', 'statusReg'] as $key):
            if (!empty($_SESSION[$key])): ?>
            <p role="alert"><?= htmlspecialchars($_SESSION[$key]) ?></p>
        <?php unset($_SESSION[$key]); endif; endforeach; ?>
        <label>User ID<input name="<?= $register ? 'idreg' : 'idlogin' ?>" maxlength="45" autocomplete="username" required></label>
        <?php if ($register): ?>
            <label>Full name<input name="namereg" maxlength="45" autocomplete="name" required></label>
            <label>Password (8–72 bytes)<input name="passreg" type="password" minlength="8" maxlength="72" autocomplete="new-password" required></label>
            <label>Confirm password<input name="passregrepeat" type="password" autocomplete="new-password" required></label>
        <?php else: ?>
            <label>Password<input name="passlogin" type="password" autocomplete="current-password" required></label>
        <?php endif; ?>
        <button><?= $title ?></button>
        <?php if ($register): ?>
            Already registered? <a href="login.php">Sign in</a>
        <?php else: ?>
            New here? <a href="register.php">Create an account</a>
        <?php endif; ?>
    </form>
</main>
</body>
</html>
