<?php
require __DIR__ . '/includes/session.php';
header('Location: ' . (current_user() ? 'dashboard.php' : 'login.php'));
exit;
