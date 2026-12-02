<?= template('header', ['title' => 'PipePHP']) ?>

<h1>Hello PipePHP!</h1>

<p>Every PHP file in <code>pages/</code> is a URL. This page is <code>pages/index.php</code>.</p>

<ul>
    <li><code>pages/about.php</code> answers <a href="/about">/about</a></li>
    <li><code>pages/hello/[name].php</code> answers <a href="/hello/world">/hello/world</a>, with <code>$params['name']</code></li>
    <li><code>pages/api/time.php</code> answers <a href="/api/time">/api/time</a> with JSON</li>
</ul>

<?= template('footer') ?>
