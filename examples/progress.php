<?php

    require_once __DIR__ . '/qcubed.inc.php';

    use QCubed\Bootstrap6\Progress;
    use QCubed\Project\Control\FormBase;

    /**
     * Demonstrates progress bar controls with different Bootstrap styling options.
     *
     * The form creates several progress indicators, stores them for rendering, and
     * loads the Bootstrap stylesheet required for their visual presentation.
     */
    class ProgressExampleForm extends FormBase
    {
        /** @var list<array{heading: string, progress: Progress}> */
        protected array $examples = [];

        /**
         * Creates and configures the progress bar controls displayed by the form.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        protected function formCreate(): void
        {
            $this->createProgress('Default', 25);

            $labeled = $this->createProgress('Color, height and label', 55);
            $labeled->setBarClasses('bg-success');
            $labeled->setHeight(24);
            $labeled->setShowLabel(true);

            $striped = $this->createProgress('Striped', 65);
            $striped->setBarClasses('bg-warning');
            $striped->setStriped(true);

            $animated = $this->createProgress('Animated stripes', 75);
            $animated->setBarClasses('bg-info');
            $animated->setStriped(true, animated: true);
        }

        /**
         * Creates a progress control with the specified heading and value, registers it for display, and returns it.
         *
         * @param string $heading Heading used to identify the progress control and set its accessible label.
         * @param float $value Initial progress value.
         *
         * @return Progress The created progress control.
         * @throws \QCubed\Exception\Caller
         */
        private function createProgress(string $heading, float $value): Progress
        {
            $progress = new Progress($this);
            $progress->setValue($value);
            $progress->setHtmlAttribute('aria-label', $heading);
            $this->examples[] = ['heading' => $heading, 'progress' => $progress];
            return $progress;
        }

        /**
         * Returns the stylesheet URLs required by the form, including inherited styles and Bootstrap assets.
         *
         * @return array
         */
        protected function getFormStyles(): array
        {
            return [
                ...parent::getFormStyles(),
                dirname(QCUBED_BASE_URL) . '/qcubed-4/plugin-bootstrap6/assets/bootstrap-6.0.0-alpha.2/dist/css/bootstrap.min.css',
            ];
        }
    }

    ProgressExampleForm::run(ProgressExampleForm::class, 'progress.tpl.php');
