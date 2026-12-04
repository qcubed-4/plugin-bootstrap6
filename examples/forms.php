<?php

    require_once __DIR__ . '/qcubed.inc.php';

    use QCubed\Action\Ajax;
    use QCubed\Action\Server;
    use QCubed\Bootstrap6\Bootstrap;
    use QCubed\Bootstrap6\TextBox as BootstrapTextBox;
    use QCubed\Project\Application;
    use QCubed\Project\Control\Button;
    use QCubed\Project\Control\FormBase;
    use QCubed\Project\Control\TextBox;

    /**
     * Defines a demonstration form that builds either a standard address form or
     * Bootstrap-styled input controls depending on the active template.
     *
     * The form initializes text inputs, submit handling, optional one-time-code
     * behavior, Bootstrap assets, and AJAX-based reset support for the OTP field.
     * Submission clears sensitive values, validates the demo OTP code when present,
     * and records whether the form was successfully submitted.
     */
    class SampleForm extends FormBase
    {
        protected TextBox $firstName;
        protected TextBox $lastName;
        protected TextBox $street;
        protected TextBox $city;
        protected TextBox $state;
        protected TextBox $zip;
        protected BootstrapTextBox $search;
        protected BootstrapTextBox $domain;
        protected BootstrapTextBox $password;
        protected BootstrapTextBox $otp;
        protected Button $resetOtpButton;
        protected Button $button;
        protected bool $submitted = false;

        /**
         * Creates and configures the form controls for the current template.
         *
         * Initializes either the specialized Bootstrap input controls for the forms6
         * template or the standard text fields for the default form layout, then adds
         * the submit button and binds it to the server-side submit handler.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        protected function formCreate(): void
        {
            if (basename($this->HtmlIncludeFilePath) === 'forms6.tpl.php') {
                $this->search = new BootstrapTextBox($this);
                $this->search->TextMode = 'search';
                $this->search->CssClass = 'form-ghost';
                $this->search->UseWrapper = false;
                $this->search->Placeholder = 'Search terms';

                $this->domain = new BootstrapTextBox($this);
                $this->domain->CssClass = 'form-control';
                $this->domain->UseWrapper = false;
                $this->domain->Placeholder = 'example.com';
                $this->domain->setHtmlAttribute('aria-describedby', 'website-prefix');

                $this->password = new BootstrapTextBox($this);
                $this->password->TextMode = BootstrapTextBox::PASSWORD;
                $this->password->CssClass = 'form-ghost';
                $this->password->UseWrapper = false;
                $this->password->setHtmlAttribute('aria-describedby', 'demo-password-help');

                $this->otp = new BootstrapTextBox($this);
                $this->otp->CssClass = 'otp-input';
                $this->otp->UseWrapper = false;
                $this->otp->MaxLength = 6;
                $this->otp->setHtmlAttribute('inputmode', 'numeric');
                $this->otp->setHtmlAttribute('autocomplete', 'one-time-code');
                $this->otp->setHtmlAttribute('aria-describedby', 'demo-otp-help');

                $this->createResetOtpButton();
            } else {
                $this->firstName = new TextBox($this);
                $this->firstName->Name = t('First Name');
                $this->firstName->Required = true;

                $this->lastName = new TextBox($this);
                $this->lastName->Name = t('Last Name');

                $this->street = new TextBox($this);
                $this->street->Name = t('Street');

                $this->city = new TextBox($this);
                $this->city->Name = t('City');

                $this->state = new TextBox($this);
                $this->state->Name = t('State');

                $this->zip = new TextBox($this);
                $this->zip->Name = t('Postal Code');
            }

            $this->button = new Button($this);
            $this->button->Text = t('Submit');
            $this->button->CssClass = 'btn-solid theme-primary';
            $this->button->onClick(new Server('submit'));
        }

        /**
         * Returns the stylesheet URLs required by the form.
         *
         * Extends the parent form stylesheet list with the Bootstrap 6 CSS asset used
         * by this form.
         *
         * @return array<int, string> Stylesheet URLs to include for rendering the form.
         */
        protected function getFormStyles(): array
        {
            return [
                ...parent::getFormStyles(),
                dirname(QCUBED_BASE_URL) . '/qcubed-4/plugin-bootstrap6/assets/bootstrap-6.0.0-alpha.2/dist/css/bootstrap.min.css',
            ];
        }

        /**
         * Performs final form setup before rendering.
         *
         * Ensures OTP-related controls are prepared when present, including disabling
         * browser autocomplete where appropriate, creating a missing reset button for
         * restored forms, loading required Bootstrap JavaScript, and initializing the
         * OTP control on the client.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        protected function formPreRender(): void
        {
            parent::formPreRender();
            if (isset($this->otp)) {
                $this->domain->setHtmlAttribute('autocomplete', 'off');
                $this->password->setHtmlAttribute('autocomplete', 'new-password');
                // A form restored from an older request may predate the reset button.
                if (!isset($this->resetOtpButton)) {
                    $this->createResetOtpButton();
                }
                Bootstrap::loadJS($this->otp);
                Application::executeControlCommand($this->otp->ControlId, 'qcubedBs6Otp', BOOTSTRAP_6_MODULE_URL);
            }
        }

        /**
         * Creates and configures the OTP reset button.
         *
         * Initializes the button control, sets its display text and styling, disables
         * validation for the reset action, and binds the AJAX click handler used to
         * reset the OTP code.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        private function createResetOtpButton(): void
        {
            $this->resetOtpButton = new Button($this);
            $this->resetOtpButton->Text = 'Reset code via AJAX';
            $this->resetOtpButton->CssClass = 'btn-outline theme-secondary';
            $this->resetOtpButton->CausesValidation = false;
            $this->resetOtpButton->onClick(new Ajax('resetOtp'));
        }

        /**
         * Resets the OTP control value.
         *
         * Clears the current OTP text and marks the control as modified so the cleared
         * value is included in subsequent processing.
         *
         * @return void
         */
        protected function resetOtp(): void
        {
            $this->otp->Text = '';
            $this->otp->markAsModified();
        }

        /**
         * Handles form submission and validates the optional OTP code.
         *
         * Clears the password and OTP fields when OTP input is present, resets any previous
         * OTP validation error, and accepts only an empty code or the demo code 012345.
         * Marks the form as submitted only when validation succeeds.
         *
         * @return void
         */
        protected function submit(): void
        {
            $this->submitted = false;
            if (isset($this->otp)) {
                $this->password->Text = '';
                $code = $this->otp->Text;
                $this->otp->Text = '';
                $this->otp->ValidationError = '';
                if ($code !== '' && $code !== '012345') {
                    $this->otp->ValidationError = 'Enter the demo code 012345.';
                    return;
                }
            }

            $this->submitted = true;
        }
    }

    $formName = Application::instance()->context()->queryStringItem('formName');
    if (!in_array($formName, ['forms1', 'forms2', 'forms3', 'forms4', 'forms5', 'forms6'], true)) {
        $formName = 'forms1';
    }

    SampleForm::run(SampleForm::class, $formName . '.tpl.php');
