<?php
require __DIR__ . '/includes/session.php';
require __DIR__ . '/includes/db.php';
require_login();

// FINDING: Broken Access Control / IDOR (A01 / CWE-639).
// The page returns ANY user's profile by id, with no check that the id
// belongs to the logged-in user. Try profile.php?id=4 to read the admin.
$id = isset($_GET['id']) ? (int)$_GET['id'] : (int)current_user()['id'];

$stmt = $pdo->prepare('SELECT id, username, email, role, bio FROM users WHERE id = ?');
$stmt->execute([$id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);

$page_title = 'Profile - Acme Portal';
require __DIR__ . '/includes/header.php';
?>
<div class="card" style="max-width:480px">
    <?php if (!$p): ?>
        <h1>No such user</h1>
    <?php else: ?>
        <h1>Profile #<?= (int)$p['id'] ?></h1>
        <table>
            <tr><th>Username</th><td><?= htmlspecialchars($p['username']) ?></td></tr>
            <tr><th>Email</th><td><?= htmlspecialchars($p['email']) ?></td></tr>
            <tr><th>Role</th><td><?= htmlspecialchars($p['role']) ?></td></tr>
            <tr><th>Bio</th><td><?= htmlspecialchars($p['bio']) ?></td></tr>
        </table>
        <p class="muted" style="margin-top:14px">Viewing user id <?= (int)$p['id'] ?>.</p>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
