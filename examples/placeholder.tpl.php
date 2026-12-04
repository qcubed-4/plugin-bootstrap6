<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap 6 Placeholder Examples</title>
    <?php $this->renderStyles(); ?>
</head>
<?php $this->renderBegin(); ?>
<main class="container py-4">
    <h1>Bootstrap 6 Placeholder</h1>
    <nav class="d-flex gap-3 mb-4" aria-label="Related examples">
        <a href="progress.php">Progress</a>
        <a href="spinner.php">Spinner</a>
    </nav>
    <section class="mb-5" style="max-width: 48rem">
        <h2>Card loading state</h2>
        <p>Placeholders reserve space for the photo, title, description, and action while the card loads.</p>
        <div class="row g-3">
            <section class="col-12 sm:col-6 d-flex flex-column">
                <h3 class="h5">Loaded</h3>
                <article class="card flex-grow-1 overflow-hidden">
                    <div class="position-relative flex-shrink-0 overflow-hidden" style="aspect-ratio: 16 / 9">
                        <img src="cat.jpg" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" alt="Cat looking toward the camera">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h4 class="card-title h5">Animal photo gallery</h4>
                        <p class="card-text">Browse the collection and learn how to present images with Bootstrap Carousel.</p>
                        <div class="mt-auto">
                            <a class="btn-solid theme-primary d-inline-flex fg-white" href="carousel.php">View gallery</a>
                        </div>
                    </div>
                </article>
            </section>
            <section class="col-12 sm:col-6 d-flex flex-column">
                <h3 class="h5">Loading</h3>
                <div class="card flex-grow-1 overflow-hidden" aria-hidden="true">
                    <div class="position-relative flex-shrink-0 overflow-hidden" style="aspect-ratio: 16 / 9">
                        <?= _r($this->cardImage); ?>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="mb-2"><?= _r($this->cardTitle); ?></div>
                        <div class="d-flex flex-column gap-1 mb-3">
                            <?php foreach ($this->cardLines as $line) { ?>
                                <?= _r($line); ?>
                            <?php } ?>
                        </div>
                        <div class="mt-auto"><?= _r($this->cardAction); ?></div>
                    </div>
                </div>
            </section>
        </div>
    </section>
    <div style="max-width: 36rem">
        <section class="mb-4">
            <h2>Static</h2>
            <?= _r($this->staticLine); ?>
        </section>
        <section class="mb-4">
            <h2>Wave</h2>
            <?= _r($this->waveLine); ?>
        </section>
        <section>
            <h2>Pulse</h2>
            <?= _r($this->pulseLine); ?>
        </section>
    </div>
</main>
<?php $this->renderEnd(); ?>
</html>
