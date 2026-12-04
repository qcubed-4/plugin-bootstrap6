<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap 6 Button Examples</title>
    <?php $this->renderStyles(); ?>
</head>
<?php $this->renderBegin(); ?>
<main class="container py-4">
    <h1>Bootstrap 6 Button Examples</h1>
    <nav class="d-flex flex-wrap gap-3 mb-4" aria-label="Related examples">
        <a href="forms.php">Forms</a>
        <a href="list_group.php">List group</a>
    </nav>

    <section class="mb-4">
        <h2>Variants and states</h2>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <?= _r($this->solidButton); ?>
            <?= _r($this->outlineButton); ?>
            <?= _r($this->linkButton); ?>
            <?= _r($this->disabledButton); ?>
            <?= _r($this->toggleButton); ?>
            <?= _r($this->activeToggleButton); ?>
        </div>
    </section>

    <section class="mb-4">
        <h2>Sizes and icons</h2>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <?= _r($this->smallButton); ?>
            <?= _r($this->defaultButton); ?>
            <?= _r($this->largeButton); ?>
            <?= _r($this->iconButton); ?>
        </div>
    </section>

    <section class="mb-4">
        <h2>Button groups</h2>
        <div class="d-flex flex-wrap align-items-start gap-3">
            <div class="btn-group btn-group-divider" role="group" aria-label="Horizontal actions">
                <?= _r($this->firstButton); ?>
                <?= _r($this->secondButton); ?>
                <?= _r($this->thirdButton); ?>
            </div>
            <div class="btn-group-vertical" role="group" aria-label="Vertical actions">
                <?= _r($this->verticalTopButton); ?>
                <?= _r($this->verticalBottomButton); ?>
            </div>
        </div>
    </section>

    <section class="mb-4">
        <h2>QCubed action</h2>
        <div class="d-flex flex-wrap align-items-center gap-3">
            <?= _r($this->ajaxButton); ?>
            <?= _r($this->status); ?>
        </div>
    </section>

    <section>
        <h2>Tooltip</h2>
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($this->tooltipButtons as $button) { ?>
                <?= _r($button); ?>
            <?php } ?>
        </div>
    </section>
</main>
<?php $this->renderEnd(); ?>
</html>
