<?php
    /**
     *
     * Part of the QCubed-4 PHP framework.
     *
     * @license MIT
     *
     */

    namespace QCubed\Bootstrap6;

    use QCubed\Control\HListItem;
    use QCubed\Html;
    use QCubed\QString;

    /**
     * Represents an item intended for use in a Bootstrap navbar.
     *
     * Provides navbar-specific rendering behavior for list items by outputting
     * the item text as a navigation link. If no anchor target is supplied, a
     * default placeholder anchor is used to support styling and click handling.
     *
     * Part of the QCubed-4 PHP framework.
     *
     * @license MIT
     */
    class NavbarItem extends HListItem
    {
        /**
         * Constructor method for initializing the object with specified parameters.
         *
         * @param string $strText Optional text parameter, default is an empty string.
         * @param string|null $strValue Optional value parameter, default is null.
         * @param mixed $strAnchor Optional anchor parameter, default is set to '#' if not provided.
         *
         */
        public function __construct(string $strText = '', ?string $strValue = null, mixed $strAnchor = null)
        {
            parent::__construct($strText, $strValue);
            if ($strAnchor) {
                $this->strAnchor = $strAnchor;
            } else {
                $this->strAnchor = '#'; // need a default for attaching clicks and correct styling.
            }
        }

        /**
         * Retrieves the formatted text representation of the item.
         *
         * @return string The item's text, optionally wrapped in an anchor tag if an anchor value is set.
         */
        public function getItemText(): string
        {
            return $this->renderLink('nav-link');
        }

        /**
         * Renders an anchor link using the specified CSS class, the stored anchor URL, and the escaped link text.
         *
         * @param string $class CSS class to apply to the rendered anchor tag.
         *
         * @return string Rendered anchor link markup.
         */
        public function renderLink(string $class): string
        {
            return Html::renderTag('a', ['class' => $class, 'href' => $this->strAnchor],
                QString::htmlEntities($this->strName));
        }

        /**
         * Retrieves the attributes of a subtag.
         *
         * @return array|string|null Returns an array of attributes, a string, or null if no attributes are available.
         */
        public function getSubTagAttributes(): array|string|null
        {
            return null;
        }
    }
