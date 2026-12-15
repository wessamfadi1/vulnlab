<?php
// fetch_avatar.php — Finding #15: SSRF — A10:2021, CWE-918
//
// "Set your avatar from a URL" feature. VULN: the server fetches whatever
// URL the user supplies with NO allow-list, NO scheme restriction, and NO
// check against private/link-local IP ranges. Since this container shares
// a Docker network with vulnlab-db, an attacker can use this to port-scan
// or reach internal services that aren't exposed to the host at all —
// a nice "internal pivot" capstone finding that ties back into the existing
// docker-compose network.

require_once __DIR__ . '/includes/session.php';

if (!current_user()) {
    header('Location: /login.php');
    exit;
}

$result = '';
$url = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['url'])) {
    $url = $_POST['url'];

    // VULNERABLE: no scheme check, no hostname/IP allow-list, no blocking of
    // private ranges (127.0.0.0/8, 169.254.0.0/16, 10.0.0.0/8, container
    // service names like "db"), redirects followed by default.
    $context = stream_context_create(['http' => ['timeout' => 3], 'https' => ['timeout' => 3]]);
    $data = @file_get_contents($url, false, $context);

    if ($data === false) {
        $result = "Could not fetch URL (connection failed, refused, or timed out).";
    } else {
        // Show a snippet back to the user — handy for confirming SSRF since
        // the response content/headers leak straight back into the page.
        $result = substr($data, 0, 2000);
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Set Avatar from URL - Acme Portal</title></head>
<body>
<h1>Set Avatar from URL</h1>
<form method="post">
    <label>Image URL:</label>
    <input type="text" name="url" size="60" value="<?php echo htmlspecialchars($url); ?>">
    <button type="submit">Fetch</button>
</form>
<?php if ($result !== ''): ?>
<h3>Response preview:</h3>
<pre><?php echo htmlspecialchars($result); ?></pre>
<?php endif; ?>
</body>
</html>
