<?php

    require_once __DIR__ . '/qcubed.inc.php';

    use QCubed\Bootstrap6\Placeholder;
    use QCubed\Project\Control\FormBase;

    /**
     * Demonstrates Bootstrap placeholder components within a QCubed form.
     *
     * The form builds standalone placeholder bars and a card-style loading layout
     * using configurable widths, Bootstrap utility classes, and placeholder
     * animations such as wave and pulse.
     */
    class PlaceholderExampleForm extends FormBase
    {
        protected Placeholder $staticLine;
        protected Placeholder $waveLine;
        protected Placeholder $pulseLine;
        protected Placeholder $cardImage;
        protected Placeholder $cardTitle;
        /** @var list<Placeholder> */
        protected array $cardLines = [];
        protected Placeholder $cardAction;

        /**
         * Builds placeholders with different widths, sizes, colors, and animations.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        protected function formCreate(): void
        {
            $this->staticLine = new Placeholder($this);
            $this->staticLine->setWidth(85);

            $this->waveLine = new Placeholder($this);
            $this->waveLine->setWidth(65);
            $this->waveLine->setBarClasses('placeholder-lg bg-info');
            $this->waveLine->setAnimation('wave');

            $this->pulseLine = new Placeholder($this);
            $this->pulseLine->setWidth(45);
            $this->pulseLine->setBarClasses('placeholder-sm bg-primary');
            $this->pulseLine->setAnimation('pulse');

            $this->cardImage = $this->createCardPlaceholder(100, 'd-block h-100 rounded-0');
            $this->cardImage->addCssClass('position-absolute top-0 start-0 h-100');
            $this->cardTitle = $this->createCardPlaceholder(52, 'placeholder-lg');
            foreach ([94, 83, 62] as $width) {
                $this->cardLines[] = $this->createCardPlaceholder($width, 'd-block placeholder-sm');
            }

            $this->cardAction = $this->createCardPlaceholder(45, 'd-block h-100 rounded-3 bg-primary');
            $this->cardAction->setCssStyle('height', '2.375rem');
        }

        /**
         * Creates a pulse placeholder for one part of the loading card.
         *
         * @param int $width The width as a percentage of the available space.
         * @param string $classes Extra Bootstrap classes for the placeholder bar.
         *
         * @return Placeholder The configured placeholder.
         * @throws \QCubed\Exception\Caller
         */
        private function createCardPlaceholder(int $width, string $classes = ''): Placeholder
        {
            $placeholder = new Placeholder($this);
            $placeholder->setWidth($width);
            $placeholder->setBarClasses($classes);
            $placeholder->setAnimation('wave');
            return $placeholder;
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

    PlaceholderExampleForm::run(PlaceholderExampleForm::class, 'placeholder.tpl.php');
