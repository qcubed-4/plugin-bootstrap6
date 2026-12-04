<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap 6 Range and Progress</title>
    <?php $this->renderStyles(); ?>
</head>
<?php $this->renderBegin(); ?>
<main class="container py-4">
    <h1>Bootstrap 6 Range and Progress</h1>
    <nav class="d-flex gap-3 mb-4" aria-label="Related examples">
        <a href="choices.php">Choice controls</a>
        <a href="progress.php">Progress</a>
    </nav>
    <section class="mb-4" style="max-width: 36rem">
        <h2>Live progress</h2>
        <label class="form-label" for="completionAmount">Completion percentage</label>
        <?= _r($this->amount); ?>
        <div class="my-3"><?= _r($this->progress); ?></div>
        <?= _r($this->amountStatus); ?>
    </section>
    <section class="mb-4" style="max-width: 36rem">
        <h2>Theme, decimal step and tick marks</h2>
        <label class="form-label" for="temperature">Temperature setting</label>
        <?= _r($this->temperature); ?>
    </section>
    <section style="max-width: 36rem">
        <h2>Interval selection</h2>
        <div class="mb-3">
            <label class="form-label" for="lowerBound">Lower bound</label>
            <?= _r($this->lower); ?>
        </div>
        <div class="mb-3">
            <label class="form-label" for="upperBound">Upper bound</label>
            <?= _r($this->upper); ?>
        </div>
        <?= _r($this->intervalStatus); ?>
    </section>
</main>
<?php $this->renderEnd(); ?>
</html>
