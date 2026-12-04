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
    use QCubed\QString;

    /**
     * Represents a Bootstrap toast that a QCubed action can show or hide.
     *
     * The body uses the standard Label text properties. Bootstrap handles
     * transitions, dismissal, and the optional auto-hide timer.
     *
     * @license MIT
     */
    class Toast extends Label
    {
        protected string $strCssClass = 'toast';
        protected string $strTagName = 'div';
        protected bool $blnUseWrapper = false;

        private string $title = '';
        private ?string $theme = null;
        private ?int $autoHideDelay = 5000;
        private ?string $closeLabel = 'Close';

        /**
         * Sets the optional title displayed in the toast header.
         *
         * @param string $title The plain-text title, or an empty string for a headerless toast.
         * @return void
         */
        public function setTitle(string $title): void
        {
            $this->title = $title;
            $this->markAsModified();
        }

        /**
         * Applies a Bootstrap theme to the entire toast.
         *
         * @param string|null $theme A theme name such as primary or accent, or null for the default.
         * @return void
         * @throws \InvalidArgumentException If the theme is not a valid CSS theme name.
         */
        public function setTheme(?string $theme): void
        {
            if ($theme !== null && !preg_match('/^[a-z][a-z0-9-]*$/D', $theme)) {
                throw new \InvalidArgumentException('Toast theme must be a CSS theme name.');
            }
            $this->theme = $theme;
            $this->markAsModified();
        }

        /**
         * Configures when the toast closes after it is shown.
         *
         * @param int|null $milliseconds A positive delay, or null to keep the toast open until dismissed.
         * @return void
         * @throws \InvalidArgumentException If a non-null delay is not positive.
         */
        public function setAutoHideDelay(?int $milliseconds): void
        {
            if ($milliseconds !== null && $milliseconds <= 0) {
                throw new \InvalidArgumentException('Toast auto-hide delay must be positive.');
            }
            $this->autoHideDelay = $milliseconds;
            $this->markAsModified();
        }

        /**
         * Sets the accessible name of the close button or removes the button.
         *
         * @param string|null $label The close button label, or null to omit it.
         * @return void
         */
        public function setCloseLabel(?string $label): void
        {
            $this->closeLabel = $label;
            $this->markAsModified();
        }

        /**
         * Queues Bootstrap to show the rendered toast in the browser.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        public function show(): void
        {
            Bootstrap::loadJS($this);
            Application::executeControlCommand($this->ControlId, 'qcubedBs6Toast', BOOTSTRAP_6_MODULE_URL, 'show');
        }

        /**
         * Queues Bootstrap to hide the toast while retaining it for reuse.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        public function hide(): void
        {
            Bootstrap::loadJS($this);
            Application::executeControlCommand($this->ControlId, 'qcubedBs6Toast', BOOTSTRAP_6_MODULE_URL, 'hide');
        }

        /**
         * Renders the toast body, optional heading and dismissal button.
         *
         * @return string The Bootstrap toast markup.
         * @throws \QCubed\Exception\Caller
         */
        protected function getControlHtml(): string
        {
            Bootstrap::loadJS($this);
            $close = $this->closeLabel === null ? '' : Html::renderTag('button', [
                'type' => 'button',
                'class' => 'btn-close',
                'data-bs-dismiss' => 'toast',
                'aria-label' => $this->closeLabel,
            ], '');

            $content = parent::getInnerHtml();
            if ($this->title !== '') {
                $title = Html::renderTag('strong', ['class' => 'me-auto'], QString::htmlEntities($this->title));
                $content = Html::renderTag('div', ['class' => 'toast-header'], $title . $close)
                    . Html::renderTag('div', ['class' => 'toast-body'], $content);
            } else {
                $content = Html::renderTag('div', [
                    'class' => $close === '' ? 'toast-body' : 'toast-body d-flex align-items-center justify-content-between gap-3',
                ], $content . $close);
            }

            $class = $this->CssClass;
            if ($this->theme !== null) {
                Html::addClass($class, 'theme-' . $this->theme);
            }
            return $this->renderTag($this->strTagName, [
                'class' => $class,
                'role' => $this->getHtmlAttribute('role') ?? 'status',
                'aria-atomic' => 'true',
                'data-bs-autohide' => $this->autoHideDelay === null ? 'false' : 'true',
                'data-bs-delay' => $this->autoHideDelay,
            ], null, $content);
        }
    }
