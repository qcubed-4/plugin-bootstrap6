<?php

    require_once __DIR__ . '/qcubed.inc.php';

    use QCubed\Action\ActionParams;
    use QCubed\Action\Ajax;
    use QCubed\Bootstrap6\Button;
    use QCubed\Bootstrap6\Checkbox;
    use QCubed\Bootstrap6\Dialog;
    use QCubed\Bootstrap6\Event\DialogHidden;
    use QCubed\Bootstrap6\Event\DialogShown;
    use QCubed\Control\Label;
    use QCubed\Project\Control\FormBase;

    /**
     * Demonstrates dialog configuration and lifecycle handling within a form.
     *
     * The form presents informational, confirmation, modal, non-modal, scrollable,
     * fullscreen, responsive, and themed dialog variants. It also shows how dialog
     * visibility can be controlled through declarative triggers and AJAX callbacks,
     * while updating form status in response to dialog events and confirmation input.
     */
    class DialogExampleForm extends FormBase
    {
        protected Dialog $information;
        protected Dialog $confirmation;
        protected Button $openInformation;
        protected Button $openConfirmation;
        protected Label $status;
        protected Checkbox $emailUpdates;
        /** @var list<array{dialog: Dialog, trigger: Button}> */
        protected array $variants = [];

        /**
         * Creates a declaratively opened dialog and an AJAX confirmation dialog.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        protected function formCreate(): void
        {
            $this->information = new Dialog($this, 'informationDialog');
            $this->information->setTitle('About this dialog');
            $this->information->setHeaderTheme('info');
            $this->information->setModal(true);
            $this->information->setBackdrop(true);
            $this->information->setBackdropBlur(12);
            $this->information->Text = 'Click the blurred background outside this dialog, or press Escape, to close it.';
            $this->information->addCssClass('dialog-sm');

            $this->openInformation = new Button($this, 'openInformation');
            $this->openInformation->Text = 'Open information dialog';
            $this->openInformation->CssClass = 'btn-outline theme-secondary';
            $this->openInformation->setHtmlAttribute('data-bs-toggle', 'dialog');
            $this->openInformation->setHtmlAttribute('data-bs-target', '#informationDialog');

            $this->confirmation = new Dialog($this, 'confirmationDialog');
            $this->confirmation->setTitle('Confirm preferences');
            $this->confirmation->setBackdrop('static');
            $this->confirmation->setHeaderTheme('primary');
            $this->confirmation->AutoRenderChildren = true;
            $this->confirmation->HtmlEntities = false;
            $this->confirmation->Text = '<p>Confirm to save your example preferences.</p>';

            $this->emailUpdates = new Checkbox($this->confirmation, 'emailUpdates');
            $this->emailUpdates->Text = 'Send me email updates';
            $this->emailUpdates->Checked = true;
            $this->emailUpdates->PreferredRenderMethod = 'render';

            $this->confirmation->addAction(new DialogShown(), new Ajax('dialogShown'));
            $this->confirmation->addAction(new DialogHidden(), new Ajax('dialogHidden'));

            $cancel = $this->confirmation->addFooterButton('Cancel');
            $cancel->setHtmlAttribute('data-bs-dismiss', 'dialog');
            $cancel->setHtmlAttribute('autofocus', 'autofocus');

            $confirm = $this->confirmation->addFooterButton('Confirm', 'confirmPreferences');
            $confirm->CssClass = 'btn-solid theme-primary';
            $confirm->onClick(new Ajax('confirm'));

            $this->openConfirmation = new Button($this, 'openConfirmation');
            $this->openConfirmation->Text = 'Open confirmation dialog';
            $this->openConfirmation->CssClass = 'btn-solid theme-primary';
            $this->openConfirmation->onClick(new Ajax('openConfirmation'));

            $this->status = new Label($this, 'dialogStatus');
            $this->status->Text = 'Ready';
            $this->status->setHtmlAttribute('role', 'status');

            $this->createVariant('largeDialog', 'Large · slide down', 'dialog-lg dialog-slide-down', 'success');
            $this->createVariant('wideDialog', 'Extra large · slide up', 'dialog-xl dialog-slide-up', 'warning');
            $this->createVariant('extraWideDialog', 'Extra extra large · instant', 'dialog-2xl dialog-instant', 'accent');
            $this->createVariant('fullscreenDialog', 'Fullscreen', 'dialog-fullscreen', 'primary');
            $this->createVariant('responsiveDialog', 'Fullscreen below large', 'lg-down:dialog-fullscreen', 'info');

            $nonModal = $this->createVariant('nonModalDialog', 'Non-modal', '', 'secondary');
            $nonModal->setModal(false);
            $nonModal->Text = 'You can still interact with the rest of the page while this dialog is open.';

            $scrollable = $this->createVariant('scrollableDialog', 'Scrollable body', 'dialog-scrollable', 'info');
            $scrollable->HtmlEntities = false;
            $scrollable->Text = '<p>The content scrolls while the title and close button stay visible.</p>'
                . str_repeat('<p>Review the available settings and configuration options for this project.</p>', 24)
                . '<p>End of the scrollable content.</p>';

            $swap = $this->information->addFooterButton('Go to confirmation');
            $swap->setHtmlAttribute('data-bs-toggle', 'dialog');
            $swap->setHtmlAttribute('data-bs-target', '#confirmationDialog');

        }

        /**
         * Builds a dialog variant and its declarative Bootstrap trigger.
         *
         * @param string $id The dialog control ID.
         * @param string $title The example title and trigger label.
         * @param string $classes Bootstrap modifiers for the dialog.
         * @param string $theme The header color theme.
         *
         * @return Dialog The configured variant for additional options or content.
         * @throws \QCubed\Exception\Caller
         */
        private function createVariant(string $id, string $title, string $classes, string $theme): Dialog
        {
            $dialog = new Dialog($this, $id);
            $dialog->setTitle($title);
            $dialog->setHeaderTheme($theme);
            $dialog->Text = 'Use the close button or press Escape to return to the examples.';
            $dialog->addCssClass($classes);
            $close = $dialog->addFooterButton('Close');
            $close->setHtmlAttribute('data-bs-dismiss', 'dialog');

            $trigger = new Button($this);
            $trigger->Text = $title;
            $trigger->CssClass = 'btn-outline theme-secondary';
            $trigger->setHtmlAttribute('data-bs-toggle', 'dialog');
            $trigger->setHtmlAttribute('data-bs-target', '#' . $id);

            $this->variants[] = ['dialog' => $dialog, 'trigger' => $trigger];
            return $dialog;
        }

        /**
         * Opens the confirmation dialog after the button's AJAX request.
         *
         * @param ActionParams $params The action parameters for the open button.
         * @return void
         */
        protected function openConfirmation(ActionParams $params): void
        {
            $this->confirmation->show($params->Control->ControlId);
        }

        /**
         * Reports that the confirmation dialog has finished opening.
         *
         * @param ActionParams $params The event parameters, including the trigger ID when available.
         * @return void
         */
        protected function dialogShown(ActionParams $params): void
        {
            $this->status->Text = $params->Param
                ? 'Dialog opened from ' . $params->Param . '.'
                : 'Dialog opened.';
        }

        /**
         * Records confirmation and requests that the browser close the dialog.
         *
         * @param ActionParams $params The confirm button's action parameters.
         * @return void
         */
        protected function confirm(ActionParams $params): void
        {
            $this->status->Text = 'Preferences confirmed. Email updates: ' . ($this->emailUpdates->Checked ? 'on.' : 'off.');
            $this->confirmation->hide();
        }

        /**
         * Reports that the dialog closed, retaining the confirmation result when present.
         *
         * @param ActionParams $params The dialog lifecycle event parameters.
         * @return void
         */
        protected function dialogHidden(ActionParams $params): void
        {
            $this->status->Text = str_starts_with($this->status->Text ?? '', 'Preferences confirmed.')
                ? $this->status->Text . ' Dialog closed.'
                : 'Dialog closed.';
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

    DialogExampleForm::run(DialogExampleForm::class, 'dialog.tpl.php');
