<?php

require_once __DIR__ . '/qcubed.inc.php';

use QCubed\Bootstrap6\Button;
use QCubed\Bootstrap6\Spinner;
use QCubed\Project\Control\FormBase;

/** Demonstrates standalone spinners and a spinner inside a loading button. */
class SpinnerExampleForm extends FormBase
{
    protected Spinner $border;
    protected Spinner $growing;
    protected Button $loadingButton;

    /**
     * Builds two standalone spinners and a disabled button in a loading state.
     *
     * @return void
     */
    protected function formCreate(): void
    {
        $this->border = new Spinner($this);
        $this->border->addCssClass('fg-primary');

        $this->growing = new Spinner($this);
        $this->growing->setVariant('grow');
        $this->growing->addCssClass('fg-success');

        $this->loadingButton = new Button($this);
        $this->loadingButton->CssClass = 'btn-solid theme-primary';
        $this->loadingButton->Text = 'Loading report…';
        $this->loadingButton->Enabled = false;
        $this->loadingButton->AutoRenderChildren = true;

        $spinner = new Spinner($this->loadingButton);
        $spinner->setSmall();
        $spinner->Text = '';
        $spinner->addCssClass('ms-2');
    }

    /**
     * Adds the Bootstrap stylesheet to the inherited form styles.
     *
     * @return array The stylesheet URLs used by the example.
     */
    protected function getFormStyles(): array
    {
        return [
            ...parent::getFormStyles(),
            dirname(QCUBED_BASE_URL) . '/qcubed-4/plugin-bootstrap6/assets/bootstrap-6.0.0-alpha.2/dist/css/bootstrap.min.css',
        ];
    }
}

SpinnerExampleForm::run(SpinnerExampleForm::class, 'spinner.tpl.php');
