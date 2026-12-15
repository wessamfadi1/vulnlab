<?php $u = function_exists('current_user') ? current_user() : null; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) : 'Acme Portal' ?></title>
    <style>
        :root { --bg:#0f172a; --card:#1e293b; --ink:#e2e8f0; --muted:#94a3b8; --accent:#38bdf8; --line:#334155; }
        * { box-sizing: border-box; }
        body { margin:0; font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
               background:var(--bg); color:var(--ink); }
        header { background:var(--card); border-bottom:1px solid var(--line); padding:0 24px; }
        nav { display:flex; align-items:center; gap:20px; max-width:960px; margin:0 auto; height:56px; }
        nav a { color:var(--ink); text-decoration:none; font-size:14px; }
        nav a:hover { color:var(--accent); }
        nav .brand { font-weight:700; margin-right:auto; letter-spacing:.3px; }
        nav .brand span { color:var(--accent); }
        main { max-width:960px; margin:32px auto; padding:0 24px; }
        .card { background:var(--card); border:1px solid var(--line); border-radius:12px;
                padding:24px; margin-bottom:20px; }
        h1 { font-size:22px; margin:0 0 16px; }
        h2 { font-size:16px; color:var(--muted); text-transform:uppercase; letter-spacing:.5px; }
        label { display:block; font-size:13px; color:var(--muted); margin:12px 0 4px; }
        input[type=text], input[type=password], input[type=email], textarea {
            width:100%; padding:10px 12px; border-radius:8px; border:1px solid var(--line);
            background:#0b1220; color:var(--ink); font-size:14px; }
        button, input[type=submit] {
            margin-top:16px; background:var(--accent); color:#04222f; border:0; font-weight:600;
            padding:10px 18px; border-radius:8px; cursor:pointer; font-size:14px; }
        .muted { color:var(--muted); font-size:13px; }
        .err { color:#fca5a5; font-size:13px; }
        .ok  { color:#86efac; font-size:13px; }
        table { width:100%; border-collapse:collapse; margin-top:12px; font-size:14px; }
        th, td { text-align:left; padding:8px 10px; border-bottom:1px solid var(--line); }
        th { color:var(--muted); font-weight:600; }
        .avatar { width:72px; height:72px; border-radius:50%; object-fit:cover; border:1px solid var(--line); }
    </style>
</head>
<body>
<header>
    <nav>
        <a class="brand" href="dashboard.php">Acme<span>Portal</span></a>
        <a href="search.php">Search</a>
        <a href="comments.php">Feedback</a>
        <?php if ($u): ?>
            <a href="profile.php?id=<?= (int)$u['id'] ?>">My Profile</a>
            <a href="upload.php">Avatar</a>
            <a href="logout.php">Logout (<?= htmlspecialchars($u['username']) ?>)</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
</header>
<main>
