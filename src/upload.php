<?php
require __DIR__ . '/includes/session.php';
require_login();
$u = current_user();

$msg = '';
$ok  = false;
$UPLOAD_DIR = __DIR__ . '/uploads';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
    $f = $_FILES['avatar'];

    if ($f['error'] !== UPLOAD_ERR_OK) {
        $msg = 'Upload failed (error code ' . (int)$f['error'] . ').';
    } else {
        // WEAK FILTER (FINDING: unrestricted file upload, A04/CWE-434).
        // Validation trusts ONLY the client-supplied Content-Type header. An
        // attacker intercepts the request in Burp Repeater and changes the
        // part's Content-Type to image/jpeg while the filename stays shell.php.
        // There is NO extension allow-list and NO magic-byte check.
        $allowed = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($f['type'], $allowed, true)) {
            $msg = 'Only JPEG, PNG or GIF images are allowed. (got: '
                 . htmlspecialchars($f['type']) . ')';
        } else {
            // Original filename kept; stored inside the webroot where PHP
            // execution is enabled -> dropping shell.php yields RCE.
            $name = basename($f['name']);
            $dest = $UPLOAD_DIR . '/' . $name;
            if (move_uploaded_file($f['tmp_name'], $dest)) {
                $ok  = true;
                $msg = 'Avatar uploaded.';
                $url = 'uploads/' . rawurlencode($name);
            } else {
                $msg = 'Could not save file.';
            }
        }
    }
}

$page_title = 'Avatar - Acme Portal';
require __DIR__ . '/includes/header.php';
?>
<div class="card" style="max-width:480px">
    <h1>Change avatar</h1>
    <?php if ($msg): ?>
        <p class="<?= $ok ? 'ok' : 'err' ?>"><?= htmlspecialchars($msg) ?></p>
    <?php endif; ?>
    <?php if ($ok): ?>
        <p><img class="avatar" src="<?= htmlspecialchars($url) ?>" alt="avatar"></p>
        <p class="muted">Saved to: <a href="<?= htmlspecialchars($url) ?>"><?= htmlspecialchars($url) ?></a></p>
    <?php endif; ?>
    <form method="post" action="upload.php" enctype="multipart/form-data">
        <label>Choose an image (JPEG / PNG / GIF)</label>
        <input type="file" name="avatar" accept="image/*">
        <input type="submit" value="Upload">
    </form>
    <p class="muted" style="margin-top:12px">Uploaded avatars are served from
       <code>/uploads/</code>.</p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
