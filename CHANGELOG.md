# Changelog

All notable changes to `pipe/skeleton`.

## Unreleased

### Added
- Starter project for pipe/framework. Only two directories: `pipe-app/` (pages, commands, templates, setup,
  Composer and `vendor/`) and `public/` (the web root).
- `pipe-app/pipe`: runs `pipe-app/commands/<name>.php` from the terminal or cron, after the same
  `bootstrap.php` as the website.
- Example pages (`/`, `/about`, `/hello/[name]`, `/api/time`, 404 and 500), header and footer templates
  rendered with pipe/view's `Pipe\render()` and escaped with `Pipe\e()`, `composer serve`.
