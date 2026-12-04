<?php

    require_once __DIR__ . '/qcubed.inc.php';

    use QCubed\Action\ActionParams;
    use QCubed\Action\Server;
    use QCubed\Bootstrap6\Button;
    use QCubed\Bootstrap6\Datepicker;
    use QCubed\Control\Label;
    use QCubed\Project\Control\FormBase;

    /**
     * Demonstrates a QCubed form that configures multiple datepicker variants.
     *
     * The form includes popup date fields, an inline calendar, and a date range picker.
     * It validates submitted values, displays selected ISO dates or validation errors,
     * and adds the Bootstrap stylesheet required for the example layout.
     */
    class DatepickerExampleForm extends FormBase
    {
        protected Datepicker $departure;
        protected Datepicker $appointment;
        protected Datepicker $inlineDate;
        protected Datepicker $stay;
        protected Button $submit;
        protected Label $result;

        /**
         * Builds popup and inline date fields and a two-month range picker.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        protected function formCreate(): void
        {
            $this->departure = new Datepicker($this, 'departure');
            $this->departure->Placeholder = 'Choose a date';

            $this->appointment = new Datepicker($this, 'appointment');
            $this->appointment->setLocale('et-EE');
            $this->appointment->setFirstWeekday(1);
            $this->appointment->setDateBounds('2026-01-01', '2026-12-31');
            $this->appointment->setDate('2026-12-04');

            $this->inlineDate = new Datepicker($this, 'inlineDate');
            $this->inlineDate->setInline();
            $this->inlineDate->setDisplayMonthsCount(2);
            $this->inlineDate->setLocale('et-EE');
            $this->inlineDate->setDate('2026-12-04');
            $this->inlineDate->setHtmlAttribute('aria-labelledby', 'inlineDateHeading');

            $this->stay = new Datepicker($this, 'stay');
            $this->stay->setLocale('et-EE');
            $this->stay->setDisplayMonthsCount(2);
            $this->stay->setDateRange('2026-12-29', '2027-01-03');

            $this->submit = new Button($this, 'showDates');
            $this->submit->Text = 'Show selected dates';
            $this->submit->CssClass = 'btn-solid theme-primary';
            $this->submit->onClick(new Server('showDates', false));

            $this->result = new Label($this, 'dateResult');
            $this->result->setHtmlAttribute('role', 'status');
        }

        /**
         * Validates the submitted dates and shows their ISO values or field-specific errors.
         *
         * @param ActionParams $params QCubed action parameters.
         * @return void
         */
        protected function showDates(ActionParams $params): void
        {
            $messages = [];
            $fields = ['Departure' => $this->departure, 'Appointment' => $this->appointment, 'Inline calendar' => $this->inlineDate];
            foreach ($fields as $label => $field) {
                $value = $field->validate() ? ($field->getDate() ?? 'No date selected') : $field->ValidationError;
                $messages[] = $label . ' — ' . $value;
            }
            $range = $this->stay->getDateRange();
            $value = $this->stay->validate()
                ? ($range === null ? 'No dates selected' : $range['start'] . ' – ' . $range['end'])
                : $this->stay->ValidationError;
            $messages[] = 'Stay — ' . $value;
            $this->result->Text = implode(' | ', $messages);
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

    DatepickerExampleForm::run(DatepickerExampleForm::class, 'datepicker.tpl.php');
