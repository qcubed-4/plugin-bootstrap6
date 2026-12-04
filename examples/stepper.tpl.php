<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap 6 Steppers</title>
    <?php $this->renderStyles(); ?>
</head>
<?php $this->renderBegin(); ?>
<main class="container py-4">
    <h1>Bootstrap 6 Steppers</h1>
    <nav class="d-flex flex-wrap gap-3 mb-4" aria-label="Related examples">
        <a href="navbar.php">Navbars</a>
        <a href="breadcrumb.php">Breadcrumbs</a>
        <a href="menu.php">Menus</a>
    </nav>

    <div class="contains-inline mb-4">
        <ol class="stepper sm:stepper-horizontal" aria-label="Project setup progress">
            <?php foreach (['Details', 'Review', 'Complete'] as $index => $label) { ?>
                <li class="stepper-item<?= $index <= $this->step ? ' active' : ''; ?>"<?= $index === $this->step ? ' aria-current="step"' : ''; ?>>
                    <?= htmlspecialchars($label); ?>
                    <?php if ($index < $this->step) { ?><span class="visually-hidden"> (completed)</span><?php } ?>
                </li>
            <?php } ?>
        </ol>
    </div>

    <?php if ($this->step === 0) { ?>
        <section>
            <h2>Project details</h2>
            <div class="mb-3">
                <label class="form-label" for="projectName">Project name</label>
                <?= _r($this->projectName); ?>
                <div id="projectNameError" class="invalid-feedback<?= $this->error !== '' ? ' d-block' : ''; ?>">
                    <?= htmlspecialchars($this->error); ?>
                </div>
            </div>
            <?= _r($this->next); ?>
        </section>
    <?php } elseif ($this->step === 1) { ?>
        <section>
            <h2>Review details</h2>
            <dl>
                <dt>Project name</dt>
                <dd><?= htmlspecialchars($this->projectName->Text ?? ''); ?></dd>
            </dl>
            <div class="d-flex flex-wrap gap-2">
                <?= _r($this->back); ?>
                <?= _r($this->finish); ?>
            </div>
        </section>
    <?php } else { ?>
        <section>
            <h2>Setup complete</h2>
            <p>You confirmed the details for <strong><?= htmlspecialchars($this->projectName->Text ?? ''); ?></strong>.</p>
            <?= _r($this->restart); ?>
        </section>
    <?php } ?>
</main>
<?php $this->renderEnd(); ?>
</html>
