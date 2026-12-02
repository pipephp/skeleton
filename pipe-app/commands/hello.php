<?php

// php pipe hello [name]
// $args holds the arguments after the command name.

echo 'Hello, ' . ($args[0] ?? 'world') . "!\n";
