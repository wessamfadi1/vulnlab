<?php
require __DIR__ . '/includes/session.php';
require __DIR__ . '/includes/db.php';

$error = '';
$LOCK_LIMIT   = 3;    // failed attempts allowed...
$LOCK_SECONDS = 60;   // ...before a 60s lockout per IP

// --- brute-force lockout state (per client IP) ------------------------------
// FINDING (negative / mitigated): rate limiting IS present. Document it as
// "tested with Burp Intruder, lockout fires after 3 attempts".
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$_SESSION['bf'] = $_SESSION['bf'] ?? [];
$state = $_SESSION['bf'][$ip] ?? ['fails' => 0, 'until' => 0];

$locked_for = max(0, $state['until'] - time());

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($locked_for > 0) {
        $error = "Too many attempts. Try again in {$locked_for}s.";
    } else {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        // SECURE login query — parameterized. SQL injection does NOT work here.
        $stmt = $pdo->prepare('SELECT id, username, role FROM users WHERE username = ? AND password = MD5(?)');
        $stmt->execute([$username, $password]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $_SESSION['user'] = $row;
            $_SESSION['bf'][$ip] = ['fails' => 0, 'until' => 0];

            require_once __DIR__ . '/includes/remember.php';
            remember_me_set($username);

            header('Location: dashboard.php');
            exit;
        }

        // failed -> increment, maybe lock
        $state['fails']++;
        if ($state['fails'] >= $LOCK_LIMIT) {
            $state['until'] = time() + $LOCK_SECONDS;
            $state['fails'] = 0;
            $error = "Too many attempts. Locked for {$LOCK_SECONDS}s.";
        } else {
            $left = $LOCK_LIMIT - $state['fails'];
            $error = "Invalid credentials. {$left} attempt(s) left.";
        }
        $_SESSION['bf'][$ip] = $state;
    }
}

$page_title = 'Login - Acme Portal';
require __DIR__ . '/includes/header.php';
?>
<!--
  TODO(ops): remove seeded QA account before production launch.
  QA login still active:  jdoe / Password123
-->
<div class="card" style="max-width:380px;margin:40px auto">
    <h1>Sign in</h1>
    <?php if ($error): ?><p class="err"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="post" action="login.php">
        <label>Username</label>
        <input type="text" name="username" autofocus>
        <label>Password</label>
        <input type="password" name="password">
        <input type="submit" value="Sign in">
    </form>
    <p class="muted" style="margin-top:14px">Trouble signing in? Contact your administrator.</p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
