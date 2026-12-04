<?php

require_once __DIR__ . '/qcubed.inc.php';

use QCubed\Action\ActionParams;
use QCubed\Action\Ajax;
use QCubed\Bootstrap6 as Bs;
use QCubed\Project\Control\FormBase;

class AlertsForm extends FormBase
{
    protected Bs\Alert $notice;
    protected Bs\Alert $success;
    protected Bs\Alert $warning;
    protected Bs\Button $showWarning;
    protected Bs\Button $closeWarning;

    protected function formCreate(): void
    {
        $this->notice = new Bs\Alert($this);
        $this->notice->Text = 'You can review your changes before submitting.';

        $this->success = new Bs\Alert($this);
        $this->success->addCssClass('theme-success');
        $this->success->Text = 'Your changes were saved.';

        $this->warning = new Bs\Alert($this);
        $this->warning->addCssClass('theme-warning');
        $this->warning->Text = 'Review the highlighted fields.';
        $this->warning->Dismissable = true;
        $this->warning->CloseLabel = 'Dismiss warning';

        $this->showWarning = new Bs\Button($this);
        $this->showWarning->Text = 'Show warning';
        $this->showWarning->CssClass = 'btn-solid theme-primary';
        $this->showWarning->onClick(new Ajax('showWarning_Click'));

        $this->closeWarning = new Bs\Button($this);
        $this->closeWarning->Text = 'Close warning';
        $this->closeWarning->CssClass = 'btn-outline theme-secondary';
        $this->closeWarning->onClick(new Ajax('closeWarning_Click'));
    }

    protected function showWarning_Click(ActionParams $params): void
    {
        $this->warning->Visible = true;
    }

    protected function closeWarning_Click(ActionParams $params): void
    {
        $this->warning->close();
    }

    protected function getFormStyles(): array
    {
        return [
            ...parent::getFormStyles(),
            dirname(QCUBED_BASE_URL) . '/qcubed-4/plugin-bootstrap6/assets/bootstrap-6.0.0-alpha.2/dist/css/bootstrap.min.css',
        ];
    }
}

AlertsForm::run(AlertsForm::class, 'alerts.tpl.php');
