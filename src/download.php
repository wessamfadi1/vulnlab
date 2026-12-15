<?php
// download.php — Finding #13: Path Traversal / LFI — A01:2021, CWE-22
//
// Lets a logged-in user download a "report" from the reports/ folder.
// VULN: the filename comes straight from the user and is concatenated into
// the filesystem path with NO sanitization (no basename(), no allow-list,
// no realpath() containment check). An attacker can walk out of reports/
// with ../ sequences and read any file readable by www-data.

require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/db.php';

if (!current_user()) {
    header('Location: /login.php');
    exit;
}

$reportsDir = __DIR__ . '/reports';

// VULNERABLE: raw user input appended directly to a base path.
$file = isset($_GET['file']) ? $_GET['file'] : 'welcome.txt';
$path = $reportsDir . '/' . $file;

if (!file_exists($path)) {
    http_response_code(404);
    echo "Report not found.";
    exit;
}

header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($file) . '"');
readfile($path); // VULNERABLE: reads whatever $path actually resolved to,
                  // even if traversal escaped $reportsDir entirely.
