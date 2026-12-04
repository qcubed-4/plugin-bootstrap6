<?php
    /**
     *
     * Part of the QCubed-4 PHP framework.
     *
     * @license MIT
     *
     */

    namespace QCubed\Bootstrap6;

    /**
     * Represents a divider item within a navigation menu.
     *
     * Provides a visual separator between groups of navbar items when rendered.
     *
     * Part of the QCubed-4 PHP framework.
     *
     * @license MIT
     */
    class NavbarDivider extends NavbarItem
    {
        public function getItemText(): string
        {
            return '<hr class="menu-divider">';
        }
    }
