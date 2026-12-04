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
    use QCubed\Type;

    /**
     * Class Pager
     *
     * A simple bootstrap paginator that works more like a pager than a paginator. Shows next and previous arrows, and
     * a page number.
     *
     * We use the pagination class rather than the pager class, because the bootstrap pager has some issues with vertical alignment when
     * using the previous and next classes. The pagination class gives a more pleasing presentation.
     *
     * @property bool $AddArrow add the arrow to the previous and next buttons
     * @property bool $Spread Spread the buttons out rather than bunch them
     * @property-write int $Size One of SMALL, MEDIUM or LARGE to specify how to draw the paginator buttons
     * @package QCubed\Bootstrap
     */
    class Pager extends Paginator
    {
        /** @var bool Set the buttons to the left and right side of the parent object, vs. bunched in the middle */
        protected bool $blnSpread = false;

        protected int $intItemsPerPage = 5;

        /**
         * Generates the HTML for the previous navigation buttons.
         *
         * @return string The rendered HTML for the previous direction buttons.
         */
        protected function getPreviousButtonsHtml(): string
        {
            return $this->renderDirection(true);
        }

        /**
         * Returns the rendered HTML for the next navigation buttons.
         *
         * @return string The next buttons HTML.
         */
        protected function getNextButtonsHtml(): string
        {
            return $this->renderDirection(false);
        }

        /**
         * Returns the rendered pagination control HTML after binding the paginated control data.
         *
         * @return string The pagination control HTML.
         * @throws \QCubed\Exception\Caller
         */
        public function getControlHtml(): string
        {
            $this->objPaginatedControl->dataBind();

            $pageCount = $this->PageCount;
            if ($pageCount < 1) {
                return $this->renderPagination('');
            }

            $current = $this->intPageNumber . ' / ' . $pageCount;
            $items = $this->getPreviousButtonsHtml()
                . $this->renderPageMarker($current, 'active', ['aria-current' => 'page'])
                . $this->getNextButtonsHtml();

            $alignment = $this->blnSpread ? 'justify-content-between' : '';
            return $this->renderPagination($items, $alignment);
        }

        /**
         * Magic method to retrieve the value of a property.
         *
         * @param string $strName The name of the property to retrieve.
         *
         * @return mixed The value of the property.
         * @throws Caller If the property is not found.
         */
        public function __get(string $strName): mixed
        {
            switch ($strName) {
                case 'AddArrow': return $this->blnAddArrow;
                case 'Spread': return $this->blnSpread;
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
         * Magic method to set the value of a property.
         *
         * @param string $strName The name of the property to set.
         * @param mixed $mixValue The value to assign to the specified property.
         *
         * @return void
         * @throws Caller If an invalid value is provided or the property does not exist.
         * @throws \Exception
         */
        public function __set(string $strName, mixed $mixValue): void
        {
            switch ($strName) {
                case 'AddArrow':
                    try {
                        $this->blnAddArrow = Type::cast($mixValue, Type::BOOLEAN);
                        break;
                    } catch (Caller $objExc) {
                        $objExc->incrementOffset();
                        throw $objExc;
                    }
                case 'Spread':
                    try {
                        $this->blnSpread = Type::cast($mixValue, Type::BOOLEAN);
                        break;
                    } catch (Caller $objExc) {
                        $objExc->incrementOffset();
                        throw $objExc;
                    }
                case 'Size':
                    try {
                        $this->intSize = Type::cast($mixValue, Type::INTEGER);
                        break;
                    } catch (Caller $objExc) {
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
