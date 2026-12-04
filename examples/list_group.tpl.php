<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap 6 List Group Example</title>
    <?php $this->renderStyles(); ?>
</head>
<?php $this->renderBegin(); ?>
<main class="container py-4">
    <h1>Bootstrap 6 List Group</h1>
    <nav class="d-flex flex-wrap gap-3 mb-4" aria-label="Related examples">
        <a href="forms.php">Forms</a>
        <a href="buttons.php">Buttons</a>
    </nav>

    <div class="row g-4 align-items-start">
        <section class="col-12 md:col-7">
            <h2>Contacts</h2>
            <div class="mb-3"><?= _r($this->pager); ?></div>
            <?= _r($this->lg); ?>
            <div class="mt-3"><?= _r($this->paginator); ?></div>
        </section>

        <section class="col-12 md:col-5">
            <h2>Selected contact</h2>
            <?= _r($this->lblClicked); ?>
        </section>
    </div>
</main>
<?php $this->renderEnd(); ?>
</html>
