<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap 6 Alerts</title>
    <?php $this->renderStyles(); ?>
</head>
<?php $this->renderBegin(); ?>
<main class="container py-4">
    <h1>Bootstrap 6 Alerts</h1>
    <nav class="mb-4" aria-label="Related examples">
        <a href="toasts.php">Toasts</a>
    </nav>
    <div class="vstack gap-3">
        <?= _r($this->notice); ?>
        <?= _r($this->success); ?>
        <?= _r($this->warning); ?>
    </div>
    <div class="d-flex flex-wrap gap-2 mt-3">
        <?= _r($this->showWarning); ?>
        <?= _r($this->closeWarning); ?>
    </div>
</main>
<?php $this->renderEnd(); ?>
</html>
