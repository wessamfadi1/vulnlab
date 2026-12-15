<?php
// ping.php — Finding #14: OS Command Injection — A03:2021, CWE-78
//
// "Admin network diagnostics" tool. Meant to let an admin ping a host from
// inside the container. VULN: the host parameter is concatenated directly
// into a shell command with no escaping and no input validation, so shell
// metacharacters (; | & $() ``) let an attacker run arbitrary commands.
// This is a standalone RCE path, independent of the file-upload RCE.

require_once __DIR__ . '/includes/session.php';

if (!current_user()) {
    header('Location: /login.php');
    exit;
}

// Intentionally NOT checking current_user()['role'] === 'admin' here either —
// broken access control lets ANY logged-in user reach this "admin" tool.
// (Feel free to treat that as part of this finding or note it as a second,
// related IDOR/BAC issue in your write-up.)

$output = '';
$host = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['host'])) {
    $host = $_POST['host'];

    // VULNERABLE: raw, unescaped user input built into a shell command string.
    $cmd = "ping -c 1 " . $host;
    $output = shell_exec($cmd . " 2>&1");
}
?>
<!DOCTYPE html>
<html>
<head><title>Network Diagnostics - Acme Portal</title></head>
<body>
<h1>Network Diagnostics</h1>
<form method="post">
    <label>Host to ping:</label>
    <input type="text" name="host" value="<?php echo htmlspecialchars($host); ?>">
    <button type="submit">Ping</button>
</form>
<?php if ($output !== ''): ?>
<pre><?php echo htmlspecialchars($output); ?></pre>
<?php endif; ?>
</body>
</html>
