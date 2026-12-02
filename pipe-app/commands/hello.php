<?php // Greet someone: php pipe hello [name]

echo 'Hello, ' . ($args[0] ?? 'world') . "!\n";
