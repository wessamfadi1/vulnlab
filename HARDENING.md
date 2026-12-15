# HARDENING — the patched build for the remediation re-test round

Apply these to produce the "fixed" version of the app, then re-run every test and
show each finding is closed (report section 6). Keep this as a separate branch/copy
so you can demo before/after.

### 9 — Unrestricted upload (the critical one): `src/upload.php`
Do all four:
- **Allow-list the extension** (not a blacklist): accept only `jpg/jpeg/png/gif`.
- **Verify the real content**, not the client header: `finfo_file()` / `getimagesize()`.
- **Randomise the stored filename** (e.g. `bin2hex(random_bytes(16)) . '.jpg'`).
- **Disable execution in the upload dir** — serve uploads from outside the webroot, or
  add to `docker/vulnlab.conf`:
  ```apache
  <Directory /var/www/html/uploads>
      php_admin_flag engine off
      RemoveHandler .php .phtml .php3 .php4 .php5
      Options -Indexes
  </Directory>
  ```

### 5 — SQL injection: `src/search.php`
Use a prepared statement; never concatenate input:
```php
$stmt = $pdo->prepare('SELECT name, descr FROM products WHERE name LIKE ? OR descr LIKE ?');
$like = "%$q%";
$stmt->execute([$like, $like]);
```
Also set `APP_DEBUG=false` and stop echoing raw DB errors.

### 7 / 8 — Stored XSS + HttpOnly: `src/comments.php`, `src/includes/session.php`
- Encode on output: `echo htmlspecialchars($c['body'], ENT_QUOTES, 'UTF-8');`
- `'httponly' => true` in `session_set_cookie_params`; add `'secure' => true` under HTTPS.
- Add a Content-Security-Policy header.

### 6 — IDOR: `src/profile.php`
Ignore attacker-supplied id for non-admins:
```php
$id = (current_user()['role'] === 'admin' && isset($_GET['id']))
    ? (int)$_GET['id'] : (int)current_user()['id'];
```

### 10 — Weak password storage: `db/schema.sql`, `src/login.php`
- Store `password_hash($pw, PASSWORD_DEFAULT)` (bcrypt/argon2), verify with
  `password_verify()`. Drop the `MD5()` from the login query.

### 2 — Hardcoded creds: `src/login.php`
- Remove the HTML comment; delete/disable the seeded `jdoe` QA account.

### 11 — Misconfig: `docker/vulnlab.conf`
- `Options -Indexes` everywhere; move `backup/` out of the webroot entirely; never ship
  `*.bak` or `.env` under the document root.

### 1 — robots.txt: `src/robots.txt`
- Don't list sensitive paths; enforce access control server-side instead of "hiding".

### 3 / 4 — already secure
- Keep the prepared login and the brute-force lockout; cite them as controls that passed.
