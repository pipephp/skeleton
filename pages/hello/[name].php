<?= template('header', ['title' => 'Hello']) ?>

<h1>Hello, <?= e($params['name']) ?>!</h1>

<p>The <code>[name]</code> part of the file name comes from the URL. Try <a href="/hello/PipePHP">/hello/PipePHP</a>.</p>

<?= template('footer') ?>
