<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap 6 Breadcrumbs</title>
    <?php $this->renderStyles(); ?>
</head>
<?php $this->renderBegin(); ?>
<main class="container py-4">
    <h1>Bootstrap 6 Breadcrumbs</h1>
    <nav class="d-flex flex-wrap gap-3 mb-4" aria-label="Related examples">
        <a href="navbar.php">Navbars</a>
        <a href="menu.php">Menus</a>
        <a href="stepper.php">Steppers</a>
    </nav>

    <section class="mb-4">
        <h2>Default chevron</h2>
        <?= _r($this->defaultTrail); ?>
    </section>
    <section>
        <h2>Text separator</h2>
        <?= _r($this->slashTrail); ?>
    </section>
</main>
<?php $this->renderEnd(); ?>
</html>
