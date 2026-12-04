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
    use QCubed\Project\Control\Checkbox as CheckboxBase;
    use QCubed\QString;
    use QCubed\Type;

    /**
     * Checkbox form control that renders a standard checkbox or switch-style input with optional label text.
     *
     * Supports inline layout, switch presentation, checked-state rendering, label alignment, and delegated virtual property access through the base control infrastructure.
     */
    class Checkbox extends CheckboxBase
    {
        protected string $strCssClass = 'check';
        protected ?bool $blnInline = false;
        protected bool $blnSwitch = false;

        /**
         * Renders the button input markup, applying checked state, CSS classes, switch-specific attributes, and optional label text.
         *
         * @param array $attrOverride Attribute values to override or add when rendering the input element.
         *
         * @return string Rendered HTML markup for the button input, optionally wrapped with switch and label markup.
         */
        protected function renderButton(array $attrOverride): string
        {
            if ($this->blnChecked) {
                $attrOverride['checked'] = 'checked';
            }

            $switchClass = 'switch';
            if ($this->blnSwitch) {
                $classes = preg_split('/\s+/', trim($attrOverride['class'] ?? $this->CssClass));
                $switchClass = trim($switchClass . ' ' . implode(' ', array_diff($classes, ['check', 'switch'])));
                $attrOverride['class'] = null;
                $attrOverride['role'] = 'switch';
                $attrOverride['switch'] = '';
            } else {
                $class = $attrOverride['class'] ?? $this->CssClass;
                Html::addClass($class, 'check');
                $attrOverride['class'] = $class;
            }

            $input = Html::renderTag('input', $this->renderHtmlAttributes($attrOverride), null, true);
            if ($this->blnSwitch) {
                $input = Html::renderTag('div', ['class' => $switchClass], $input);
            }

            $text = $this->strText ?? '';
            if ($text === '') {
                return $input;
            }

            $text = $this->blnHtmlEntities ? QString::htmlEntities($text) : $text;
            $label = Html::renderTag(
                'label',
                $this->renderLabelAttributes() . ' for="' . htmlspecialchars($this->ControlId) . '"',
                $text
            );
            $contents = $this->strTextAlign === Html::TEXT_ALIGN_LEFT ? $label . $input : $input . $label;
            return Html::renderTag('div', ['class' => $this->blnInline ? 'form-field d-inline-flex' : 'form-field'], $contents);
        }

        /**
         * Retrieves the value of a virtual property by name.
         *
         * @param string $strName Name of the virtual property to retrieve.
         *
         * @return mixed The value of the requested virtual property.
         * @throws \QCubed\Exception\Caller
         */
        public function __get(string $strName): mixed
        {
            return match ($strName) {
                'Inline' => $this->blnInline,
                'Switch' => $this->blnSwitch,
                default => parent::__get($strName),
            };
        }

        /**
         * Sets the value of a virtual property by name.
         *
         * @param string $strName Name of the virtual property to set.
         * @param mixed $mixValue Value to assign to the virtual property.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         * @throws \QCubed\Exception\InvalidCast
         * @throws \Throwable
         */
        public function __set(string $strName, mixed $mixValue): void
        {
            switch ($strName) {
                case 'Inline':
                    $this->blnInline = Type::cast($mixValue, Type::BOOLEAN);
                    break;
                case 'Switch':
                    $this->blnSwitch = Type::cast($mixValue, Type::BOOLEAN);
                    break;
                default:
                    parent::__set($strName, $mixValue);
                    return;
            }
            $this->markAsModified();
        }
    }
