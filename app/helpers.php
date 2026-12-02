<?php

/** Escape a value for HTML. Pipe never escapes output for you. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Render templates/$name.php and return its HTML. The keys of $vars become variables in the template.
 *
 *     <?= template('header', ['title' => 'Home']) ?>
 */
function template(string $name, array $vars = []): string
{
    ob_start();
    try {
        (static function (): void {
            extract(func_get_arg(1));
            require func_get_arg(0);
        })(dirname(__DIR__) . "/templates/$name.php", $vars);
    } catch (Throwable $e) {
        ob_end_clean();
        throw $e;
    }

    return (string) ob_get_clean();
}
