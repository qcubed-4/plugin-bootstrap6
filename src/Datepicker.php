<?php
    /**
     *
     * Part of the QCubed-4 PHP framework.
     *
     * @license MIT
     *
     */

    namespace QCubed\Bootstrap6;

    use QCubed\Html;
    use QCubed\Project\Application;

    /**
     * Represents a Bootstrap popup or inline calendar for selecting a date or a date range.
     *
     * The calendar formats the displayed date for its locale. PHP validates the ISO dates against the configured bounds.
     *
     * @license MIT
     */
    class Datepicker extends TextBox
    {
        /** @var bool Whether to display the calendar directly on the page. */
        private bool $inline = false;

        /** @var bool Whether to select a start and end date. */
        private bool $rangeSelection = false;

        /** @var string|null Earliest allowed ISO date. */
        private ?string $minimumDate = null;

        /** @var string|null Latest allowed ISO date. */
        private ?string $maximumDate = null;

        /**
         * Switches between a popup input and an always-visible calendar.
         *
         * @param bool $inline Whether to render the calendar inline.
         * @return void
         */
        public function setInline(bool $inline = true): void
        {
            $this->inline = $inline;
            $this->markAsModified();
        }

        /**
         * Sets how many months the calendar displays at once.
         *
         * @param int $count The number of months from 1 to 12.
         * @return void
         * @throws \InvalidArgumentException If the month count is outside the supported range.
         */
        public function setDisplayMonthsCount(int $count): void
        {
            if ($count < 1 || $count > 12) {
                throw new \InvalidArgumentException('The calendar must display between 1 and 12 months.');
            }
            $this->setHtmlAttribute('data-bs-display-months-count', (string) $count);
            $this->markAsModified();
        }

        /**
         * Sets the current date without applying a time zone.
         *
         * @param string|null $date A date in YYYY-MM-DD format, or null to clear it.
         * @return void
         * @throws \InvalidArgumentException If the date is invalid or outside the configured bounds.
         * @throws \LogicException If the control is in range selection mode.
         */
        public function setDate(?string $date): void
        {
            if ($this->rangeSelection) {
                throw new \LogicException('Use setDateRange() when range selection is enabled.');
            }
            if ($date !== null && (!$this->isIsoDate($date) || !$this->isWithinBounds($date))) {
                throw new \InvalidArgumentException('Date must be a valid ISO date within the configured bounds.');
            }
            $this->Text = $date ?? '';
        }

        /**
         * Returns the selected ISO date when it passes the date and bounds checks.
         *
         * @return string|null The selected date, or null for an empty or invalid value.
         */
        public function getDate(): ?string
        {
            $date = $this->Text ?? '';
            return !$this->rangeSelection && $this->isIsoDate($date) && $this->isWithinBounds($date) ? $date : null;
        }

        /**
         * Enables range selection and clears the value when changing selection mode.
         *
         * @param bool $enabled Whether the calendar should select a start and end date.
         * @return void
         */
        public function setRangeSelection(bool $enabled = true): void
        {
            if ($this->rangeSelection !== $enabled) {
                $this->rangeSelection = $enabled;
                $this->Text = '';
                $this->markAsModified();
            }
        }

        /**
         * Enables range selection and sets its initial start and end dates.
         *
         * @param string|null $start The inclusive start date in YYYY-MM-DD format.
         * @param string|null $end The inclusive end date in YYYY-MM-DD format. Pass null for both dates to clear the selection.
         * @return void
         * @throws \InvalidArgumentException If a date is missing, invalid, out of order, or outside the bounds.
         */
        public function setDateRange(?string $start = null, ?string $end = null): void
        {
            if ($start !== null || $end !== null) {
                if ($start === null || $end === null || $this->parseDateRange($start . ',' . $end) !== [$start, $end]) {
                    throw new \InvalidArgumentException('A date range requires two ordered ISO dates within the configured bounds.');
                }
            }
            $this->setRangeSelection();
            $this->Text = $start === null ? '' : $start . ',' . $end;
        }

        /**
         * Returns the endpoints of a complete, valid selection.
         *
         * @return array{start: string, end: string}|null The ISO endpoints, or null when no valid range is selected.
         */
        public function getDateRange(): ?array
        {
            $dates = $this->rangeSelection ? $this->parseDateRange($this->Text ?? '') : null;
            return $dates === null ? null : ['start' => $dates[0], 'end' => $dates[1]];
        }

        /**
         * Sets inclusive selection bounds for both the calendar and server validation.
         *
         * @param string|null $minimum The earliest ISO date, or null for no minimum.
         * @param string|null $maximum The latest ISO date, or null for no maximum.
         * @return void
         * @throws \InvalidArgumentException If a bound is invalid or the minimum is later than the maximum.
         */
        public function setDateBounds(?string $minimum, ?string $maximum): void
        {
            if (($minimum !== null && !$this->isIsoDate($minimum))
                || ($maximum !== null && !$this->isIsoDate($maximum))
                || ($minimum !== null && $maximum !== null && $minimum > $maximum)) {
                throw new \InvalidArgumentException('Date bounds must be valid ISO dates in ascending order.');
            }
            $this->minimumDate = $minimum;
            $this->maximumDate = $maximum;
            $this->markAsModified();
        }

        /**
         * Sets the locale used for the calendar and displayed date.
         *
         * @param string|null $locale A locale identifier such as en-GB or et-EE, or null for Bootstrap's default.
         * @return void
         */
        public function setLocale(?string $locale): void
        {
            $this->setHtmlAttribute('data-bs-locale', $locale);
            $this->markAsModified();
        }

        /**
         * Sets the first column of the calendar week.
         *
         * @param int|null $day A weekday from 0 (Sunday) to 6 (Saturday), or null for the locale default.
         * @return void
         * @throws \InvalidArgumentException If the weekday is outside the supported range.
         */
        public function setFirstWeekday(?int $day): void
        {
            if ($day !== null && ($day < 0 || $day > 6)) {
                throw new \InvalidArgumentException('The first weekday must be between 0 and 6.');
            }
            $this->setHtmlAttribute('data-bs-first-weekday', $day === null ? null : (string) $day);
            $this->markAsModified();
        }

        /**
         * Validates the selected date after the standard textbox checks.
         *
         * @return bool Whether the input satisfies the textbox rules, ISO syntax, and date bounds.
         */
        public function validate(): bool
        {
            if (!parent::validate()) {
                return false;
            }
            $date = $this->Text ?? '';
            if ($date === '') {
                return true;
            }
            if ($this->rangeSelection) {
                if ($this->getDateRange() === null) {
                    $this->ValidationError = 'Choose a complete date range within the allowed dates.';
                    return false;
                }
                return true;
            }
            if (!$this->isIsoDate($date)) {
                $this->ValidationError = 'Enter a valid calendar date.';
                return false;
            }
            if (!$this->isWithinBounds($date)) {
                $this->ValidationError = 'Choose a date within the allowed range.';
                return false;
            }
            return true;
        }

        /**
         * Adds the Bootstrap datepicker attributes to the input or inline container.
         *
         * @param array|null $attributeOverrides Per-render HTML attribute overrides.
         * @param array|null $styleOverrides Per-render CSS style overrides.
         * @return string The escaped input attributes.
         */
        public function renderHtmlAttributes(?array $attributeOverrides = null, ?array $styleOverrides = null): string
        {
            $attributes = [
                'data-bs-toggle' => 'datepicker',
                'data-bs-date-min' => $this->minimumDate,
                'data-bs-date-max' => $this->maximumDate,
            ];
            if ($this->rangeSelection) {
                $range = $this->getDateRange();
                $attributes['data-bs-selection-mode'] = 'multiple-ranged';
                $attributes['data-bs-selected-dates'] = $range === null ? null : json_encode(array_values($range));
                if (!$this->inline) {
                    $attributeOverrides ??= [];
                    $attributeOverrides['readonly'] = false;
                    $attributeOverrides['value'] = $range === null ? '' : implode(',', $range);
                }
            }
            if (!$this->inline) {
                $attributes['autocomplete'] = $this->getHtmlAttribute('autocomplete') ?? 'off';
                return parent::renderHtmlAttributes(array_replace($attributes, $attributeOverrides ?? []), $styleOverrides);
            }

            $class = $this->CssClass;
            Html::removeClass($class, 'textbox form-control');
            $attributes += [
                'id' => $this->ControlId,
                'class' => $class === '' ? null : $class,
                'data-bs-inline' => 'true',
                'disabled' => null,
                'inert' => $this->Enabled ? null : false,
            ];
            return Html::renderHtmlAttributes($this->getHtmlAttributes(
                array_replace($attributes, $attributeOverrides ?? []), $styleOverrides
            ));
        }

        /**
         * Loads the Bootstrap module and renders the popup input or inline calendar.
         *
         * @return string The generated control HTML.
         * @throws \QCubed\Exception\Caller
         */
        protected function getControlHtml(): string
        {
            Bootstrap::loadJS($this);
            if (!$this->inline) {
                return parent::getControlHtml();
            }

            $range = $this->getDateRange();
            $input = Html::renderTag('input', [
                'type' => 'hidden',
                'name' => $this->ControlId,
                'value' => $range === null ? ($this->getDate() ?? '') : implode(',', $range),
                'disabled' => $this->Enabled ? null : false,
            ], null, true);
            return $this->renderTag('div', null, null, $input);
        }

        /**
         * Queues client initialization and binds ISO date submission for QCubed AJAX.
         *
         * @return void
         */
        protected function makeJqWidget(): void
        {
            parent::makeJqWidget();
            Application::executeControlCommand($this->ControlId, 'qcubedBs6Datepicker', BOOTSTRAP_6_MODULE_URL);
        }

        /**
         * Reads ordered ISO dates submitted by Bootstrap and extracts the endpoints.
         *
         * @param string $value The comma-separated date selection.
         * @return array{string, string}|null The first and last dates of a complete, valid selection.
         */
        private function parseDateRange(string $value): ?array
        {
            $dates = explode(',', $value);
            if (count($dates) < 2) {
                return null;
            }

            $previous = null;
            foreach ($dates as $date) {
                if (!$this->isIsoDate($date) || !$this->isWithinBounds($date)
                    || ($previous !== null && $date < $previous)) {
                    return null;
                }
                $previous = $date;
            }
            return [$dates[0], $dates[count($dates) - 1]];
        }

        /**
         * Tests a date's ISO syntax and verifies the calendar day exists.
         *
         * @param string $date The candidate date.
         * @return bool Whether the date is a real YYYY-MM-DD date.
         */
        private function isIsoDate(string $date): bool
        {
            return preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/D', $date, $parts) === 1
                && checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]);
        }

        /**
         * Checks an ISO date against the configured inclusive bounds.
         *
         * @param string $date The verified ISO date to compare.
         * @return bool Whether the date is within the configured bounds.
         */
        private function isWithinBounds(string $date): bool
        {
            return ($this->minimumDate === null || $date >= $this->minimumDate)
                && ($this->maximumDate === null || $date <= $this->maximumDate);
        }
    }
