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
    use QCubed\Project\Application;
    use QCubed\QString;

    /**
     * Renders a native dialog managed by Bootstrap 6.
     *
     * The panel text and child controls form the body. Buttons created with
     * addFooterButton() are rendered separately and can carry QCubed actions.
     *
     * @license MIT
     */
    class Dialog extends Panel
    {
        protected string $strCssClass = 'dialog';
        protected bool $blnAutoRenderChildren = true;
        protected bool $blnUseWrapper = false;

        private string $title = '';
        private ?string $headerTheme = null;
        /** @var list<Button> */
        private array $footerButtons = [];

        /**
         * Sets the visible title and accessible name of the dialog.
         *
         * @param string $title The plain-text title.
         * @return void
         */
        public function setTitle(string $title): void
        {
            $this->title = $title;
            $this->markAsModified();
        }

        /**
         * Applies a Bootstrap color theme to the dialog header.
         *
         * @param string|null $theme A color name such as primary or success, or null for the default.
         * @return void
         * @throws \InvalidArgumentException If the theme name is not a valid token.
         */
        public function setHeaderTheme(?string $theme): void
        {
            if ($theme !== null && !preg_match('/^[a-z][a-z0-9-]*$/D', $theme)) {
                throw new \InvalidArgumentException('Dialog header theme must be a CSS theme name.');
            }
            $this->headerTheme = $theme;
            $this->markAsModified();
        }

        /**
         * Configures whether opening the dialog blocks interaction with the page.
         *
         * @param bool $modal Whether to open as a modal.
         * @return void
         */
        public function setModal(bool $modal): void
        {
            $this->setHtmlAttribute('data-bs-modal', $modal ? 'true' : 'false');
            $this->markAsModified();
        }

        /**
         * Configures the backdrop of a modal dialog.
         *
         * @param bool|'static' $backdrop True to allow outside-click dismissal, false for no backdrop, or static to keep it open.
         * @return void
         * @throws \InvalidArgumentException If a string other than static is provided.
         */
        public function setBackdrop(bool|string $backdrop): void
        {
            if (is_string($backdrop) && $backdrop !== 'static') {
                throw new \InvalidArgumentException('Dialog backdrop must be true, false, or static.');
            }
            $this->setHtmlAttribute('data-bs-backdrop', is_bool($backdrop) ? ($backdrop ? 'true' : 'false') : $backdrop);
            $this->markAsModified();
        }

        /**
         * Sets the blur radius applied to the modal backdrop.
         *
         * @param int|null $pixels The radius in pixels, or null to restore the Bootstrap default.
         * @return void
         * @throws \InvalidArgumentException If the radius is negative.
         */
        public function setBackdropBlur(?int $pixels): void
        {
            if ($pixels !== null && $pixels < 0) {
                throw new \InvalidArgumentException('Dialog backdrop blur cannot be negative.');
            }
            $this->setCssStyle('--bs-dialog-backdrop-blur', $pixels === null ? null : $pixels . 'px');
        }

        /**
         * Controls whether Escape dismisses the dialog.
         *
         * @param bool $enabled Whether to allow Escape dismissal.
         * @return void
         */
        public function setCloseOnEscape(bool $enabled): void
        {
            $this->setHtmlAttribute('data-bs-keyboard', $enabled ? 'true' : 'false');
            $this->markAsModified();
        }

        /**
         * Adds a QCubed button to the footer.
         *
         * @param string $text The visible button label.
         * @param string|null $controlId Optional QCubed control ID.
         * @return Button The button for configuring appearance and actions.
         * @throws \QCubed\Exception\Caller If the control cannot be registered.
         */
        public function addFooterButton(string $text, ?string $controlId = null): Button
        {
            $button = new Button($this, $controlId);
            $button->Text = $text;
            $button->UseWrapper = false;
            $button->CssClass = 'btn-solid theme-secondary';
            $this->footerButtons[] = $button;
            $this->markAsModified();
            return $button;
        }

        /**
         * Queues Bootstrap to open the dialog on the client.
         *
         * @param string|null $triggerId Optional ID of the control that opened the dialog.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        public function show(?string $triggerId = null): void
        {
            Bootstrap::loadJS($this);
            Application::executeControlCommand($this->ControlId, 'qcubedBs6Dialog', BOOTSTRAP_6_MODULE_URL, 'show', $triggerId);
        }

        /**
         * Queues Bootstrap to close the dialog on the client.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        public function hide(): void
        {
            Bootstrap::loadJS($this);
            Application::executeControlCommand($this->ControlId, 'qcubedBs6Dialog', BOOTSTRAP_6_MODULE_URL, 'hide');
        }

        /**
         * Registers the Bootstrap event bridge for this dialog.
         *
         * @return void
         */
        protected function makeJqWidget(): void
        {
            parent::makeJqWidget();
            Application::executeControlCommand($this->ControlId, 'qcubedBs6Dialog', BOOTSTRAP_6_MODULE_URL);
        }

        /**
         * Renders the header, body, and optional footer inside a native dialog.
         *
         * @return string The Bootstrap dialog markup.
         * @throws \QCubed\Exception\Caller
         */
        protected function getControlHtml(): string
        {
            Bootstrap::loadJS($this);

            $headingId = $this->ControlId . '_title';
            $title = $this->title === '' ? '' : Html::renderTag('h2', [
                'id' => $headingId,
                'class' => 'dialog-title',
            ], QString::htmlEntities($this->title));
            $close = Html::renderTag('button', [
                'type' => 'button',
                'class' => 'btn-close ms-auto',
                'data-bs-dismiss' => 'dialog',
                'aria-label' => 'Close',
            ], '');

            // Render footer children first so the panel does not include them in the body.
            $buttons = '';
            foreach ($this->footerButtons as $button) {
                $buttons .= $button->render(false);
            }

            $header = ['class' => 'dialog-header'];
            if ($this->headerTheme !== null) {
                $header['class'] .= ' theme-' . $this->headerTheme;
                $header['style'] = 'background-color: var(--bs-theme-bg-subtle); color: var(--bs-theme-fg-emphasis)';
            }
            $inner = Html::renderTag('div', $header, $title . $close)
                . Html::renderTag('div', ['class' => 'dialog-body'], $this->getInnerHtml());
            if ($buttons !== '') {
                $inner .= Html::renderTag('div', ['class' => 'dialog-footer'], $buttons);
            }

            $attributes = $this->title === ''
                ? ['aria-label' => $this->getHtmlAttribute('aria-label') ?? 'Dialog']
                : ['aria-labelledby' => $headingId];
            // Keep the header, body and footer in one intrinsic sizing box inside the native dialog.
            $content = Html::renderTag('div', [
                'class' => 'd-flex flex-column flex-grow-1',
                'style' => 'min-height: 0; min-width: 0',
            ], $inner);
            return $this->renderTag('dialog', $attributes, [
                'overflow' => $this->getCssStyle('overflow') ?? 'auto',
            ], $content);
        }
    }
