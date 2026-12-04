    <div class="mt-3">
        <?php $this->button->render(); ?>
    </div>
    <?php if ($this->submitted) { ?>
        <p class="mt-3" role="status">Form submitted successfully.</p>
    <?php } ?>
</main>
<?php $this->renderEnd(); ?>
</html>
