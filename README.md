# pipe/skeleton

A starter project for [pipe/framework](https://github.com/pipephp/framework): every PHP file in `pipe-app/pages/`
is a URL, and every PHP file in `pipe-app/commands/` is a command for the terminal and cron.

Requires PHP 8.2 or newer and Composer.

```sh
git clone https://github.com/pipephp/skeleton my-app
cd my-app/pipe-app
composer install
composer serve          # http://localhost:8000
```

## What's inside

```text
my-app/
├── pipe-app/               your application: everything except the web root
│   ├── bootstrap.php       setup for the website and the commands; serves the pages
│   ├── pipe                the command runner: php pipe <command>
│   ├── commands/
│   │   └── hello.php       php pipe hello [name]
│   ├── pages/              one file per URL
│   │   ├── index.php       /
│   │   ├── about.php       /about
│   │   ├── hello/[name].php  /hello/world, $params['name'] = "world"
│   │   ├── api/time.php    /api/time, JSON
│   │   ├── 404.php         unknown URLs
│   │   └── 500.php         errors
│   ├── templates/          header.php, footer.php: require them from a page
│   ├── composer.json
│   └── vendor/             installed by Composer
└── public/                 the web root: rename it to whatever your host uses (public_html/, htdocs/)
    ├── index.php
    ├── .htaccess
    └── assets/app.css
```

## Pages

Create a file in `pipe-app/pages/` and it is a URL. There is nothing to register. `[name]` in a file or folder
name is a URL parameter, available as `$params['name']`. Routing rules, 404 and 500 handling and debug mode
are described in the [pipe/framework README](https://github.com/pipephp/framework#routing).

```php
<?php // pipe-app/pages/users/[id].php
$title = 'User';
require __DIR__ . '/../../templates/header.php';
?>
<h1>User <?= htmlspecialchars($params['id']) ?></h1>
<?php require __DIR__ . '/../../templates/footer.php' ?>
```

Templates are plain PHP files that pages `require`. They see the page's variables, such as `$title`. Output is
never escaped for you: use `htmlspecialchars()`. For `Pipe\render()` and `Pipe\e()`, install
[pipe/view](https://github.com/pipephp/view).

## Commands and cron

`php pipe <command> [args...]`, run in `pipe-app/`, runs `commands/<command>.php`. A `:` in the name is a folder:
`php pipe user:create admin` runs `commands/user/create.php` with `$args = ['admin']`.

```php
<?php // Daily report: php pipe report:daily [Y-m-d]

$day = $args[0] ?? date('Y-m-d', strtotime('yesterday'));
echo "Report for $day\n";
```

`php pipe` with no command lists them all, with the `//` comment on each file's first line as its description.
A command fails with `exit(<code>)` or by throwing; the error goes to stderr and the exit code is not 0.
`pipe` itself is two lines: it requires `bootstrap.php` and calls `Pipe\command()` from pipe/framework.

Commands run `bootstrap.php` first, just like the website, so they use the same config and database.
`pipe` finds its files from its own location, so cron can call it from any directory:

```cron
# every day at 06:00
0 6 * * * php /var/www/my-app/pipe-app/pipe report:daily >> /var/log/my-app-cron.log 2>&1
```

To keep a long job from overlapping with itself, wrap it in `flock -n /tmp/my-app-report.lock php ...`.

## Setup: pipe-app/bootstrap.php

Anything pages or commands need goes in `bootstrap.php`, for example config, a database connection
or other PipePHP packages (`composer require` them in `pipe-app/`). Only pipe/framework is installed;
add what you need:

| Package | Gives you |
|---|---|
| [pipe/view](https://github.com/pipephp/view) | `Pipe\render('header.php', [...])`, `Pipe\e()` |
| [pipe/request](https://github.com/pipephp/request) | `request()->get('q')`, `->post()`, `->json()` |
| [pipe/response](https://github.com/pipephp/response) | `response()->json([...])->send()`, redirects |
| [pipe/config](https://github.com/pipephp/config) | `Pipe\config('app.name')` |
| [pipe/session](https://github.com/pipephp/session) | lazy, secure sessions |
| [pipe/sql](https://github.com/pipephp/sql) | lazy PDO access |
| [pipe/migrations](https://github.com/pipephp/migrations) | `php pipe migrations`: copy `vendor/pipe/migrations/commands/migrations.php` into `commands/` |

It runs on every request and every command, so keep it cheap: connect lazily, and start sessions only
in the pages that use them. Its last line, `return Pipe\run(...)`, serves the pages to web requests and does
nothing on the command line. `public/index.php` is nothing but `return require` of `bootstrap.php`: the `return`
lets PHP's built-in server send the files in the web root itself.

## Production

Point the web server's document root at `public/` (or your host's `public_html/`), never at the project folder.
If the web root is not next to `pipe-app/`, fix the one path in its `index.php`. Nothing in `pipe-app/`
is reachable from the web.

- **Apache:** `public/.htaccess` sends every request that is not a real file to `index.php`.
- **nginx:**

  ```nginx
  root /var/www/my-app/public;
  location / {
      try_files $uri /index.php$is_args$args;
  }
  location = /index.php {
      include fastcgi_params;
      fastcgi_param SCRIPT_FILENAME $document_root/index.php;
      fastcgi_pass unix:/run/php/php-fpm.sock;
  }
  ```

Set `APP_DEBUG=1` only on your own machine: it shows exceptions in the browser.

## License

MIT
