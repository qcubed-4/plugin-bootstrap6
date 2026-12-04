<?php
    /**
     *
     * Part of the QCubed PHP framework.
     *
     * @license MIT
     *
     */

    namespace QCubed\Bootstrap6;

    use QCubed\Html;
    use QCubed\QString;

    /**
     * Represents a dropdown navigation item that can contain nested menus and link items.
     *
     * Provides methods for adding submenu entries, adding link entries, rendering the dropdown
     * toggle, and supplying attributes for the submenu container.
     *
     * @throws \QCubed\Exception\Caller
     * @throws \QCubed\Exception\InvalidCast
     */
    class NavbarDropdown extends NavbarItem
    {
        /**
         * Initializes the instance with the specified name.
         *
         * @param string $strName The name used to initialize the instance.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        public function __construct(string $strName)
        {
            parent::__construct($strName);
        }

        /**
         * Creates a new submenu with the specified label, adds it to this menu, and returns it.
         *
         * @param string $label The label for the submenu to add.
         *
         * @return self The newly created submenu.
         * @throws \QCubed\Exception\Caller
         * @throws \QCubed\Exception\InvalidCast
         */
        public function addMenu(string $label): self
        {
            $menu = new self($label);
            $this->addItem($menu);
            return $menu;
        }

        /**
         * Adds a link item to the navbar using the specified text, URL, and optional value.
         *
         * @param string $text The display text for the link.
         * @param string $url The URL assigned to the link.
         * @param string|null $value The optional value associated with the link item.
         *
         * @return NavbarItem The newly created navbar item.
         * @throws \QCubed\Exception\Caller
         * @throws \QCubed\Exception\InvalidCast
         */
        public function addLink(string $text, string $url, ?string $value = null): NavbarItem
        {
            $item = new NavbarItem($text, $value, $url);
            $this->addItem($item);
            return $item;
        }

        /**
         * Returns the rendered text for the navigation item.
         *
         * @return string The rendered navigation item text.
         */
        public function getItemText(): string
        {
            return $this->renderToggle('nav-link', true);
        }

        /**
         * Renders a toggle button for the menu item with the specified CSS class and root state.
         *
         * @param string $class The CSS class assigned to the toggle button.
         * @param bool $isRoot Whether the toggle belongs to a root menu item.
         *
         * @return string The rendered toggle button markup.
         */
        public function renderToggle(string $class, bool $isRoot): string
        {
            $attributes = ['type' => 'button', 'class' => $class, 'aria-expanded' => 'false'];
            if ($isRoot) {
                $attributes['data-bs-toggle'] = 'menu';
            }
            return Html::renderTag('button', $attributes, QString::htmlEntities($this->strName));
        }

        /**
         * Returns the attributes applied to the sub-tag.
         *
         * @return array The sub-tag attributes.
         */
        public function getSubTagAttributes(): array
        {
            return ['class' => 'menu'];
        }
    }
