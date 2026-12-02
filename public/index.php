<?php

// PHP's built-in server (composer serve) sends every request here: let it serve the real files in public/ itself.
if (PHP_SAPI === 'cli-server' && is_file(__DIR__ . urldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)))) {
    return false;
}

require dirname(__DIR__) . '/pipe-app/bootstrap.php';

// Every PHP file in pipe-app/pages/ is a URL. APP_DEBUG=1 shows exceptions in the browser: never in production.
Pipe\run(dirname(__DIR__) . '/pipe-app/pages', debug: getenv('APP_DEBUG') === '1');
