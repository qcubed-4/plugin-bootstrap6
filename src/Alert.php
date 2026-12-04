<?php
    /**
     *
     * Part of the QCubed-4 PHP framework.
     *
     * @license MIT
     *
     */

    namespace QCubed\Bootstrap6;

    use QCubed\Control\ControlBase;
    use QCubed\Control\FormBase;
    use QCubed\Control\Panel;
    use QCubed\Html;
    use QCubed\Project\Application;
    use QCubed\Type;

    /**
     * Bootstrap 6 alert control for displaying contextual feedback messages within a QCubed form or control hierarchy.
     *
     * The control renders as a panel with Bootstrap alert styling and assigns the appropriate alert role for assistive
     * technologies. It can optionally render a dismiss button, load the required Bootstrap JavaScript behavior, and issue
     * client-side commands to close the alert.
     *
     * Part of the QCubed-4 PHP framework.
     *
     * @license MIT
     */
    class Alert extends Panel
    {
        protected string $strCssClass = 'alert';
        protected ?bool $blnDismissable = false;
        protected string $closeLabel = 'Close';

        /**
         * Initializes the control and assigns the alert role attribute.
         *
         * @param ControlBase|FormBase $objParent Parent control or form that owns this control.
         * @param string|null $strControlId Optional control identifier.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        public function __construct(ControlBase|FormBase $objParent, ?string $strControlId = null)
        {
            parent::__construct($objParent, $strControlId);
            $this->setHtmlAttribute('role', 'alert');
        }

        /**
         * Builds the inner markup for the alert, appending a dismiss button when the alert is dismissable.
         *
         * @return string The rendered inner HTML content.
         * @throws \QCubed\Exception\Caller
         */
        protected function getInnerHtml(): string
        {
            $content = parent::getInnerHtml();
            if (!$this->blnDismissable) {
                return $content;
            }

            Bootstrap::loadJS($this);
            return $content . Html::renderTag('button', [
                    'type' => 'button',
                    'class' => 'btn-close ms-auto',
                    'data-bs-dismiss' => 'alert',
                    'aria-label' => $this->closeLabel,
                ], '', false, true);
        }

        /**
         * Initializes the jQuery widget for the control and registers the Bootstrap alert behavior when dismissable and visible.
         *
         * @return void
         */
        protected function makeJqWidget(): void
        {
            parent::makeJqWidget();
            if ($this->blnDismissable && $this->Visible) {
                Application::executeControlCommand($this->ControlId, 'qcubedBs6Alert', BOOTSTRAP_6_MODULE_URL);
            }
        }

        /**
         * Closes the alert by hiding it, loading the required Bootstrap JavaScript, and issuing the client-side close
         * command.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        public function close(): void
        {
            $this->blnVisible = false;
            Bootstrap::loadJS($this);
            Application::executeControlCommand($this->ControlId, 'qcubedBs6Alert', BOOTSTRAP_6_MODULE_URL, 'close');
        }

        /**
         * Retrieves dynamic property values for dismissable state, close-button availability, or close label.
         *
         * @param string $strName The name of the property to retrieve.
         *
         * @return mixed The requested property value, or the value returned by the parent accessor.
         * @throws \QCubed\Exception\Caller
         */
        public function __get(string $strName): mixed
        {
            return match ($strName) {
                'Dismissable', 'HasCloseButton' => $this->blnDismissable,
                'CloseLabel' => $this->closeLabel,
                default => parent::__get($strName),
            };
        }

        /**
         * Sets configurable alert properties and marks the control as modified when visual output may change.
         *
         * @param string $strName The name of the property to set.
         * @param mixed $mixValue The value to assign to the property.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        public function __set(string $strName, mixed $mixValue): void
        {
            switch ($strName) {
                case 'Dismissable':
                case 'HasCloseButton':
                    $this->blnDismissable = Type::cast($mixValue, Type::BOOLEAN);
                    $this->markAsModified();
                    break;
                case 'CloseLabel':
                    $this->closeLabel = Type::cast($mixValue, Type::STRING);
                    $this->markAsModified();
                    break;
                case '_Visible':
                    $this->blnVisible = Type::cast($mixValue, Type::BOOLEAN);
                    break;
                default:
                    parent::__set($strName, $mixValue);
            }
        }
    }
