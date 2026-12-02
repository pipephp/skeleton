<?php

/**
 * HTTP request to this app, served from public/ by PHP's built-in server (started once per test run).
 *
 * @return array{0: int, 1: array<string, list<string>>, 2: string} status, lower-cased headers, body
 */
function http(string $method, string $target): array
{
    static $port = null;

    if ($port === null) {
        $port = random_int(20000, 40000);
        $public = dirname(__DIR__) . '/public';
        $proc = proc_open(
            [PHP_BINARY, '-S', "127.0.0.1:$port", '-t', $public, "$public/index.php"],
            [1 => ['file', '/dev/null', 'w'], 2 => ['file', '/dev/null', 'w']],
            $pipes
        );
        register_shutdown_function(fn () => proc_terminate($proc));
        set_error_handler(fn () => true); // connection refused while the server boots
        for ($i = 0; $i < 50 && !fsockopen('127.0.0.1', $port); $i++) {
            usleep(100_000);
        }
        restore_error_handler();
    }

    $socket = fsockopen('127.0.0.1', $port, $errno, $errstr, 5);
    fwrite($socket, "$method $target HTTP/1.0\r\nHost: localhost\r\nConnection: close\r\n\r\n");
    $raw = (string) stream_get_contents($socket);
    fclose($socket);

    [$head, $body] = array_pad(explode("\r\n\r\n", $raw, 2), 2, '');
    $lines = explode("\r\n", $head);
    $headers = [];
    foreach (array_slice($lines, 1) as $line) {
        [$name, $value] = array_map('trim', explode(':', $line, 2));
        $headers[strtolower($name)][] = $value;
    }

    return [(int) explode(' ', $lines[0])[1], $headers, $body];
}
