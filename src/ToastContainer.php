<?php
    /**
     *
     * Part of the QCubed-4 PHP framework.
     *
     * @license MIT
     *
     */

    namespace QCubed\Bootstrap6;

    use QCubed\Control\Panel;
    use QCubed\Html;

    /**
     * Stacks toasts at a configurable position within their containing element.
     *
     * Add a positioning utility such as position-fixed to anchor the stack to the viewport.
     *
     * @license MIT
     */
    class ToastContainer extends Panel
    {
        /** Bootstrap utility classes for each logical position. */
        public const array PLACEMENTS = [
            'top-start' => 'top-0 start-0',
            'top-center' => 'top-0 start-50 translate-middle-x',
            'top-end' => 'top-0 end-0',
            'middle-start' => 'top-50 start-0 translate-middle-y',
            'middle-center' => 'top-50 start-50 translate-middle',
            'middle-end' => 'top-50 end-0 translate-middle-y',
            'bottom-start' => 'bottom-0 start-0',
            'bottom-center' => 'bottom-0 start-50 translate-middle-x',
            'bottom-end' => 'bottom-0 end-0',
        ];

        protected string $strCssClass = 'toast-container p-3';
        protected bool $blnAutoRenderChildren = true;
        protected bool $blnUseWrapper = false;

        private string $placement = 'bottom-end';

        /**
         * Sets the position shared by all toasts in the stack.
         *
         * @param string $placement A key from the PLACEMENTS constant.
         * @return void
         * @throws \InvalidArgumentException If the placement is unsupported.
         */
        public function setPlacement(string $placement): void
        {
            if (!isset(self::PLACEMENTS[$placement])) {
                throw new \InvalidArgumentException('Unknown toast placement: ' . $placement);
            }
            $this->placement = $placement;
            $this->markAsModified();
        }

        /**
         * Renders the positioned live region and its child toasts.
         *
         * @return string The Bootstrap toast container markup.
         */
        protected function getControlHtml(): string
        {
            $class = $this->CssClass;
            $placement = self::PLACEMENTS[$this->placement];
            Html::addClass($class, $placement);
            return $this->renderTag('div', [
                'class' => $class,
                'aria-live' => $this->getHtmlAttribute('aria-live') ?? 'polite',
                'data-qcubed-toast-placement' => $placement,
            ], null, $this->getInnerHtml());
        }
    }
