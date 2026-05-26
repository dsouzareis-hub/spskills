<?php
require_once __DIR__ . '/app.php';

if (session_status() === PHP_SESSION_NONE) {

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => SESSION_DOMAIN,
        'secure' => SESSION_SECURE,
        'httponly' => true,
        'samesite' => SESSION_SAMESITE
    ]);

    session_start();
}