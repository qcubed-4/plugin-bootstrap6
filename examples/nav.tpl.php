<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap 6 Tab Examples</title>
    <?php $this->renderStyles(); ?>
</head>
<?php $this->renderBegin(); ?>
<main class="container py-4">
    <h1>Bootstrap 6 Tab Examples</h1>
    <nav class="d-flex flex-wrap gap-3 mb-4" aria-label="Related examples">
        <a href="buttons.php">Buttons</a>
        <a href="list_group.php">List group</a>
    </nav>

    <section class="mb-4">
        <h2>Nav tabs</h2>
        <?= _r($this->nav); ?>
    </section>
    <section class="mb-4">
        <h2>Tabs with buttons</h2>
        <?= _r($this->buttonTabs); ?>
        <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
            <?= _r($this->refreshTabs); ?>
            <?= _r($this->selection); ?>
        </div>
    </section>
    <section class="mb-4">
        <h2>Horizontal pills</h2>
        <?= _r($this->pills); ?>
    </section>
    <section class="mb-4">
        <h2>Vertical pills</h2>
        <?= _r($this->verticalPills); ?>
    </section>
    <section class="mb-4">
        <h2>List group tabs</h2>
        <?= _r($this->listTabs); ?>
    </section>
    <section class="mb-4">
        <h2>Hash links</h2>
        <p><a href="#hashTabsDetails_tab">Open Details via URL fragment</a></p>
        <?= _r($this->hashTabs); ?>
    </section>
    <section>
        <h2>Tabs without animation</h2>
        <?= _r($this->instantTabs); ?>
    </section>
</main>
<?php $this->renderEnd(); ?>
</html>
