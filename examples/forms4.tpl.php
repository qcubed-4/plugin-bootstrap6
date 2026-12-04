<?php require __DIR__ . '/forms-header.inc.php'; ?>

<div class="row g-3">
    <div class="col-12 lg:col-6">
        <div class="row g-2 align-items-start">
            <label class="col-12 sm:col-3 col-form-label" for="<?= htmlspecialchars($this->firstName->ControlId) ?>"><?= htmlspecialchars($this->firstName->Name) ?></label>
            <div class="col-12 sm:col-9">
                <?php $field = $this->firstName; require __DIR__ . '/forms-input.inc.php'; ?>
            </div>
        </div>
    </div>
    <div class="col-12 lg:col-6">
        <div class="row g-2 align-items-start">
            <label class="col-12 sm:col-3 col-form-label" for="<?= htmlspecialchars($this->lastName->ControlId) ?>"><?= htmlspecialchars($this->lastName->Name) ?></label>
            <div class="col-12 sm:col-9">
                <?php $field = $this->lastName; require __DIR__ . '/forms-input.inc.php'; ?>
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="row g-2 align-items-start">
            <label class="col-12 sm:col-3 col-form-label" for="<?= htmlspecialchars($this->street->ControlId) ?>"><?= htmlspecialchars($this->street->Name) ?></label>
            <div class="col-12 sm:col-9">
                <?php $field = $this->street; require __DIR__ . '/forms-input.inc.php'; ?>
            </div>
        </div>
    </div>
    <div class="col-12 lg:col-6">
        <div class="row g-2 align-items-start">
            <label class="col-12 sm:col-3 col-form-label" for="<?= htmlspecialchars($this->city->ControlId) ?>"><?= htmlspecialchars($this->city->Name) ?></label>
            <div class="col-12 sm:col-9">
                <?php $field = $this->city; require __DIR__ . '/forms-input.inc.php'; ?>
            </div>
        </div>
    </div>
    <div class="col-12 lg:col-6">
        <div class="row g-2 align-items-start">
            <label class="col-12 sm:col-3 col-form-label" for="<?= htmlspecialchars($this->state->ControlId) ?>"><?= htmlspecialchars($this->state->Name) ?></label>
            <div class="col-12 sm:col-9">
                <?php $field = $this->state; require __DIR__ . '/forms-input.inc.php'; ?>
            </div>
        </div>
    </div>
    <div class="col-12 lg:col-6">
        <div class="row g-2 align-items-start">
            <label class="col-12 sm:col-3 col-form-label" for="<?= htmlspecialchars($this->zip->ControlId) ?>"><?= htmlspecialchars($this->zip->Name) ?></label>
            <div class="col-12 sm:col-9">
                <?php $field = $this->zip; require __DIR__ . '/forms-input.inc.php'; ?>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/forms-footer.inc.php'; ?>
