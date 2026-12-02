# Changelog

All notable changes to `pipe/skeleton`.

## v0.1.0 — 2026-12-02

### Added
- Starter project for pipe/framework. Only two directories: `pipe-app/` (pages, commands, templates, setup,
  Composer and `vendor/`) and `public/` (the web root).
- `pipe-app/pipe`: runs `pipe-app/commands/<name>.php` from the terminal or cron with pipe/framework's
  `Pipe\command()`, after the same `bootstrap.php` as the website. `php pipe` lists the commands.
- `public/index.php` is one line; the web root can be renamed (`public_html/`) without code changes.
- Example pages (`/`, `/about`, `/hello/[name]`, `/api/time`, 404 and 500), header and footer templates
  rendered with pipe/view's `Pipe\render()` and escaped with `Pipe\e()`, `composer serve`.
