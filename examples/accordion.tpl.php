<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap 6 Accordion</title>
    <?php $this->renderStyles(); ?>
</head>
<?php $this->renderBegin(); ?>
<main class="container py-4">
    <h1>Bootstrap 6 Accordion</h1>
    <nav class="mb-4" aria-label="Related examples">
        <a href="carousel.php">Carousel</a>
    </nav>
    <section class="mb-4">
        <h2>One section at a time</h2>
        <?= _r($this->exclusive); ?>
    </section>
    <section>
        <h2>Independent sections</h2>
        <?= _r($this->independent); ?>
    </section>
</main>
<?php $this->renderEnd(); ?>
</html>
