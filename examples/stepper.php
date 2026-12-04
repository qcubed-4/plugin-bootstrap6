<?php

    require_once __DIR__ . '/qcubed.inc.php';

    use QCubed\Action\ActionParams;
    use QCubed\Action\Server;
    use QCubed\Bootstrap6\Button;
    use QCubed\Bootstrap6\TextBox;
    use QCubed\Project\Control\FormBase;

    /**
     * Provides a multi-step project details form with validation, review, confirmation, and restart behavior.
     *
     * The form manages a simple step-based workflow by creating the required input and navigation controls,
     * validating the project name before review, allowing edits before confirmation, and resetting the flow
     * after completion.
     *
     * @extends FormBase
     */
    class StepperExampleForm extends FormBase
    {
        protected int $step = 0;
        protected string $error = '';
        protected TextBox $projectName;
        protected Button $next;
        protected Button $back;
        protected Button $finish;
        protected Button $restart;

        /**
         * Creates the form controls and navigation buttons for the project details flow.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        protected function formCreate(): void
        {
            $this->projectName = new TextBox($this, 'projectName');
            $this->projectName->setHtmlAttribute('aria-required', 'true');
            $this->projectName->setHtmlAttribute('aria-describedby', 'projectNameError');

            $this->next = $this->createButton('next', 'Continue', 'btn-solid theme-primary', 'showReview');
            $this->back = $this->createButton('back', 'Back', 'btn-outline theme-secondary', 'editDetails');
            $this->finish = $this->createButton('finish', 'Confirm', 'btn-solid theme-primary', 'confirmDetails');
            $this->restart = $this->createButton('restart', 'Start again', 'btn-outline theme-secondary', 'startAgain');
        }

        /**
         * Validates the project name and advances the flow to the review step when the current step is editable.
         *
         * @param ActionParams $params Action parameters supplied by the triggering control.
         *
         * @return void
         */
        protected function showReview(ActionParams $params): void
        {
            if ($this->step !== 0) {
                return;
            }

            $name = trim($this->projectName->Text ?? '');
            if ($name === '') {
                $this->error = 'Enter a project name.';
                $this->projectName->setHtmlAttribute('aria-invalid', 'true');
                $this->projectName->setFocus();
                return;
            }

            $this->projectName->Text = $name;
            $this->projectName->setHtmlAttribute('aria-invalid', null);
            $this->error = '';
            $this->step = 1;
        }

        /**
         * Updates the edit details state by resetting step 1 to step 0.
         *
         * @param ActionParams $params Action parameters for the edit details operation.
         *
         * @return void
         */
        protected function editDetails(ActionParams $params): void
        {
            if ($this->step === 1) {
                $this->step = 0;
            }
        }

        /**
         * Confirms the current details and advances to the next step when applicable.
         *
         * @param ActionParams $params Action parameters for the confirmation action.
         *
         * @return void
         */
        protected function confirmDetails(ActionParams $params): void
        {
            if ($this->step === 1) {
                $this->step = 2;
            }
        }

        /**
         * Restarts the current flow when it is on the restartable step.
         *
         * @param ActionParams $params Action parameters for the current request.
         *
         * @return void
         */
        protected function startAgain(ActionParams $params): void
        {
            if ($this->step === 2) {
                $this->projectName->Text = '';
                $this->step = 0;
            }
        }

        /**
         * Creates a button with the specified identifier, text, CSS class, and click handler.
         *
         * @param string $id Unique identifier for the button.
         * @param string $text Display text assigned to the button.
         * @param string $class CSS class applied to the button.
         * @param string $handler Server-side click handler method name.
         *
         * @return Button The configured button instance.
         * @throws \QCubed\Exception\Caller
         */
        private function createButton(string $id, string $text, string $class, string $handler): Button
        {
            $button = new Button($this, $id);
            $button->Text = $text;
            $button->CssClass = $class;
            $button->onClick(new Server($handler));
            return $button;
        }

        /**
         * Returns the form stylesheet URLs, including the parent styles and Bootstrap assets.
         *
         * @return array Stylesheet URLs required by the form.
         */
        protected function getFormStyles(): array
        {
            return [
                ...parent::getFormStyles(),
                dirname(QCUBED_BASE_URL) . '/qcubed-4/plugin-bootstrap6/assets/bootstrap-6.0.0-alpha.2/dist/css/bootstrap.min.css',
            ];
        }
    }

    StepperExampleForm::run(StepperExampleForm::class, 'stepper.tpl.php');
