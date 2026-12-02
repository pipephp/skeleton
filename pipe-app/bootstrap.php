<?php

// Runs for every web request (public/index.php) and every command (pipe).

// PHP's built-in server: let it serve the real files in public/ (index.php returns this false to it).
if (PHP_SAPI === 'cli-server' && is_file(dirname(__DIR__) . '/public' . urldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)))) {
    return false;
}

require __DIR__ . '/vendor/autoload.php';

Pipe\views(__DIR__ . '/templates');

// Your config, database connection, ... go here. Keep it cheap: connect lazily.

if (PHP_SAPI !== 'cli') {
    Pipe\run(__DIR__ . '/pages', debug: getenv('APP_DEBUG') === '1'); // APP_DEBUG=1: never in production
}
