<?php
    require __DIR__ . '/forms-header.inc.php';

    $otpError = $this->otp->ValidationError;
    $this->otp->setHtmlAttribute('aria-invalid', $otpError ? 'true' : null);
    $this->otp->setHtmlAttribute('aria-describedby', $otpError ? 'demo-otp-help demo-otp-error' : 'demo-otp-help');
?>

<div class="row g-4 align-items-start">
    <div class="col-12 md:col-6 form-field">
        <label class="form-label" for="<?= htmlspecialchars($this->search->ControlId) ?>">Search</label>
        <div class="form-control form-adorn">
            <span class="form-adorn-icon" aria-hidden="true">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 16 16" focusable="false">
                    <circle cx="6.5" cy="6.5" r="4.5"/>
                    <path d="m10 10 4 4" stroke-linecap="round"/>
                </svg>
            </span>
            <?php $this->search->render(); ?>
        </div>
    </div>
    <div class="col-12 md:col-6 form-field">
        <label class="form-label" for="<?= htmlspecialchars($this->domain->ControlId) ?>">Website domain</label>
        <div class="input-group">
            <span id="website-prefix" class="input-group-text">https://</span>
            <?php $this->domain->render(); ?>
        </div>
    </div>
    <div class="col-12 md:col-6 form-field">
        <label class="form-label" for="<?= htmlspecialchars($this->password->ControlId) ?>">Password</label>
        <div class="form-control form-adorn" style="max-inline-size: 24rem;">
            <?php $this->password->render(); ?>
            <button class="btn-icon" type="button" data-demo-password-toggle hidden
                    aria-controls="<?= htmlspecialchars($this->password->ControlId) ?>" aria-label="Show password">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M1 8s2.5-4 7-4 7 4 7 4-2.5 4-7 4-7-4-7-4Z"/>
                    <circle cx="8" cy="8" r="1.5"/>
                </svg>
            </button>
        </div>
        <div style="max-inline-size: 24rem;">
            <div class="strength" id="demo-password-strength" aria-hidden="true"
                 data-bs-strength data-bs-input="#<?= htmlspecialchars($this->password->ControlId) ?>">
                <div class="strength-segment"></div>
                <div class="strength-segment"></div>
                <div class="strength-segment"></div>
                <div class="strength-segment"></div>
            </div>
            <div class="strength-text" role="status"></div>
        </div>
        <div class="form-text" id="demo-password-help">Use a sample password.</div>
    </div>
    <div class="col-12 md:col-6 form-field">
        <label class="form-label" for="<?= htmlspecialchars($this->otp->ControlId) ?>">One-time code</label>
        <div class="otp" data-qcubed-bs6-otp>
            <?php $this->otp->render(); ?>
        </div>
        <div class="form-text" id="demo-otp-help">Try typing or pasting the demo code <strong>012345</strong>.</div>
        <div class="mt-2"><?php $this->resetOtpButton->render(); ?></div>
        <?php if ($otpError) { ?>
            <div id="demo-otp-error" class="invalid-feedback d-block"><?= htmlspecialchars($otpError) ?></div>
        <?php } ?>
    </div>
</div>

<?php if ($this->submitted) { ?>
    <dl class="mt-3">
        <dt>Search</dt>
        <dd><?= htmlspecialchars($this->search->Text) ?></dd>
        <dt>Domain</dt>
        <dd><?= htmlspecialchars($this->domain->Text) ?></dd>
    </dl>
<?php } ?>

<script type="module" src="./forms6.js"></script>
<?php require __DIR__ . '/forms-footer.inc.php'; ?>
