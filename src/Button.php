<?php
    /**
     *
     * Part of the QCubed-4 PHP framework.
     *
     * @license MIT
     *
     */

    namespace QCubed\Bootstrap6;

    use QCubed\Exception\Caller;
    use QCubed\Exception\InvalidCast;
    use QCubed\Project\Application;
    use QCubed\Type;

    /**
     * Class Button
     *
     * Bootstrap 6 styled buttons
     * FontAwesome styled icons
     *
     * @property string $StyleClass
     * @property string $SizeClass
     * @property string $Glyph
     * @property bool $Tip
     * @property string $TooltipPlacement Preferred Bootstrap tooltip placement.
     *
     * Here has been implemented Bootstrap tooltip function. Where appropriate, you can activate Tooltip as follows:
     * $objButton->Tip = true;
     * $objButton->ToolTip = 'Text';
     * $objButton->TooltipPlacement = 'bottom';
     *
     * @package QCubed\Bootstrap
     */
    class Button extends \QCubed\Project\Control\Button
    {
        //protected string $strButtonStyle = Bootstrap::BUTTON_DEFAULT;
        protected string $strCssClass = "btn btn-default";
        protected ?string $strButtonSize = '';
        protected ?string $strGlyph = '';
        protected bool $blnTip = false;
        protected string $tooltipPlacement = 'top';

        /**
         * Sets the CSS class for the style and updates the internal button style property.
         *
         * @param string $strStyleClass The CSS class to be assigned.
         *
         * @return void
         * @throws Caller
         * @throws InvalidCast
         */
        public function setStyleClass(string $strStyleClass): void
        {
            $this->removeCssClass($this->strButtonStyle);
            $this->strButtonStyle = Type::cast($strStyleClass, Type::STRING);
            $this->addCssClass($this->strButtonStyle);
        }

        /**
         * Updates the size class of a button element by removing the current class,
         * setting the new size class, and adding the updated class.
         *
         * @param string $strSizeClass The new size class to be applied to the button.
         *
         * @return void
         * @throws Caller
         * @throws InvalidCast
         */
        public function setSizeClass(string $strSizeClass): void
        {
            $this->removeCssClass($this->strButtonStyle);
            $this->strButtonSize = Type::cast($strSizeClass, Type::STRING);
            $this->addCssClass($this->strButtonSize);
        }

        /**
         * Sets the Bootstrap tooltip placement after validating the supplied placement string.
         *
         * @param string $placement The tooltip placement value to apply.
         *
         * @return void
         *
         * @throws \InvalidArgumentException If the placement value is not a valid Bootstrap tooltip placement.
         */
        public function setTooltipPlacement(string $placement): void
        {
            $placement = trim($placement);
            $direction = '(?:(?:sm|md|lg|xl|2xl):)?(?:top|right|bottom|left)';
            if (!preg_match('/^' . $direction . '(?: +' . $direction . ')*$/D', $placement)) {
                throw new \InvalidArgumentException('Invalid Bootstrap tooltip placement.');
            }

            if ($this->tooltipPlacement !== $placement) {
                $this->tooltipPlacement = $placement;
                $this->markAsModified();
            }
        }

        /**
         * Renders the HTML attributes for the control, applying tooltip-related attributes
         * when tooltip support is enabled and merging any provided attribute or style overrides.
         *
         * @param array|null $attributeOverrides Optional attribute values to override or add during rendering.
         * @param array|null $styleOverrides Optional style values to override or add during rendering.
         *
         * @return string The rendered HTML attribute string.
         * @throws \QCubed\Exception\Caller
         */
        public function renderHtmlAttributes(?array $attributeOverrides = null, ?array $styleOverrides = null): string
        {
            if ($this->blnTip) {
                Bootstrap::loadJS($this);
                $attributeOverrides['title'] = null;
                $attributeOverrides['data-bs-toggle'] = 'tooltip';
                $attributeOverrides['data-bs-title'] = $this->ToolTip;
                $attributeOverrides['data-bs-placement'] = $this->tooltipPlacement;
            }

            return parent::renderHtmlAttributes($attributeOverrides, $styleOverrides);
        }

        /**
         * Initializes the jQuery widget for the control and attaches the Bootstrap tooltip
         * behavior when tooltips are enabled and the control is visible.
         *
         * @return void
         */
        protected function makeJqWidget(): void
        {
            parent::makeJqWidget();
            if ($this->blnTip && $this->Visible) {
                Application::executeControlCommand($this->ControlId, 'qcubedBs6Tooltip', BOOTSTRAP_6_MODULE_URL);
            }
        }

        /**
         * Retrieves the value of a dynamic property by name.
         *
         * @param string $strName The name of the property to retrieve.
         *
         * @return mixed The value of the requested property, or the parent value for unhandled property names.
         * @throws \QCubed\Exception\Caller
         */
        public function __get(string $strName): mixed
        {
            return match ($strName) {
                'Tip' => $this->blnTip,
                'TooltipPlacement' => $this->tooltipPlacement,
                default => parent::__get($strName),
            };
        }

        /**
         * Sets the value of a property based on the provided name and value.
         *
         * @param string $strName The name of the property to set.
         * @param mixed $mixValue The value to assign to the property.
         *
         * @return void
         * @throws Caller
         * @throws InvalidCast
         */
        public function __set(string $strName, mixed $mixValue): void
        {
            switch ($strName) {
                case "StyleClass":    // One of Bootstrap::ButtonDefault, ButtonPrimary, ButtonSuccess, ButtonInfo, ButtonWarning, ButtonDanger
                    $this->setStyleClass($mixValue);
                    break;

                case "SizeClass": // One of Bootstrap::ButtonLarge, ButtonMedium, ButtonSmall, ButtonExtraSmall
                    $this->setSizeClass($mixValue);
                    break;

                case "Glyph": // One of the glyph icons
                    $this->strGlyph = Type::cast($mixValue, Type::STRING);
                    break;

                case "Tip":
                    $enabled = Type::cast($mixValue, Type::BOOLEAN);
                    if ($this->blnTip !== $enabled) {
                        $this->blnTip = $enabled;
                        $this->markAsModified();
                    }
                    break;

                case "TooltipPlacement":
                    $this->setTooltipPlacement($mixValue);
                    break;

                case "PrimaryButton":
                    try {
                        $this->blnPrimaryButton = Type::cast($mixValue, Type::BOOLEAN);
                        $this->setStyleClass(Bootstrap::BUTTON_PRIMARY);
                        break;
                    } catch (InvalidCast $objExc) {
                        $objExc->incrementOffset();
                        throw $objExc;
                    }

                default:
                    try {
                        parent::__set($strName, $mixValue);
                    } catch (InvalidCast $objExc) {
                        $objExc->incrementOffset();
                        throw $objExc;
                    }
                    break;
            }
        }

        /**
         * Retrieves the inner HTML for the current object instance, appending a glyph icon
         * if it is defined.
         *
         * @return string The formatted inner HTML string, including the glyph icon if set.
         */
        protected function getInnerHtml(): string
        {
            $strToReturn = parent::getInnerHtml();
            if ($this->strGlyph) {
                $strToReturn = sprintf('<i class="%s" aria-hidden="true"></i>', $this->strGlyph) . $strToReturn;
            }
            return $strToReturn;
        }
    }
