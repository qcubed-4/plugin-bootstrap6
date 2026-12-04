<?php

    require_once __DIR__ . '/qcubed.inc.php';

    use QCubed\Action\ActionParams;
    use QCubed\Action\Ajax;
    use QCubed\Bootstrap6\Progress;
    use QCubed\Bootstrap6\Range;
    use QCubed\Control\Label;
    use QCubed\Event\Change;
    use QCubed\Project\Control\FormBase;

    /**
     * Demonstrates a form that combines range inputs, a progress indicator, and
     * server-updated status labels.
     *
     * The form initializes controls for selecting a completion amount, choosing a
     * temperature value with labeled ticks, and defining a lower and upper interval
     * bound. It links the completion range to a progress control, updates status
     * labels through Ajax change handlers, validates interval ordering in the
     * displayed feedback, and includes the required Bootstrap stylesheet assets.
     */
    class RangeExampleForm extends FormBase
    {
        protected Range $amount;
        protected Range $temperature;
        protected Progress $progress;
        protected Range $lower;
        protected Range $upper;
        protected Label $amountStatus;
        protected Label $intervalStatus;

        /**
         * Creates the form controls for progress, range selection, temperature input,
         * interval bounds, and status labels, configuring their initial values,
         * display options, ticks, themes, accessibility attributes, and Ajax change
         * handlers.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        protected function formCreate(): void
        {
            $this->progress = new Progress($this, 'completionProgress');
            $this->progress->setValue(37);
            $this->progress->setShowLabel(true);

            $this->amount = new Range($this, 'completionAmount');
            $this->amount->setValue(37);
            $this->amount->setShowBubble(true);
            $this->amount->linkProgress($this->progress);
            $this->amount->addAction(new Change(), new Ajax('amountChanged'));

            $this->temperature = new Range($this, 'temperature');
            $this->temperature->setBounds(0, 5);
            $this->temperature->setStep(0.5);
            $this->temperature->setValue(2.5);
            $this->temperature->setTheme('success');
            $this->temperature->setShowBubble(true);
            $this->temperature->addTick(0, 'Cool');
            $this->temperature->addTick(1);
            $this->temperature->addTick(2.5, 'Mild');
            $this->temperature->addTick(5, 'Warm');

            $this->lower = new Range($this, 'lowerBound');
            $this->lower->setValue(10);
            $this->lower->addAction(new Change(), new Ajax('intervalChanged'));

            $this->upper = new Range($this, 'upperBound');
            $this->upper->setValue(50);
            $this->upper->addAction(new Change(), new Ajax('intervalChanged'));

            $this->amountStatus = new Label($this, 'amountStatus');
            $this->amountStatus->setHtmlAttribute('role', 'status');
            $this->amountStatus->Text = 'Server value: 37%';

            $this->intervalStatus = new Label($this, 'intervalStatus');
            $this->intervalStatus->setHtmlAttribute('role', 'status');
            $this->intervalStatus->Text = 'Selected interval: 10–50';
        }

        /**
         * Handles changes to the amount value and updates the progress indicator and status text.
         *
         * @param ActionParams $params Parameters associated with the amount change action.
         *
         * @return void
         */
        protected function amountChanged(ActionParams $params): void
        {
            $value = $this->amount->getValue();
            $this->progress->setValue($value);
            $this->amountStatus->Text = sprintf('Server value: %g%%', $value);
        }

        /**
         * Handles changes to the interval bounds and updates the interval status text.
         *
         * @param ActionParams $params Parameters associated with the interval change action.
         *
         * @return void
         */
        protected function intervalChanged(ActionParams $params): void
        {
            $lower = $this->lower->getValue();
            $upper = $this->upper->getValue();
            $this->intervalStatus->Text = $lower <= $upper
                ? sprintf('Selected interval: %g–%g', $lower, $upper)
                : 'The lower bound must be less than or equal to the upper bound.';
        }

        /**
         * Returns the list of stylesheet URLs required by the form, including inherited styles and Bootstrap assets.
         *
         * @return array Stylesheet URLs to include for the form.
         */
        protected function getFormStyles(): array
        {
            return [
                ...parent::getFormStyles(),
                dirname(QCUBED_BASE_URL) . '/qcubed-4/plugin-bootstrap6/assets/bootstrap-6.0.0-alpha.2/dist/css/bootstrap.min.css',
            ];
        }
    }

    RangeExampleForm::run(RangeExampleForm::class, 'range.tpl.php');
