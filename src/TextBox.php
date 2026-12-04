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
    use QCubed\Project\Control\TextBox as TextBoxBase;
    use QCubed\Exception\Caller;
    use QCubed\Exception\InvalidCast;
    use QCubed\Project\Application;

    /**
     * TextBox
     * Supports optional Bootstrap 6 input groups and password strength meters.
     *
     * Two ways to create a textbox with input groups: Either use this class, or use the InputGroup trait in your base
     * \QCubed\Project\Control\TextBox class.
     *
     * @property string|null $SizingClass Group size class such as input-group-sm or input-group-lg.
     * @property string|null $LeftText Text to appear to the left of the input item.
     * @property string|null $RightText Text to appear to the right of the input item.
     *
     */
    class TextBox extends TextBoxBase
    {
        use InputGroupTrait;

        private ?string $strengthMeterId = null;

        /** @var array<string, string> */
        private array $strengthMessages = [];

        /**
         * Constructor method for initializing an object.
         *
         * @param ControlBase|FormBase $objParent The parent control or form.
         * @param string|null $strControlId The optional control ID.
         *
         * @return void
         * @throws Caller
         */
        public function __construct(ControlBase|FormBase $objParent, ?string $strControlId = null)
        {
            parent::__construct($objParent, $strControlId);

            $this->addCssClass(Bootstrap::FORM_CONTROL);
        }

        /**
         * Connects this field to a Bootstrap strength meter rendered by the template.
         *
         * @param array<string, string>|list<string> $messages Named overrides or a list of four labels in strength order.
         */
        public function attachStrengthMeter(string $meterId, array $messages = []): void
        {
            if ($messages !== [] && array_is_list($messages)) {
                if (count($messages) !== 4) {
                    throw new \InvalidArgumentException('Provide four strength messages in weak, fair, good, strong order.');
                }

                $messages = array_combine(['weak', 'fair', 'good', 'strong'], $messages);
            }

            if ($this->strengthMeterId !== $meterId || $this->strengthMessages !== $messages) {
                $this->strengthMeterId = $meterId;
                $this->strengthMessages = $messages;
                $this->markAsModified();
            }
        }

        /**
         * Builds the jQuery widget for this control and initializes the Bootstrap strength meter when configured.
         *
         * @return void
         */
        protected function makeJqWidget(): void
        {
            parent::makeJqWidget();

            if ($this->strengthMeterId !== null) {
                Application::executeControlCommand(
                    $this->ControlId,
                    'qcubedBs6Strength',
                    BOOTSTRAP_6_MODULE_URL,
                    $this->strengthMeterId,
                    $this->strengthMessages
                );
            }
        }

        /**
         * Generates and returns the HTML for the control, wrapped in an input group.
         *
         * @return string The formatted HTML string for the control.
         * @throws Caller
         */
        protected function getControlHtml(): string
        {
            if ($this->strengthMeterId !== null) {
                Bootstrap::loadJS($this);
            }

            $strToReturn = parent::getControlHtml();

            return $this->wrapInputGroup($strToReturn);
        }

        /**
         * Handles the retrieval of property values dynamically.
         *
         * @param string $strName The name of the property being accessed.
         *
         * @return mixed The value of the requested property, if it exists.
         * @throws Caller If the property does not exist or is inaccessible.
         */
        public function __get(string $strName): mixed
        {
            switch ($strName) {
                case "SizingClass": return $this->sizingClass();
                case "LeftText": return $this->leftText();
                case "RightText": return $this->rightText();
                default:
                    try {
                        return parent::__get($strName);
                    } catch (Caller $objExc) {
                        $objExc->incrementOffset();
                        throw $objExc;
                    }
            }
        }

        /**
         * Handles the dynamic setting of property values.
         *
         * @param string $strName The name of the property being assigned a value.
         * @param mixed $mixValue The value to assign to the specified property.
         *
         * @return void
         * @throws InvalidCast If the provided value cannot be cast to the appropriate type for the property.
         * @throws Caller|\Throwable If the property does not exist or is otherwise inaccessible.
         */
        public function __set(string $strName, mixed $mixValue): void
        {
            switch ($strName) {
                case "SizingClass":
                    try {
                        $this->setSizingClass($mixValue);
                        break;
                    } catch (InvalidCast $objExc) {
                        $objExc->incrementOffset();
                        throw $objExc;
                    }

                case "LeftText":
                    try {
                        $this->setLeftText($mixValue);
                        break;
                    } catch (InvalidCast $objExc) {
                        $objExc->incrementOffset();
                        throw $objExc;
                    }

                case "RightText":
                    try {
                        $this->setRightText($mixValue);
                        break;
                    } catch (InvalidCast $objExc) {
                        $objExc->incrementOffset();
                        throw $objExc;
                    }

                default:
                    try {
                        parent::__set($strName, $mixValue);
                    } catch (Caller $objExc) {
                        $objExc->incrementOffset();
                        throw $objExc;
                    }
                    break;
            }
        }
    }
