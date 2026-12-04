<?php

    require_once __DIR__ . '/qcubed.inc.php';

    use QCubed\Action\Ajax;
    use QCubed\Bootstrap6\Button as BootstrapButton;
    use QCubed\Project\Control\Button;
    use QCubed\Project\Control\FormBase;
    use QCubed\Control\Label;

    /**
     * Form demonstrating Bootstrap-styled button controls within a QCubed form.
     *
     * Builds a collection of button variants, including solid, outline, link-style,
     * disabled, toggle, active toggle, size variants, icon-only, grouped, vertical,
     * and tooltip-enabled buttons. The form also includes an AJAX-triggered button
     * that updates a status label when clicked.
     *
     * Ensures button examples are available during rendering and adds the Bootstrap
     * stylesheet required for the displayed button styles.
     */
    class ButtonsForm extends FormBase
    {
        protected Button $ajaxButton;
        /** @var list<BootstrapButton> */
        protected array $tooltipButtons = [];
        protected Label $status;
        protected BootstrapButton $solidButton;
        protected BootstrapButton $outlineButton;
        protected BootstrapButton $linkButton;
        protected BootstrapButton $disabledButton;
        protected BootstrapButton $toggleButton;
        protected BootstrapButton $activeToggleButton;
        protected BootstrapButton $smallButton;
        protected BootstrapButton $defaultButton;
        protected BootstrapButton $largeButton;
        protected BootstrapButton $iconButton;
        protected BootstrapButton $firstButton;
        protected BootstrapButton $secondButton;
        protected BootstrapButton $thirdButton;
        protected BootstrapButton $verticalTopButton;
        protected BootstrapButton $verticalBottomButton;

        /**
         * Initializes the form controls, configures the AJAX action button and status label,
         * and creates the tooltip and button demonstration controls.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        protected function formCreate(): void
        {
            $this->ajaxButton = new BootstrapButton($this);
            $this->ajaxButton->Text = 'Run QCubed action';
            $this->ajaxButton->CssClass = 'btn-solid theme-primary';
            $this->ajaxButton->onClick(new Ajax('showStatus'));

            $this->status = new Label($this);
            $this->status->Text = 'Ready';
            $this->status->setHtmlAttribute('role', 'status');

            $this->createTooltipButtons();
            $this->createButtonExamples();
        }

        /**
         * Prepares the form before rendering by ensuring tooltip buttons and button examples are initialized.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        protected function formPreRender(): void
        {
            parent::formPreRender();
            if ($this->tooltipButtons === []) {
                $this->createTooltipButtons();
            }
            if (!isset($this->solidButton)) {
                $this->createButtonExamples();
            }
        }

        /**
         * Creates and configures the button examples used by the form, including visual variants, states, sizes, icon
         * content, and grouped buttons.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        private function createButtonExamples(): void
        {
            $this->solidButton = $this->createButton('Solid', 'btn-solid theme-primary');
            $this->outlineButton = $this->createButton('Outline', 'btn-outline theme-secondary');
            $this->linkButton = $this->createButton('Link style', 'btn btn-link');
            $this->disabledButton = $this->createButton('Disabled', 'btn-solid theme-primary');
            $this->disabledButton->Enabled = false;

            $this->toggleButton = $this->createButton('Toggle', 'btn-outline theme-secondary');
            $this->toggleButton->setHtmlAttribute('data-bs-toggle', 'button');
            $this->toggleButton->setHtmlAttribute('aria-pressed', 'false');

            $this->activeToggleButton = $this->createButton('Active toggle', 'btn-outline theme-secondary active');
            $this->activeToggleButton->setHtmlAttribute('data-bs-toggle', 'button');
            $this->activeToggleButton->setHtmlAttribute('aria-pressed', 'true');

            $this->smallButton = $this->createButton('Small', 'btn-solid theme-primary btn-sm');
            $this->defaultButton = $this->createButton('Default', 'btn-solid theme-success');
            $this->largeButton = $this->createButton('Large', 'btn-solid theme-warning btn-lg');
            $this->iconButton = $this->createButton('', 'btn-icon theme-secondary');
            $this->iconButton->setHtmlAttribute('aria-label', 'Add item');
            // This SVG is fixed example markup.
            $this->iconButton->HtmlEntities = false;
            $this->iconButton->Text = <<<'SVG'
<svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" aria-hidden="true">
    <path d="M8 3v10M3 8h10" stroke-width="1.5" stroke-linecap="round"/>
</svg>
SVG;

            $this->firstButton = $this->createButton('First', 'btn-solid theme-primary');
            $this->secondButton = $this->createButton('Second', 'btn-solid theme-primary');
            $this->thirdButton = $this->createButton('Third', 'btn-solid theme-primary');
            $this->verticalTopButton = $this->createButton('Top', 'btn-outline theme-secondary');
            $this->verticalBottomButton = $this->createButton('Bottom', 'btn-outline theme-secondary');
        }

        /**
         * Creates a Bootstrap button with the specified text and CSS class.
         *
         * @param string $text The text displayed on the button.
         * @param string $cssClass The CSS class assigned to the button.
         *
         * @return BootstrapButton The configured Bootstrap button instance.
         * @throws \QCubed\Exception\Caller
         */
        private function createButton(string $text, string $cssClass): BootstrapButton
        {
            $button = new BootstrapButton($this);
            $button->Text = $text;
            $button->CssClass = $cssClass;
            // Bootstrap's button-group selectors expect buttons to be direct children.
            $button->UseWrapper = false;
            return $button;
        }

        /**
         * Creates tooltip buttons for each supported tooltip placement direction.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        private function createTooltipButtons(): void
        {
            foreach (['Top', 'Right', 'Bottom', 'Left'] as $label) {
                $button = $this->createButton($label, 'btn-outline theme-secondary');
                $button->ToolTip = $label . ' placement';
                $button->Tip = true;
                if ($label !== 'Top') {
                    $button->TooltipPlacement = strtolower($label);
                }
                $this->tooltipButtons[] = $button;
            }
        }

        /**
         * Returns the stylesheet URLs required for the form, including inherited styles and the Bootstrap CSS asset.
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

        /**
         * Displays a status message indicating that the click was handled via AJAX.
         *
         * @return void
         */
        protected function showStatus(): void
        {
            $this->status->Text = 'QCubed handled the click via AJAX.';
        }
    }

    ButtonsForm::run(ButtonsForm::class, 'buttons.tpl.php');
