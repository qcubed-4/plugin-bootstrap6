<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap 6 Progress Examples</title>
    <?php $this->renderStyles(); ?>
</head>
<?php $this->renderBegin(); ?>
<main class="container py-4">
    <h1>Bootstrap 6 Progress</h1>
    <nav class="d-flex flex-wrap gap-3 mb-4" aria-label="Related examples">
        <a href="range.php">Range and live progress</a>
        <a href="placeholder.php">Placeholder</a>
        <a href="spinner.php">Spinner</a>
    </nav>
    <div style="max-width: 36rem">
        <?php foreach ($this->examples as $example) { ?>
            <section class="mb-4">
                <h2><?= htmlspecialchars($example['heading']); ?></h2>
                <?= _r($example['progress']); ?>
            </section>
        <?php } ?>
    </div>
</main>
<?php $this->renderEnd(); ?>
</html>
