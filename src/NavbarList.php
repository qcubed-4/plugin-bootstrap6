<?php
    /**
     *
     * Part of the QCubed-4 PHP framework.
     *
     * @license MIT
     *
     */

    namespace QCubed\Bootstrap6;

    use QCubed\Control\HList;
    use QCubed\Control\ListItemStyle;
    use QCubed\Html;

    /**
     * Represents a navigation bar list capable of rendering standard navigation items,
     * dropdown menus, nested dropdown menus, dividers, and custom item text.
     *
     * The list applies navigation-specific styling to each item and delegates rendering
     * to specialized navbar item objects when available. Dropdown items are rendered as
     * nested menu structures, while non-dropdown items fall back to the base list
     * rendering behavior.
     *
     * @extends HList
     */
    class NavbarList extends HList
    {
        protected string $strCssClass = 'navbar-nav';

        /**
         * Returns the style object for a navigation item with the navigation item CSS class applied.
         *
         * @param mixed $objItem The navigation item whose style should be retrieved.
         *
         * @return ListItemStyle|null The style object for the navigation item, or null if no style is available.
         * @throws \Exception
         */
        protected function getItemStyler(mixed $objItem): ?ListItemStyle
        {
            $style = parent::getItemStyler($objItem);
            $style->addCssClass('nav-item');
            return $style;
        }

        /**
         * Returns the HTML representation of a navigation item.
         *
         * @param mixed $objItem The navigation item to render.
         *
         * @return string The rendered HTML for the navigation item.
         * @throws \QCubed\Exception\Caller
         */
        protected function getItemHtml(mixed $objItem): string
        {
            if ($objItem instanceof NavbarDropdown) {
                return $this->renderMenu($objItem, $this->getItemStyler($objItem), true);
            }
            return parent::getItemHtml($objItem);
        }

        /**
         * Renders a navbar dropdown menu and its nested items as HTML.
         *
         * @param NavbarDropdown $menu The dropdown menu to render.
         * @param ListItemStyle $style The style used to render the menu list item attributes.
         * @param bool $isRoot Whether the menu is the root dropdown being rendered.
         *
         * @return string The rendered HTML for the dropdown menu.
         * @throws \Exception
         */
        private function renderMenu(NavbarDropdown $menu, ListItemStyle $style, bool $isRoot): string
        {
            $items = '';
            foreach ($menu->getAllItems() as $item) {
                $itemStyle = parent::getItemStyler($item);
                if ($item instanceof NavbarDropdown) {
                    $itemStyle->addCssClass('submenu');
                    $items .= $this->renderMenu($item, $itemStyle, false);
                    continue;
                }

                $content = match (true) {
                    $item instanceof NavbarDivider => $item->getItemText(),
                    $item instanceof NavbarItem => $item->renderLink('menu-item'),
                    default => parent::getItemText($item),
                };
                $items .= Html::renderTag('li', $itemStyle->renderHtmlAttributes(), $content);
            }
            $toggle = $isRoot ? $menu->getItemText() : $menu->renderToggle('menu-item', false);
            return Html::renderTag('li', $style->renderHtmlAttributes(),
                $toggle . Html::renderTag('ul', $menu->getSubTagAttributes(), $items));
        }

        /**
         * Adds a menu item to the navigation bar.
         *
         * @param NavbarItem $objMenuItem The menu item to add.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        public function addMenuItem(NavbarItem $objMenuItem): void
        {
            parent::addItem($objMenuItem);
        }

        /**
         * Returns the display text for a navigation item.
         *
         * @param mixed $objItem The navigation item whose text should be retrieved.
         *
         * @return string The display text for the navigation item.
         */
        protected function getItemText(mixed $objItem): string
        {
            return $objItem instanceof NavbarItem ? $objItem->getItemText() : parent::getItemText($objItem);
        }

        /**
         * Returns the attributes for the subtag associated with a navigation item.
         *
         * @param mixed $objItem The item for which subtag attributes should be retrieved.
         *
         * @return array|string|null The subtag attributes, or null if no attributes are defined.
         */
        public function getSubTagAttributes(mixed $objItem): array|string|null
        {
            return $objItem instanceof NavbarItem ? $objItem->getSubTagAttributes() : parent::getSubTagAttributes($objItem);
        }
    }
