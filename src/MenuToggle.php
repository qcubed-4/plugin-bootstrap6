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
    use QCubed\Html;
    use QCubed\QString;

    /**
     * Renders a toggleable Bootstrap-style menu control with a configurable trigger button.
     *
     * Supports menu links, dividers, nested submenus, and action buttons while integrating
     * with the QCubed control lifecycle for rendering and modification tracking.
     *
     * The control does not process posted form data and always validates successfully.
     *
     * @license MIT
     */
    class MenuToggle extends ControlBase
    {
        protected string $strCssClass = 'd-inline-block';

        private Button $trigger;
        /** @var list<NavbarItem|Button> */
        private array $items = [];

        /**
         * Initializes the menu control and configures its trigger button.
         *
         * @param ControlBase|FormBase $parent The parent control or form that owns this control.
         * @param string|null $controlId Optional control identifier.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        public function __construct(ControlBase|FormBase $parent, ?string $controlId = null)
        {
            parent::__construct($parent, $controlId);
            $this->trigger = new Button($this);
            $this->trigger->Text = 'Menu';
            $this->trigger->UseWrapper = false;
            $this->trigger->CssClass = 'btn-solid theme-primary';
            $this->trigger->setHtmlAttribute('data-bs-toggle', 'menu');
            $this->trigger->setHtmlAttribute('aria-expanded', 'false');
            $this->trigger->setHtmlAttribute('aria-controls', $this->ControlId . '_menu');
        }

        /**
         * Gets the trigger button.
         *
         * @return Button The trigger button.
         */
        public function getTrigger(): Button
        {
            return $this->trigger;
        }

        /**
         * Adds a link item to the navbar.
         *
         * @param string $label The link label.
         * @param string $url The link URL.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        public function addLink(string $label, string $url): void
        {
            $this->append(new NavbarItem($label, null, $url));
        }

        /**
         * Adds a divider to the navbar.
         *
         * @return void
         */
        public function addDivider(): void
        {
            $this->append(new NavbarDivider());
        }

        /**
         * Adds a dropdown menu to the navbar.
         *
         * @param string $label The label for the dropdown menu.
         *
         * @return NavbarDropdown The added dropdown menu.
         * @throws \QCubed\Exception\Caller
         */
        public function addMenu(string $label): NavbarDropdown
        {
            $submenu = new NavbarDropdown($label);
            $this->append($submenu);
            return $submenu;
        }

        /**
         * Adds an action item button to the menu.
         *
         * @param string $label The text displayed for the action item.
         * @param string|null $controlId The optional control identifier for the button.
         *
         * @return Button The created action item button.
         * @throws \QCubed\Exception\Caller
         */
        public function addActionItem(string $label, ?string $controlId = null): Button
        {
            $button = new Button($this, $controlId);
            $button->Text = $label;
            $button->UseWrapper = false;
            $button->CssClass = 'menu-item';
            $this->append($button);
            return $button;
        }

        /**
         * Appends an item to the collection and marks it as modified.
         *
         * @param NavbarItem|Button $item The item to append.
         *
         * @return void
         */
        private function append(NavbarItem|Button $item): void
        {
            $this->items[] = $item;
            $this->markAsModified();
        }

        /**
         * Parses the submitted POST data.
         *
         * @return void
         */
        public function parsePostData(): void
        {
        }

        /**
         * Validates the current instance.
         *
         * @return bool True if validation succeeds.
         */
        public function validate(): bool
        {
            return true;
        }

        /**
         * Generates the HTML markup for the control, including its trigger and menu items.
         *
         * @return string The rendered control HTML.
         * @throws \QCubed\Exception\Caller
         */
        protected function getControlHtml(): string
        {
            Bootstrap::loadJS($this);
            $trigger = $this->trigger->render(false);
            $menu = Html::renderTag('div', ['class' => 'menu', 'id' => $this->ControlId . '_menu'],
                $this->renderItems($this->items));
            return $this->renderTag('div', null, null, $trigger . $menu);
        }

        /**
         * Renders the provided navigation items as an HTML string.
         *
         * @param array $items The navigation items to render.
         *
         * @return string The rendered HTML for the navigation items.
         * @throws \QCubed\Exception\Caller
         */
        private function renderItems(array $items): string
        {
            $html = '';
            foreach ($items as $item) {
                $html .= match (true) {
                    $item instanceof Button => $item->render(false),
                    $item instanceof NavbarDivider => $item->getItemText(),
                    $item instanceof NavbarDropdown => Html::renderTag('div', ['class' => 'submenu'],
                        $item->renderToggle('menu-item', false)
                        . Html::renderTag('div', $item->getSubTagAttributes(), $this->renderItems($item->getAllItems()))),
                    $item instanceof NavbarItem => $item->renderLink('menu-item'),
                    default => Html::renderTag('a', ['class' => 'menu-item', 'href' => $item->Anchor],
                        QString::htmlEntities($item->Name)),
                };
            }
            return $html;
        }
    }
