<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap 6 Dialog Examples</title>
    <?php $this->renderStyles(); ?>
</head>
<?php $this->renderBegin(); ?>
<main class="container py-4">
    <h1>Bootstrap 6 Dialog</h1>
    <nav class="d-flex flex-wrap gap-3 mb-4" aria-label="Related examples">
        <a href="alerts.php">Alerts</a>
        <a href="toasts.php">Toasts</a>
    </nav>
    <div class="d-flex flex-wrap gap-2 mb-3">
        <?= _r($this->openInformation); ?>
        <?= _r($this->openConfirmation); ?>
    </div>
    <p class="form-text">Both modal dialogs blur the page behind them. Click outside the information dialog to close it. Use Cancel, Confirm, or Escape to close the confirmation dialog.</p>
    <?= _r($this->status); ?>
    <section class="mt-4">
        <h2>Sizes and behavior</h2>
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($this->variants as $variant) { ?>
                <?= _r($variant['trigger']); ?>
            <?php } ?>
        </div>
    </section>
    <?php foreach ($this->variants as $variant) { ?>
        <?= _r($variant['dialog']); ?>
    <?php } ?>
    <?= _r($this->information); ?>
    <?= _r($this->confirmation); ?>
</main>
<?php $this->renderEnd(); ?>
</html>
