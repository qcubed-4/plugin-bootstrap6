<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap 6 Datepicker Examples</title>
    <?php $this->renderStyles(); ?>
</head>
<?php $this->renderBegin(); ?>
<main class="container py-4">
    <h1>Bootstrap 6 Datepicker</h1>
    <nav class="mb-4" aria-label="Related examples">
        <a href="range.php">Range and live progress</a>
    </nav>
    <div style="max-width: 24rem">
        <div class="mb-3">
            <label class="form-label" for="departure">Departure date</label>
            <?= _r($this->departure); ?>
        </div>
        <div class="mb-3">
            <label class="form-label" for="appointment">Appointment date (Estonian locale)</label>
            <?= _r($this->appointment); ?>
            <div class="form-text">Choose a date in 2026.</div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="stay">Stay dates</label>
            <?= _r($this->stay); ?>
            <div class="form-text">Choose the start and end dates in the calendar.</div>
        </div>
    </div>
    <section class="mb-3">
        <h2 id="inlineDateHeading">Inline calendar with two months</h2>
        <div class="overflow-auto">
            <?= _r($this->inlineDate); ?>
        </div>
    </section>
    <?= _r($this->submit); ?>
    <div class="mt-3"><?= _r($this->result); ?></div>
</main>
<?php $this->renderEnd(); ?>
</html>
