<?php
/** @var \QCubed\Project\Control\TextBox $field Provided by the including form template. */
$error = $field->ValidationError;
$feedbackId = $field->ControlId . '-feedback';

$field->CssClass = $error ? 'form-control is-invalid' : 'form-control';
$field->setHtmlAttribute('aria-invalid', $error ? 'true' : null);
$field->setHtmlAttribute('aria-describedby', $error ? $feedbackId : null);
$field->render();
?>
<?php if ($error) { ?>
    <div id="<?= htmlspecialchars($feedbackId) ?>" class="invalid-feedback d-block"><?= htmlspecialchars($error) ?></div>
<?php } ?>
