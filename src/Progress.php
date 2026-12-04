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

    /**
     * Represents a Bootstrap progress component.
     *
     * Provides a configurable progress container with an inner progress bar,
     * supporting custom bar classes, optional striped and animated styling,
     * adjustable height, and optional display of the current percentage label.
     * The rendered markup includes progress-related ARIA attributes for
     * accessibility.
     *
     * Part of the QCubed-4 PHP framework.
     *
     * @license MIT
     */
    class Progress extends Label
    {
        protected string $strCssClass = 'progress';
        protected string $strTagName = 'div';

        private float $value = 0;
        private string $barClasses = '';
        private bool $striped = false;
        private bool $animated = false;
        private bool $showLabel = false;

        /**
         * Sets the progress value, clamped to the range from 0 to 100.
         *
         * @param float $value The finite progress value to set.
         *
         * @return void
         *
         * @throws \InvalidArgumentException If the value is not finite.
         */
        public function setValue(float $value): void
        {
            if (!is_finite($value)) {
                throw new \InvalidArgumentException('Progress must be finite.');
            }
            $this->value = max(0, min(100, $value));
            $this->markAsModified();
        }

        /**
         * Sets the CSS class names applied to the bar.
         *
         * @param string $classes The CSS class names to apply.
         *
         * @return void
         */
        public function setBarClasses(string $classes): void
        {
            $this->barClasses = $classes;
            $this->markAsModified();
        }

        /**
         * Sets the progress height in pixels.
         *
         * @param int|null $pixels The height in pixels, or null to remove the height style.
         *
         * @return void
         */
        public function setHeight(?int $pixels): void
        {
            if ($pixels !== null && $pixels <= 0) {
                throw new \InvalidArgumentException('Progress height must be positive.');
            }
            $this->setCssStyle('height', $pixels === null ? null : $pixels . 'px');
            $this->markAsModified();
        }

        /**
         * Sets whether the bar is displayed with stripes and optionally animated.
         *
         * @param bool $striped Whether to display the bar with stripes.
         * @param bool $animated Whether to animate the stripes. Enabling animation also enables stripes.
         *
         * @return void
         */
        public function setStriped(bool $striped, bool $animated = false): void
        {
            $this->striped = $striped || $animated;
            $this->animated = $animated;
            $this->markAsModified();
        }

        /**
         * Sets whether the label is displayed.
         *
         * @param bool $show Whether to show the label.
         *
         * @return void
         */
        public function setShowLabel(bool $show): void
        {
            $this->showLabel = $show;
            $this->markAsModified();
        }

        /**
         * Generates the HTML markup for the progress control.
         *
         * @return string The rendered HTML for the progress control.
         */
        protected function getControlHtml(): string
        {
            $class = 'progress-bar';
            Html::addClass($class, $this->barClasses);
            if ($this->striped) {
                Html::addClass($class, 'progress-bar-striped');
            }
            if ($this->animated) {
                Html::addClass($class, 'progress-bar-animated');
            }

            return $this->renderTag('div', [
                'role' => 'progressbar',
                'aria-label' => $this->getHtmlAttribute('aria-label') ?? 'Progress',
                'aria-valuemin' => 0,
                'aria-valuemax' => 100,
                'aria-valuenow' => $this->value,
            ], null, Html::renderTag('div', [
                'class' => $class,
                'style' => 'width: ' . $this->value . '%',
                'data-qcubed-progress-label' => $this->showLabel ? 'true' : null,
            ], $this->showLabel ? $this->value . '%' : ''));
        }
    }
