<?php $title = 'Hello'; require __DIR__ . '/../../templates/header.php' ?>

<h1>Hello, <?= htmlspecialchars($params['name']) ?>!</h1>

<p>The <code>[name]</code> part of the file name comes from the URL. Try <a href="/hello/PipePHP">/hello/PipePHP</a>.</p>

<?php require __DIR__ . '/../../templates/footer.php' ?>
