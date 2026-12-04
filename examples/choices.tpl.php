<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap 6 Choice Controls</title>
    <?php $this->renderStyles(); ?>
</head>
<?php $this->renderBegin(); ?>
<main class="container py-4">
    <h1>Bootstrap 6 Choice Controls</h1>
    <nav class="d-flex flex-wrap gap-3 mb-4" aria-label="Related examples">
        <a href="forms.php">Forms</a>
        <a href="buttons.php">Buttons</a>
    </nav>
    <div class="row g-4 mb-4">
        <fieldset class="col-12 md:col-4">
            <legend>Checkboxes</legend>
            <div class="vstack gap-2">
                <?= _r($this->digest); ?>
                <?= _r($this->managed); ?>
            </div>
        </fieldset>
        <div class="col-12 md:col-4">
            <fieldset class="mb-3">
                <legend>Delivery method</legend>
                <div>
                    <?= _r($this->delivery); ?>
                    <?= _r($this->delivery1); ?>
                    <?= _r($this->lockedRadio); ?>
                </div>
            </fieldset>
            <fieldset>
                <legend>Delivery frequency</legend>
                <div>
                    <?= _r($this->frequency); ?>
                </div>
            </fieldset>
        </div>
        <fieldset class="col-12 md:col-4">
            <legend>Switches</legend>
            <div class="vstack gap-2">
                <?= _r($this->notifications); ?>
                <?= _r($this->quietHours); ?>
                <?= _r($this->lockedSwitch); ?>
            </div>
        </fieldset>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-3">
        <?= _r($this->submitButton); ?>
        <?= _r($this->result); ?>
    </div>
</main>
<?php $this->renderEnd(); ?>
</html>
