<?php

/** Run php pipe with the given arguments: [exit code, stdout, stderr]. */
function pipe(string ...$args): array
{
    $proc = proc_open([PHP_BINARY, dirname(__DIR__) . '/pipe', ...$args], [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
    $out = stream_get_contents($pipes[1]);
    $err = stream_get_contents($pipes[2]);

    return [proc_close($proc), $out, $err];
}

it('runs commands/<name>.php with $args', function () {
    expect(pipe('hello'))->toBe([0, "Hello, world!\n", ''])
        ->and(pipe('hello', 'cron'))->toBe([0, "Hello, cron!\n", '']);
});

it('lists the commands and fails on an unknown one', function (array $args) {
    [$code, $out, $err] = pipe(...$args);

    expect($code)->toBe(1)->and($out)->toBe('')->and($err)->toContain('Commands: hello');
})->with([
    'no command' => [[]],
    'unknown' => [['nope']],
    'path outside commands/' => [['../app/bootstrap']],
    'file name' => [['hello.php']],
]);
