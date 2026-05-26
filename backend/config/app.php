<?php
if (!defined('FRONTEND_URL')) {
    define('FRONTEND_URL', getenv('FRONTEND_URL') ?: 'http://localhost');
    define('SESSION_DOMAIN', getenv('SESSION_DOMAIN') ?: null);
    define('SESSION_SECURE', filter_var(
        getenv('SESSION_SECURE') ?: false,
        FILTER_VALIDATE_BOOLEAN
    ));
    define('SESSION_HTTPONLY', filter_var(
        getenv('SESSION_HTTPONLY') ?: true,
        FILTER_VALIDATE_BOOLEAN
    ));
    define('SESSION_SAMESITE', getenv('SESSION_SAMESITE') ?: 'Lax');
}