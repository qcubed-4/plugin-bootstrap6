<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap 6 Labels and badges</title>
    <?php $this->renderStyles(); ?>
</head>
<?php $this->renderBegin(); ?>
<main class="container py-4">
    <h1>Bootstrap 6 Labels and Badges</h1>
    <section class="mb-4">
        <h2>Plain text</h2>
        <dl class="mb-0">
            <dt>Email</dt>
            <dd><?= _r($this->email); ?></dd>
        </dl>
    </section>
    <section class="mb-4">
        <h2>Badge in a heading</h2>
        <h3>Release notes <?= _r($this->headingBadge); ?></h3>
    </section>
    <section class="mb-4">
        <h2>Button with a counter</h2>
        <?= _r($this->notifications); ?>
    </section>
    <section class="mb-4">
        <h2>Positioned badges</h2>
        <div class="d-flex flex-wrap gap-4 pe-4">
            <?= _r($this->inbox); ?>
            <?= _r($this->profile); ?>
        </div>
    </section>
    <section>
        <h2>Badge variants</h2>
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($this->variants as $badge) { ?>
                <?= _r($badge); ?>
            <?php } ?>
        </div>
    </section>
</main>
<?php $this->renderEnd(); ?>
</html>
