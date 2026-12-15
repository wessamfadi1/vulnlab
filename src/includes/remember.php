<?php
// includes/remember.php — Finding #16: Insecure Deserialization /
// PHP Object Injection — A08:2021, CWE-502
//
// Implements a "Remember Me" cookie. VULN: the cookie value is a raw PHP
// serialize() string with NO integrity check (no HMAC/signature) and it is
// unserialize()'d directly from user-controlled input on every page load.
// A class in scope here (Logger) has a __destruct() magic method that
// performs a file write using object properties the attacker fully controls
// -> classic PHP Object Injection gadget -> arbitrary file write.

class Logger
{
    public $logFile = '/tmp/app.log';
    public $logData = 'session refreshed';

    public function __destruct()
    {
        // VULNERABLE: writes attacker-controlled $logData to an
        // attacker-controlled $logFile path with no validation.
        @file_put_contents($this->logFile, $this->logData, FILE_APPEND);
    }
}

function remember_me_set(string $username): void
{
    $logger = new Logger();
    $logger->logData = "login:" . $username . ":" . date('c') . "\n";

    // VULNERABLE: serialize() + plain cookie, no signature/HMAC, no
    // encryption, no integrity check of any kind.
    $payload = serialize($logger);
    setcookie('remember', base64_encode($payload), time() + 86400 * 30, '/');
}

function remember_me_check(): void
{
    if (!isset($_COOKIE['remember'])) {
        return;
    }

    $raw = base64_decode($_COOKIE['remember'], true);
    if ($raw === false) {
        return;
    }

    // VULNERABLE: unserialize() called directly on user-controlled input.
    @unserialize($raw);
}
