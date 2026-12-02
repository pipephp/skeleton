<?php

// Shared setup for the website (public/index.php) and the command line (pipe), so cron jobs
// see exactly what pages see. Put config, a database connection or other services here.
// Keep it cheap: it runs on every request. Connect lazily, and start sessions only in the pages that need them.

require __DIR__ . '/vendor/autoload.php';

// Pipe\render('header.php', [...]) renders templates/header.php; Pipe\e() escapes for HTML.
Pipe\views(__DIR__ . '/templates');
