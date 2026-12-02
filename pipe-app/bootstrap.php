<?php

// Runs for every web request (public/index.php) and every command (pipe).

require __DIR__ . '/vendor/autoload.php';

Pipe\views(__DIR__ . '/templates');

// Your config, database connection, ... go here. Keep it cheap: connect lazily.

// Web: serve pages/. On the command line this does nothing.
return Pipe\run(__DIR__ . '/pages', debug: getenv('APP_DEBUG') === '1');
