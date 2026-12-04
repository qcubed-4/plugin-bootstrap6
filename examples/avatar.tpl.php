<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap 6 Avatar Examples</title>
    <?php $this->renderStyles(); ?>
</head>
<?php $this->renderBegin(); ?>
<main class="container py-4">
    <h1>Bootstrap 6 Avatars</h1>
    <nav class="d-flex flex-wrap gap-3 mb-4" aria-label="Related examples">
        <a href="labels.php">Labels and badges</a>
        <a href="list_group.php">List group</a>
    </nav>

    <section class="mb-4">
        <h2>Initials, sizes and themes</h2>
        <div class="d-flex flex-wrap align-items-center gap-3">
            <?php foreach ($this->initials as $avatar) { ?>
                <?= _r($avatar); ?>
            <?php } ?>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-3 mt-3">
            <?php foreach ($this->photoSizes as $avatar) { ?>
                <?= _r($avatar); ?>
            <?php } ?>
        </div>
    </section>

    <section class="mb-4">
        <h2>Photo and status</h2>
        <?= _r($this->photoWithStatus); ?>
    </section>

    <section>
        <h2>Team members</h2>
        <div class="avatar-stack">
            <?php foreach ($this->team as $avatar) { ?>
                <?= _r($avatar); ?>
            <?php } ?>
        </div>
    </section>
</main>
<?php $this->renderEnd(); ?>
</html>
