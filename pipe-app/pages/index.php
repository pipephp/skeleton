<?php $title = 'PipePHP'; require __DIR__ . '/../templates/header.php' ?>

<h1>Hello PipePHP!</h1>

<p>Every PHP file in <code>pipe-app/pages/</code> is a URL. This page is <code>pipe-app/pages/index.php</code>.</p>

<ul>
    <li><code>pipe-app/pages/about.php</code> answers <a href="/about">/about</a></li>
    <li><code>pipe-app/pages/hello/[name].php</code> answers <a href="/hello/world">/hello/world</a>, with <code>$params['name']</code></li>
    <li><code>pipe-app/pages/api/time.php</code> answers <a href="/api/time">/api/time</a> with JSON</li>
</ul>

<?php require __DIR__ . '/../templates/footer.php' ?>
