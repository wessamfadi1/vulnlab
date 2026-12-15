<?php
require __DIR__ . '/includes/session.php';
require_login();
$u = current_user();
$page_title = 'Dashboard - Acme Portal';
require __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h1>Welcome back, <?= htmlspecialchars($u['username']) ?></h1>
    <p class="muted">Role: <?= htmlspecialchars($u['role']) ?></p>
    <p>Use the navigation above to manage your profile, upload an avatar, search the
       catalogue, or leave feedback.</p>
</div>
<div class="card">
    <h2>Quick links</h2>
    <ul>
        <li><a href="profile.php?id=<?= (int)$u['id'] ?>">View my profile</a></li>
        <li><a href="upload.php">Change my avatar</a></li>
        <li><a href="search.php">Product search</a></li>
        <li><a href="comments.php">Leave feedback</a></li>
    </ul>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
