<?php require __DIR__ . '/forms-header.inc.php'; ?>

<fieldset class="mb-4">
    <legend>Name</legend>
    <div class="row g-3">
        <div class="col-12 md:col-6">
            <label class="form-label" for="<?= htmlspecialchars($this->firstName->ControlId) ?>"><?= htmlspecialchars($this->firstName->Name) ?></label>
            <?php $field = $this->firstName; require __DIR__ . '/forms-input.inc.php'; ?>
        </div>
        <div class="col-12 md:col-6">
            <label class="form-label" for="<?= htmlspecialchars($this->lastName->ControlId) ?>"><?= htmlspecialchars($this->lastName->Name) ?></label>
            <?php $field = $this->lastName; require __DIR__ . '/forms-input.inc.php'; ?>
        </div>
    </div>
</fieldset>

<fieldset class="mb-4">
    <legend>Address</legend>
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label" for="<?= htmlspecialchars($this->street->ControlId) ?>"><?= htmlspecialchars($this->street->Name) ?></label>
            <?php $field = $this->street; require __DIR__ . '/forms-input.inc.php'; ?>
        </div>
        <div class="col-12 md:col-6">
            <label class="form-label" for="<?= htmlspecialchars($this->city->ControlId) ?>"><?= htmlspecialchars($this->city->Name) ?></label>
            <?php $field = $this->city; require __DIR__ . '/forms-input.inc.php'; ?>
        </div>
        <div class="col-12 md:col-3">
            <label class="form-label" for="<?= htmlspecialchars($this->state->ControlId) ?>"><?= htmlspecialchars($this->state->Name) ?></label>
            <?php $field = $this->state; require __DIR__ . '/forms-input.inc.php'; ?>
        </div>
        <div class="col-12 md:col-3">
            <label class="form-label" for="<?= htmlspecialchars($this->zip->ControlId) ?>"><?= htmlspecialchars($this->zip->Name) ?></label>
            <?php $field = $this->zip; require __DIR__ . '/forms-input.inc.php'; ?>
        </div>
    </div>
</fieldset>

<?php require __DIR__ . '/forms-footer.inc.php'; ?>
