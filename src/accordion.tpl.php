<?php
/** @var \QCubed\Bootstrap6\Accordion $this */
/** @var mixed $_ITEM */

    use QCubed\Html;

?>
<details<?= Html::renderHtmlAttributes($this->sectionAttributes()); ?>>
    <summary class="accordion-header">
        <?php $this->renderHeading($_ITEM); ?>
        <svg class="accordion-icon" viewBox="0 0 16 16" fill="none" stroke="currentColor"
             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M2 5l6 6 6-6"/>
        </svg>
    </summary>
    <div class="accordion-body">
        <?php $this->renderBody($_ITEM); ?>
        <?php $this->renderFooter($_ITEM); ?>
    </div>
</details>
