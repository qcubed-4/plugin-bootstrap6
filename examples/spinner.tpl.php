<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap 6 Spinner Examples</title>
    <?php $this->renderStyles(); ?>
</head>
<?php $this->renderBegin(); ?>
<main class="container py-4">
    <h1>Bootstrap 6 Spinner</h1>
    <nav class="d-flex gap-3 mb-4" aria-label="Related examples">
        <a href="progress.php">Progress</a>
        <a href="placeholder.php">Placeholder</a>
    </nav>
    <section class="mb-4">
        <h2>Border and grow</h2>
        <div class="d-flex align-items-center gap-3">
            <?= _r($this->border); ?>
            <?= _r($this->growing); ?>
        </div>
    </section>
    <section>
        <h2>Loading button</h2>
        <?= _r($this->loadingButton); ?>
    </section>
</main>
<?php $this->renderEnd(); ?>
</html>
