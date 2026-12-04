<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap 6 Menus</title>
    <?php $this->renderStyles(); ?>
</head>
<?php $this->renderBegin(); ?>
<main class="container py-4">
    <h1>Bootstrap 6 Menus</h1>
    <nav class="d-flex flex-wrap gap-3 mb-4" aria-label="Related examples">
        <a href="navbar.php">Navbars</a>
        <a href="breadcrumb.php">Breadcrumbs</a>
        <a href="stepper.php">Steppers</a>
    </nav>

    <section class="mb-4">
        <h2>Links and an AJAX action</h2>
        <?= _r($this->quickLinks); ?>
        <div class="mt-2"><?= _r($this->status); ?></div>
    </section>
    <section>
        <h2>Nested menu</h2>
        <?= _r($this->components); ?>
    </section>
</main>
<?php $this->renderEnd(); ?>
</html>
