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
    use QCubed\Control\DataRepeater;
    use QCubed\Control\FormBase;
    use QCubed\Html;
    use QCubed\QString;
    use QCubed\Type;

    /**
     * Bootstrap accordion control backed by a data repeater.
     *
     * Renders collapsible sections using either sections added directly to the control
     * or an inherited data source. Section headings, bodies, and footers can be rendered
     * through a drawing callback for custom output, while simple title and text arrays
     * are rendered automatically with escaped content.
     *
     * Supports configuring whether multiple sections may be open at the same time,
     * selecting an initially open section, and applying a Bootstrap panel style to each
     * accordion item.
     *
     * Part of the QCubed-4 PHP framework.
     *
     * @license MIT
     */
    class Accordion extends DataRepeater
    {
        const string RENDER_HEADER = 'header';
        const string RENDER_BODY = 'body';
        const string RENDER_FOOTER = 'footer';

        protected string $strCssClass = 'accordion';
        protected int $intCurrentOpenItem = 0;
        protected mixed $drawingCallback = null;
        protected string $strPanelStyle = '';

        private bool $allowMultiple = false;
        /** @var list<array{title: string, text: string}> */
        private array $sections = [];

        /**
         * Initializes the control with the given parent and optional control ID.
         *
         * @param ControlBase|FormBase $parent The parent control or form.
         * @param string|null $controlId Optional control identifier.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        public function __construct(ControlBase|FormBase $parent, ?string $controlId = null)
        {
            parent::__construct($parent, $controlId);
            $this->strTemplate = __DIR__ . '/accordion.tpl.php';
        }

        /**
         * Adds a section with the given title and text, then marks the control as modified.
         *
         * @param string $title The section title.
         * @param string $text The section text content.
         *
         * @return void
         */
        public function addSection(string $title, string $text): void
        {
            $this->sections[] = ['title' => $title, 'text' => $text];
            $this->markAsModified();
        }

        /**
         * Sets whether multiple items can be selected or expanded at the same time.
         *
         * @param bool $allow Whether to allow multiple selections or expanded items.
         *
         * @return void
         */
        public function setAllowMultiple(bool $allow): void
        {
            $this->allowMultiple = $allow;
            $this->markAsModified();
        }

        /**
         * Sets the index of the item that should be open initially.
         *
         * @param int|null $index The zero-based index of the item to open initially, or null to leave all items closed.
         *
         * @return void
         */
        public function setInitiallyOpen(?int $index): void
        {
            $this->intCurrentOpenItem = $index ?? -1;
            $this->markAsModified();
        }

        /**
         * Sets the callback used for drawing operations and marks the control as modified.
         *
         * @param callable $callable The drawing callback to assign.
         *
         * @return void
         */
        public function setDrawingCallback(callable $callable): void
        {
            $this->drawingCallback = $callable;
            $this->markAsModified();
        }

        /**
         * Generates the control HTML, using the configured sections as the data source when available.
         *
         * @return string The rendered control HTML.
         * @throws \QCubed\Exception\Caller
         */
        protected function getControlHtml(): string
        {
            if ($this->sections !== []) {
                $this->objDataSource = $this->sections;
            }
            return parent::getControlHtml();
        }

        /**
         * Builds the attribute set for an accordion section.
         *
         * @return array<string, string|bool|null> The section attributes, including CSS class, group name, and open state.
         */
        protected function sectionAttributes(): array
        {
            $class = 'accordion-item';
            if ($this->strPanelStyle !== Bootstrap::PANEL_DEFAULT) {
                Html::addClass($class, $this->strPanelStyle);
            }
            return [
                'class' => $class,
                'name' => $this->allowMultiple ? null : $this->ControlId,
                'open' => $this->intCurrentItemIndex === $this->intCurrentOpenItem ? false : null,
            ];
        }

        /**
         * Renders the heading for the given item.
         *
         * Uses the drawing callback when available; otherwise, outputs the escaped title
         * value when the item is an array.
         *
         * @param mixed $item The item whose heading should be rendered.
         *
         * @return void
         */
        protected function renderHeading(mixed $item): void
        {
            if ($this->drawingCallback !== null) {
                ($this->drawingCallback)($this, self::RENDER_HEADER, $item, $this->intCurrentItemIndex);
            } elseif (is_array($item)) {
                echo QString::htmlEntities($item['title'] ?? '');
            }
        }

        /**
         * Renders the body content for the given item.
         *
         * Uses the configured drawing callback when available; otherwise, renders the
         * escaped text value from an array item.
         *
         * @param mixed $item The item whose body content should be rendered.
         *
         * @return void
         */
        protected function renderBody(mixed $item): void
        {
            if ($this->drawingCallback !== null) {
                ($this->drawingCallback)($this, self::RENDER_BODY, $item, $this->intCurrentItemIndex);
            } elseif (is_array($item)) {
                echo QString::htmlEntities($item['text'] ?? '');
            }
        }

        /**
         * Renders the footer for the given item by invoking the drawing callback when available.
         *
         * @param mixed $item The item associated with the footer being rendered.
         *
         * @return void
         */
        protected function renderFooter(mixed $item): void
        {
            if ($this->drawingCallback !== null) {
                ($this->drawingCallback)($this, self::RENDER_FOOTER, $item, $this->intCurrentItemIndex);
            }
        }

        /**
         * Renders or returns the provided toggle helper HTML.
         * Compatibility helper for drawing callbacks. The template supplies the summary toggle.
         *
         * @param string $strHtml The HTML content to render or return.
         * @param bool $blnRenderOutput Whether to output the HTML directly.
         *
         * @return string An empty string when rendered directly, or the HTML content when output is disabled.
         */
        public function renderToggleHelper(string $strHtml, bool $blnRenderOutput = true): string
        {
            if ($blnRenderOutput) {
                echo $strHtml;
                return '';
            }
            return $strHtml;
        }

        /**
         * Sets a dynamic property value, handling the panel style locally before delegating other properties to the parent implementation.
         *
         * @param string $strName The name of the property to set.
         * @param mixed $mixValue The value to assign to the property.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         * @throws \QCubed\Exception\InvalidCast
         * @throws \Throwable
         */
        public function __set(string $strName, mixed $mixValue): void
        {
            if ($strName === 'PanelStyle') {
                $this->strPanelStyle = Type::cast($mixValue, Type::STRING) ?? '';
                $this->markAsModified();
                return;
            }
            parent::__set($strName, $mixValue);
        }
    }
