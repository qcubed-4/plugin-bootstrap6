<?php

    /**
     *
     * Part of the QCubed-4 PHP framework.
     *
     * @license MIT
     *
     */

    namespace QCubed\Bootstrap6;

    use QCubed\Control\RadioButtonList;
    use QCubed\Html;
    use QCubed\TagStyler;
    use QCubed\Type;

    /**
     * Bootstrap 6 radio button list control that adapts QCubed radio list rendering to Bootstrap form and button group markup.
     *
     * Extends the base radio button list with Bootstrap-oriented CSS handling for standard radio rendering, list rendering, jQuery button rendering, and button set rendering. In button set mode, the control renders as a Bootstrap button group, applies button styling to item labels, suppresses jQuery widget initialization, and marks itself as modified when the selection changes. In other modes, rendering and selection behavior are delegated to the parent control with additional radio-specific class handling where appropriate.
     *
     * Supports virtual configuration values for button group styling, button styling, group naming, and checked state, while delegating unsupported virtual properties to the parent implementation.
     *
     * Part of the QCubed-4 PHP framework.
     *
     * @license MIT
     */
    class RadioList extends RadioButtonList
    {
        protected string $strButtonGroupClass = 'form-field';
        protected string $strButtonStyle = 'btn-outline theme-primary';
        protected bool $blnChecked = false;
        protected ?string $strGroupName = null;

        /**
         * Generates the HTML for an item using the appropriate label wrapping behavior for the current button mode.
         *
         * @param mixed $objItem The item to render.
         * @param int $intIndex The zero-based index of the item.
         * @param string|null $strTabIndex The tab index value to apply, or null when no tab index is specified.
         * @param bool $blnWrapLabel Whether the label should be wrapped when supported by the current button mode.
         *
         * @return string The rendered item HTML.
         */
        protected function getItemHtml(mixed $objItem, int $intIndex, ?string $strTabIndex, bool $blnWrapLabel): string
        {
            $wrapLabel = $this->intButtonMode === self::BUTTON_MODE_SET
                || ($this->intButtonMode === self::BUTTON_MODE_JQ && $blnWrapLabel);
            return parent::getItemHtml($objItem, $intIndex, $strTabIndex, $wrapLabel);
        }

        /**
         * Applies mode-specific CSS classes to the item and label attribute stylers after the parent attribute overrides are applied.
         *
         * @param object $objItem The item whose attributes are being overridden.
         * @param TagStyler $objItemAttributes The styler used to modify the item's attributes.
         * @param TagStyler $objLabelAttributes The styler used to modify the item's label attributes.
         *
         * @return void
         */
        protected function overrideItemAttributes(object $objItem, TagStyler $objItemAttributes, TagStyler $objLabelAttributes): void
        {
            parent::overrideItemAttributes($objItem, $objItemAttributes, $objLabelAttributes);
            if ($this->intButtonMode === self::BUTTON_MODE_SET) {
                $objLabelAttributes->addCssClass('btn-check');
                foreach (preg_split('/\s+/', trim($this->strButtonStyle), -1, PREG_SPLIT_NO_EMPTY) as $class) {
                    $objLabelAttributes->addCssClass($class);
                }
            } else {
                $objItemAttributes->addCssClass('radio');
                if ($this->usesInputCssClass()) {
                    foreach (preg_split('/\s+/', trim($this->CssClass ?? ''), -1, PREG_SPLIT_NO_EMPTY) as $class) {
                        $objItemAttributes->addCssClass($class);
                    }
                }
            }
        }

        /**
         * Renders the HTML attributes for the control, applying button group defaults or input CSS class handling when required.
         *
         * @param array|null $attributeOverrides Attribute values to override or supplement the control attributes.
         * @param array|null $styleOverrides Style values to override or supplement the control styles.
         *
         * @return string The rendered HTML attribute string.
         */
        public function renderHtmlAttributes(?array $attributeOverrides = null, ?array $styleOverrides = null): string
        {
            if ($this->intButtonMode === self::BUTTON_MODE_SET) {
                $class = $attributeOverrides['class'] ?? $this->CssClass;
                Html::addClass($class, 'btn-group');
                $attributeOverrides['class'] = $class;
                $attributeOverrides['role'] ??= 'group';
            } elseif ($this->usesInputCssClass()) {
                $attributeOverrides['class'] ??= null;
            }
            return parent::renderHtmlAttributes($attributeOverrides, $styleOverrides);
        }

        /**
         * Determines whether the control should use the input CSS class based on the current button mode.
         *
         * @return bool True when the input CSS class should be used, otherwise false.
         */
        private function usesInputCssClass(): bool
        {
            return $this->intButtonMode === null
                || $this->intButtonMode === self::BUTTON_MODE_NONE
                || $this->intButtonMode === self::BUTTON_MODE_LIST;
        }

        /**
         * Initializes the jQuery widget when the button mode is not set mode.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        public function makeJqWidget(): void
        {
            if ($this->intButtonMode !== self::BUTTON_MODE_SET) {
                parent::makeJqWidget();
            }
        }

        /**
         * Refreshes the selection state, marking the control as modified in set mode
         * or delegating selection refresh handling to the parent implementation.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        protected function refreshSelection(): void
        {
            if ($this->intButtonMode === self::BUTTON_MODE_SET) {
                $this->markAsModified();
            } else {
                parent::refreshSelection();
            }
        }

        /**
         * Retrieves the value of a supported virtual property by name.
         *
         * @param string $strName Name of the virtual property to retrieve.
         *
         * @return mixed The value of the requested property.
         * @throws \QCubed\Exception\Caller
         */
        public function __get(string $strName): mixed
        {
            return match ($strName) {
                'ButtonGroupClass' => $this->strButtonGroupClass,
                'ButtonStyle' => $this->strButtonStyle,
                'GroupName' => $this->strGroupName,
                'Checked' => $this->blnChecked,
                default => parent::__get($strName),
            };
        }

        /**
         * Sets a virtual property value and marks the control as modified when the property is handled locally.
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
                case 'ButtonStyle':
                    $this->strButtonStyle = Type::cast($mixValue, Type::STRING);
                    break;
                case 'ButtonGroupClass':
                    $this->strButtonGroupClass = Type::cast($mixValue, Type::STRING);
                    break;
                case 'GroupName':
                    $this->strGroupName = Type::cast($mixValue, Type::STRING);
                    break;
                case 'Checked':
                    $this->blnChecked = Type::cast($mixValue, Type::BOOLEAN);
                    break;
                default:
                    parent::__set($strName, $mixValue);
                    return;
            }
            $this->markAsModified();
        }
    }
