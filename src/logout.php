<?php
require __DIR__ . '/includes/session.php';
unset($_SESSION['user']);
header('Location: login.php');
exit;
