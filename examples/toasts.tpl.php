<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap 6 Toast Examples</title>
    <?php $this->renderStyles(); ?>
</head>
<?php $this->renderBegin(); ?>
<main class="container py-4">
    <h1>Bootstrap 6 Toasts</h1>
    <nav class="mb-4" aria-label="Related examples">
        <a href="alerts.php">Alerts</a>
    </nav>
    <section aria-labelledby="toastVariantsHeading">
        <h2 id="toastVariantsHeading">Variants and placement</h2>
        <p>Open both toasts to see them stack. The primary toast closes after five seconds.</p>
        <div class="d-flex flex-wrap gap-2 mb-3">
            <?= _r($this->showSaved); ?>
            <?= _r($this->showReview); ?>
        </div>
        <div class="mb-3" style="max-width: 20rem">
            <label class="form-label" for="toastPlacement">Toast placement</label>
            <select class="form-select" id="toastPlacement">
                <?php foreach (\QCubed\Bootstrap6\ToastContainer::PLACEMENTS as $name => $classes) { ?>
                    <option value="<?= htmlspecialchars($classes); ?>"<?= $name === 'bottom-end' ? ' selected' : ''; ?>>
                        <?= htmlspecialchars(ucfirst(str_replace('-', ' ', $name))); ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="position-relative bg-1 border rounded-3" style="min-height: 18rem">
            <?= _r($this->stack); ?>
        </div>
    </section>
</main>
<script>
    document.getElementById('toastPlacement').addEventListener('change', event => {
        const stack = document.getElementById('toastPreviewStack');
        const placement = event.currentTarget.value;
        stack.classList.remove(...stack.dataset.qcubedToastPlacement.split(' '));
        stack.classList.add(...placement.split(' '));
        stack.dataset.qcubedToastPlacement = placement;
    });
</script>
<?php $this->renderEnd(); ?>
</html>
