<?php
require __DIR__ . '/includes/session.php';
require __DIR__ . '/includes/db.php';
require_login();
$u = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['body'])) {
    // Body is stored exactly as received.
    $stmt = $pdo->prepare('INSERT INTO comments (author, body) VALUES (?, ?)');
    $stmt->execute([$u['username'], $_POST['body']]);
    header('Location: comments.php');
    exit;
}

$comments = $pdo->query('SELECT author, body, created FROM comments ORDER BY id DESC')
                ->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'Feedback - Acme Portal';
require __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h1>Leave feedback</h1>
    <form method="post" action="comments.php">
        <label>Your message</label>
        <textarea name="body" rows="3" placeholder="Tell us what you think..."></textarea>
        <input type="submit" value="Post">
    </form>
</div>
<div class="card">
    <h2>Recent feedback</h2>
    <?php foreach ($comments as $c): ?>
        <div style="border-bottom:1px solid var(--line);padding:10px 0">
            <strong><?= htmlspecialchars($c['author']) ?></strong>
            <span class="muted">&middot; <?= htmlspecialchars($c['created']) ?></span>
            <!-- FINDING: stored XSS (A03/CWE-79) - body rendered without encoding -->
            <div><?= $c['body'] ?></div>
        </div>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
