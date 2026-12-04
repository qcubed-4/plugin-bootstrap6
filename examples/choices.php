<?php

    require_once __DIR__ . '/qcubed.inc.php';

    use QCubed\Action\ActionParams;
    use QCubed\Action\Server;
    use QCubed\Bootstrap6 as Bs;
    use QCubed\Control\Label;
    use QCubed\Project\Control\FormBase;

    /**
     * Defines a form for selecting and displaying notification, delivery, frequency,
     * and quiet-hour preference values.
     *
     * The form builds a set of Bootstrap-styled checkbox, switch, radio-list, button,
     * and status-label controls. It includes enabled and disabled choices, applies
     * theme-specific styling, handles submission through a server-side click action,
     * and loads the Bootstrap stylesheet required by the controls.
     */
    class ChoicesForm extends FormBase
    {
        protected Bs\Checkbox $digest;
        protected Bs\Checkbox $managed;
        protected Bs\Checkbox $notifications;
        protected Bs\Checkbox $quietHours;
        protected Bs\Checkbox $lockedSwitch;
        protected Bs\RadioList $delivery;
        protected Bs\RadioList $delivery1;
        protected Bs\RadioList $frequency;
        protected Bs\RadioList $lockedRadio;
        protected Bs\Button $submitButton;
        protected Label $result;

        /**
         * Creates and configures the form controls for selecting notification and delivery preferences.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        protected function formCreate(): void
        {
            $this->digest = new Bs\Checkbox($this, 'digest');
            $this->digest->Text = 'Include a weekly digest';
            $this->digest->Checked = true;
            $this->digest->addCssClass('theme-success');

            $this->managed = new Bs\Checkbox($this, 'managed');
            $this->managed->Text = 'Managed by your organization';
            $this->managed->Checked = true;
            $this->managed->Enabled = false;

            $this->delivery = new Bs\RadioList($this, 'delivery');
            $this->delivery->addItem('Email', 'email', true);

            $this->delivery1 = new Bs\RadioList($this, 'delivery1');
            $this->delivery1->addItem('In-app only', 'in-app');
            $this->delivery1->addCssClass('theme-warning');

            $this->frequency = new Bs\RadioList($this, 'frequency');
            $this->frequency->ButtonMode = Bs\RadioList::BUTTON_MODE_SET;
            $this->frequency->setHtmlAttribute('aria-label', 'Delivery frequency');
            $this->frequency->addItem('Daily', 'daily');
            $this->frequency->addItem('Weekly', 'weekly', true);
            $this->frequency->addItem('Monthly', 'monthly');

            $this->lockedRadio = new Bs\RadioList($this, 'lockedRadio');
            $this->lockedRadio->addItem('Automatic', 'auto', true);
            $this->lockedRadio->Enabled = false;

            $this->notifications = new Bs\Checkbox($this, 'notifications');
            $this->notifications->Switch = true;
            $this->notifications->Text = 'Notifications';
            $this->notifications->Checked = true;
            $this->notifications->addCssClass('theme-success');

            $this->quietHours = new Bs\Checkbox($this, 'quietHours');
            $this->quietHours->Switch = true;
            $this->quietHours->Text = 'Quiet hours';
            $this->quietHours->addCssClass('switch-sm');

            $this->lockedSwitch = new Bs\Checkbox($this, 'lockedSwitch');
            $this->lockedSwitch->Switch = true;
            $this->lockedSwitch->Text = 'Required security alerts';
            $this->lockedSwitch->Checked = true;
            $this->lockedSwitch->Enabled = false;

            $this->submitButton = new Bs\Button($this, 'saveChoices');
            $this->submitButton->Text = 'Show selected values';
            $this->submitButton->CssClass = 'btn-solid theme-primary';
            $this->submitButton->onClick(new Server('submitChoices_Click'));

            $this->result = new Label($this);
            $this->result->setHtmlAttribute('role', 'status');
        }

        /**
         * Handles the choices submission event and updates the result text with the selected digest,
         * delivery, frequency, notifications, and quiet hours settings.
         *
         * @param ActionParams $params Event parameters provided by the click action.
         *
         * @return void
         */
        protected function submitChoices_Click(ActionParams $params): void
        {
            $this->result->Text = sprintf(
                'Digest: %s. Delivery: %s. Frequency: %s. Notifications: %s. Quiet hours: %s.',
                $this->digest->Checked ? 'on' : 'off',
                $this->delivery->SelectedValue,
                $this->frequency->SelectedValue,
                $this->notifications->Checked ? 'on' : 'off',
                $this->quietHours->Checked ? 'on' : 'off'
            );
        }

        /**
         * Returns the form stylesheet paths, including the parent form styles and the Bootstrap 6 CSS asset.
         *
         * @return array Stylesheet paths to be loaded for the form.
         */
        protected function getFormStyles(): array
        {
            return [
                ...parent::getFormStyles(),
                dirname(QCUBED_BASE_URL) . '/qcubed-4/plugin-bootstrap6/assets/bootstrap-6.0.0-alpha.2/dist/css/bootstrap.min.css',
            ];
        }
    }

    ChoicesForm::run(ChoicesForm::class, 'choices.tpl.php');
