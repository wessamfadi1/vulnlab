-- ============================================================================
--  VulnLab database schema + seed data
--  Loaded automatically by MariaDB on first container start.
-- ============================================================================

CREATE DATABASE IF NOT EXISTS vulnlab;
USE vulnlab;

-- ----------------------------------------------------------------------------
--  users
--  FINDING: weak password storage (A02 / CWE-327). Passwords are stored as
--  unsalted MD5. Once the user table is dumped (via webshell or the SQLi
--  endpoint), these feed a hashcat/john cracking write-up.
-- ----------------------------------------------------------------------------
CREATE TABLE users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(64)  NOT NULL UNIQUE,
    password CHAR(32)     NOT NULL,          -- unsalted MD5 (intentionally weak)
    email    VARCHAR(128) NOT NULL,
    role     VARCHAR(16)  NOT NULL DEFAULT 'user',
    bio      TEXT
);

-- Low-priv account whose creds are leaked in the login page source.
--   jdoe / Password123
-- Admin account; password is crackable from rockyou ("sunshine") for the
-- cracking section of the report.
--   admin / sunshine
INSERT INTO users (username, password, email, role, bio) VALUES
  ('jdoe',    MD5('Password123'), 'jdoe@vulnlab.local',    'user',  'QA test account. Please delete before go-live.'),
  ('asmith',  MD5('spring2023'),  'asmith@vulnlab.local',  'user',  'Marketing.'),
  ('bturner', MD5('qwerty123'),   'bturner@vulnlab.local', 'user',  'Support team.'),
  ('admin',   MD5('sunshine'),    'admin@vulnlab.local',   'admin', 'System administrator.');

-- ----------------------------------------------------------------------------
--  comments
--  FINDING: stored XSS (A03 / CWE-79). Body is stored and later rendered
--  without output encoding.
-- ----------------------------------------------------------------------------
CREATE TABLE comments (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    author  VARCHAR(64) NOT NULL,
    body    TEXT        NOT NULL,
    created TIMESTAMP   DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO comments (author, body) VALUES
  ('asmith',  'Loving the new portal, great work team!'),
  ('bturner', 'Where do I update my profile picture?');

-- ----------------------------------------------------------------------------
--  products  (data source for the injectable search endpoint)
--  FINDING: SQL injection (A03 / CWE-89) on search.php via UNION.
-- ----------------------------------------------------------------------------
CREATE TABLE products (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(128) NOT NULL,
    descr TEXT
);

INSERT INTO products (name, descr) VALUES
  ('Starter Plan',      'Entry tier for individuals.'),
  ('Team Plan',         'For small teams up to 10 seats.'),
  ('Enterprise Plan',   'Custom SSO, audit logs, priority support.'),
  ('Support Add-on',    '24/7 phone support bundle.');
