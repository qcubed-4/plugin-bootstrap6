<?php require __DIR__ . '/forms-header.inc.php'; ?>

<div class="d-flex flex-wrap gap-3 mb-3">
    <div class="flex-fill">
        <label class="form-label" for="<?= htmlspecialchars($this->firstName->ControlId) ?>"><?= htmlspecialchars($this->firstName->Name) ?></label>
        <?php $field = $this->firstName; require __DIR__ . '/forms-input.inc.php'; ?>
    </div>
    <div class="flex-fill">
        <label class="form-label" for="<?= htmlspecialchars($this->lastName->ControlId) ?>"><?= htmlspecialchars($this->lastName->Name) ?></label>
        <?php $field = $this->lastName; require __DIR__ . '/forms-input.inc.php'; ?>
    </div>
</div>
<div class="d-flex flex-wrap gap-3 mb-3">
    <div class="flex-fill">
        <label class="form-label" for="<?= htmlspecialchars($this->street->ControlId) ?>"><?= htmlspecialchars($this->street->Name) ?></label>
        <?php $field = $this->street; require __DIR__ . '/forms-input.inc.php'; ?>
    </div>
</div>
<div class="d-flex flex-wrap gap-3 mb-3">
    <div class="flex-fill">
        <label class="form-label" for="<?= htmlspecialchars($this->city->ControlId) ?>"><?= htmlspecialchars($this->city->Name) ?></label>
        <?php $field = $this->city; require __DIR__ . '/forms-input.inc.php'; ?>
    </div>
    <div class="flex-fill">
        <label class="form-label" for="<?= htmlspecialchars($this->state->ControlId) ?>"><?= htmlspecialchars($this->state->Name) ?></label>
        <?php $field = $this->state; require __DIR__ . '/forms-input.inc.php'; ?>
    </div>
    <div class="flex-fill">
        <label class="form-label" for="<?= htmlspecialchars($this->zip->ControlId) ?>"><?= htmlspecialchars($this->zip->Name) ?></label>
        <?php $field = $this->zip; require __DIR__ . '/forms-input.inc.php'; ?>
    </div>
</div>

<?php require __DIR__ . '/forms-footer.inc.php'; ?>
