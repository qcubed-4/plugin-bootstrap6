<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap 6 Carousel</title>
    <?php $this->renderStyles(); ?>
</head>
<?php $this->renderBegin(); ?>
<main class="container py-4">
    <h1>Bootstrap 6 Carousel</h1>
    <nav class="mb-4" aria-label="Related examples">
        <a href="accordion.php">Accordion</a>
    </nav>
    <section class="mb-4" style="max-width: 32rem">
        <h2>Photo gallery</h2>
        <?= _r($this->gallery); ?>
    </section>
    <section style="max-width: 32rem">
        <h2>Autoplay with a custom interval</h2>
        <p>The first photo stays for 7 seconds. The following photos stay for 4 seconds each.</p>
        <?= _r($this->autoplayGallery); ?>
    </section>
</main>
<?php $this->renderEnd(); ?>
</html>
