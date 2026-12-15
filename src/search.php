<?php
require __DIR__ . '/includes/session.php';
require __DIR__ . '/includes/db.php';
require_login();

// FINDING: SQL injection (A03 / CWE-89).
// The search term is concatenated straight into the query. Two displayed
// columns -> UNION extraction of the user table, e.g.:
//    foo' UNION SELECT username, password FROM users-- -
// Also fully sqlmap-able:  sqlmap -u '.../search.php?q=foo' --cookie=... --dump
$q = $_GET['q'] ?? '';
$rows = [];
$sqlError = '';

if ($q !== '') {
    $sql = "SELECT name, descr FROM products WHERE name LIKE '%$q%' OR descr LIKE '%$q%'";
    $res = $mysqli->query($sql);
    if ($res === false) {
        $sqlError = $mysqli->error;   // verbose errors (aids injection) — A05
    } else {
        while ($r = $res->fetch_assoc()) { $rows[] = $r; }
    }
}

$page_title = 'Search - Acme Portal';
require __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h1>Product search</h1>
    <form method="get" action="search.php">
        <label>Search the catalogue</label>
        <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="e.g. plan">
        <input type="submit" value="Search">
    </form>

    <?php if ($sqlError): ?>
        <p class="err">Query error: <?= htmlspecialchars($sqlError) ?></p>
    <?php endif; ?>

    <?php if ($q !== ''): ?>
        <table>
            <tr><th>Name</th><th>Description</th></tr>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['name']) ?></td>
                    <td><?= htmlspecialchars($r['descr']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows && !$sqlError): ?>
                <tr><td colspan="2" class="muted">No matches.</td></tr>
            <?php endif; ?>
        </table>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
