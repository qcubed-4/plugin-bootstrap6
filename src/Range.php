<?php
    /**
     *
     * Part of the QCubed-4 PHP framework.
     *
     * @license MIT
     *
     */

    namespace QCubed\Bootstrap6;

    use QCubed\Control\TextBoxBase;
    use QCubed\Html;
    use QCubed\Project\Application;

    /**
     * Represents a Bootstrap range control backed by a native slider input.
     *
     * Supports numeric bounds, step increments, theme colors, tick marks, and
     * an optional value bubble. It can update a linked progress bar as the
     * slider moves and normalizes submitted values on the server.
     *
     * @license MIT
     */
    class Range extends TextBoxBase
    {
        protected string $strCssClass = 'form-range-input';
        protected string $strTextMode = 'range';
        protected ?string $strText = '50';

        private float $minimum = 0;
        private float $maximum = 100;
        private float $step = 1;
        private ?string $theme = null;
        /** @var list<array{value: float, label: ?string}> */
        private array $ticks = [];
        private bool $showBubble = false;
        private ?string $progressId = null;

        /**
         * Sets the finite numeric range bounds and positive step interval.
         *
         * @param float $minimum The lower bound, which must be finite and less than $maximum.
         * @param float $maximum The upper bound, which must be finite and greater than $minimum.
         * @param float $step The positive finite increment between allowed values.
         *
         * @return void
         *
         * @throws \InvalidArgumentException If any bound or step is not finite, the minimum is not less than the maximum, or the step is not positive.
         */
        public function setBounds(float $minimum, float $maximum, float $step = 1): void
        {
            if (!is_finite($minimum) || !is_finite($maximum) || !is_finite($step)
                || $minimum >= $maximum || $step <= 0) {
                throw new \InvalidArgumentException('Range requires finite bounds and a positive step.');
            }
            $this->minimum = $minimum;
            $this->maximum = $maximum;
            $this->step = $step;
            $this->setValue($this->getValue());
        }

        /**
         * Sets the increment between selectable values and normalizes the current value.
         *
         * @param float $step The positive, finite increment from the lower bound.
         *
         * @return void
         *
         * @throws \InvalidArgumentException If the step is not positive and finite.
         */
        public function setStep(float $step): void
        {
            $this->setBounds($this->minimum, $this->maximum, $step);
        }

        /**
         * Sets the Bootstrap theme applied to the range wrapper.
         *
         * @param string|null $theme The theme name, such as "success", or null for the default.
         *
         * @return void
         *
         * @throws \InvalidArgumentException If the theme name is not a valid token.
         */
        public function setTheme(?string $theme): void
        {
            if ($theme !== null && !preg_match('/^[a-z][a-z0-9-]*$/D', $theme)) {
                throw new \InvalidArgumentException('Range theme must be a CSS theme name.');
            }
            $this->theme = $theme;
            $this->markAsModified();
        }

        /**
         * Adds a tick mark to the range datalist.
         *
         * Only ticks within the current bounds are rendered.
         *
         * @param float $value The finite position of the tick on the range.
         * @param string|null $label The optional visible text for the tick.
         *
         * @return void
         *
         * @throws \InvalidArgumentException If the tick value is not finite.
         */
        public function addTick(float $value, ?string $label = null): void
        {
            if (!is_finite($value)) {
                throw new \InvalidArgumentException('Range tick must be finite.');
            }
            $this->ticks[] = ['value' => $value, 'label' => $label];
            $this->markAsModified();
        }

        /**
         * Removes all tick marks added through this control.
         *
         * @return void
         */
        public function clearTicks(): void
        {
            $this->ticks = [];
            $this->markAsModified();
        }

        /**
         * Sets the range value after snapping it to an allowed step within the bounds.
         *
         * @param float $value The finite value to select.
         *
         * @return void
         *
         * @throws \InvalidArgumentException If the value is not finite.
         */
        public function setValue(float $value): void
        {
            if (!is_finite($value)) {
                throw new \InvalidArgumentException('Range value must be finite.');
            }
            $this->strText = (string) $this->normalize($value);
            $this->markAsModified();
        }

        /**
         * Returns the current value normalized to the configured bounds and step.
         *
         * @return float The selected numeric value.
         */
        public function getValue(): float
        {
            return $this->normalize((float) $this->strText);
        }

        /**
         * Controls whether the value bubble follows the slider thumb.
         *
         * @param bool $show Whether to show the value bubble.
         *
         * @return void
         */
        public function setShowBubble(bool $show): void
        {
            $this->showBubble = $show;
            $this->markAsModified();
        }

        /**
         * Links a progress control to the slider’s live input in the browser.
         *
         * The slider position is mapped to a percentage from 0 to 100.
         *
         * @param Progress $progress The progress control to update on the same page.
         *
         * @return void
         */
        public function linkProgress(Progress $progress): void
        {
            $this->progressId = $progress->ControlId;
            $this->markAsModified();
        }

        /**
         * Reads and normalizes the submitted value for an enabled slider.
         *
         * Missing or invalid values leave the current value in place.
         *
         * @return void
         */
        public function parsePostData(): void
        {
            $value = $_POST[$this->ControlId] ?? null;
            if ($this->Enabled && is_string($value) && is_numeric($value) && is_finite((float) $value)) {
                $this->strText = (string) $this->normalize((float) $value);
            }
        }

        /**
         * Clamps a numeric value and snaps it to the nearest allowed step.
         *
         * @param float $value The value to normalize.
         *
         * @return float The step-aligned value within the configured bounds.
         */
        private function normalize(float $value): float
        {
            $value = max($this->minimum, min($this->maximum, $value));
            $steps = round(($value - $this->minimum) / $this->step);
            $lastStep = floor(($this->maximum - $this->minimum) / $this->step + 1e-10);
            return max($this->minimum, min($this->maximum, $this->minimum + min($steps, $lastStep) * $this->step));
        }

        /**
         * Renders the Bootstrap range wrapper, native input, and optional tick datalist.
         *
         * @return string The rendered HTML for the range control.
         * @throws \QCubed\Exception\Caller
         */
        protected function getControlHtml(): string
        {
            Bootstrap::loadJS($this);
            $listId = $this->ControlId . '_ticks';
            $options = '';
            foreach ($this->ticks as $tick) {
                if ($tick['value'] >= $this->minimum && $tick['value'] <= $this->maximum) {
                    $options .= Html::renderTag('option', $tick, '');
                }
            }
            $input = $this->renderTag('input', [
                'name' => $this->ControlId,
                'min' => $this->minimum,
                'max' => $this->maximum,
                'step' => $this->step,
                'list' => $options === '' ? $this->getHtmlAttribute('list') : $listId,
                'value' => $this->getValue(),
                'data-qcubed-progress' => $this->progressId,
            ], null, null, true);

            $datalist = $options === '' ? '' : Html::renderTag('datalist', ['id' => $listId], $options);
            return Html::renderTag('div', [
                'class' => $this->theme === null ? 'form-range' : 'form-range theme-' . $this->theme,
                'data-bs-bubble' => $this->showBubble ? 'true' : null,
            ], $input . $datalist);
        }

        /**
         * Queues client-side initialization for the range and its linked progress control.
         *
         * @return void
         */
        protected function makeJqWidget(): void
        {
            parent::makeJqWidget();
            Application::executeControlCommand($this->ControlId, 'qcubedBs6Range', BOOTSTRAP_6_MODULE_URL);
        }
    }
