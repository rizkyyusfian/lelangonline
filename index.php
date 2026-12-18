<?php
session_start();
header('Location: ' . (isset($_SESSION['mylogin_userid']) ? 'home.php' : 'login.php'));
exit;
