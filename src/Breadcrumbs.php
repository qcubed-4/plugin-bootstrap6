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
    use QCubed\Html;
    use QCubed\QString;

    /**
     * Renders Bootstrap-compatible breadcrumb navigation for a QCubed control.
     *
     * Maintains an ordered trail of linked breadcrumb items, an optional current
     * page label, and optional divider text. The control outputs accessible
     * breadcrumb markup suitable for indicating the user's current location within
     * an application or site hierarchy.
     *
     * Part of the QCubed-4 PHP framework.
     *
     * @license MIT
     */
    class Breadcrumbs extends ControlBase
    {
        /** @var list<array{label: string, url: string}> */
        private array $links = [];
        private ?string $currentPage = null;
        private string $divider = '';

        /**
         * Adds a link with the specified label and URL.
         *
         * @param string $label The display label for the link.
         * @param string $url The URL associated with the link.
         *
         * @return void
         */
        public function addLink(string $label, string $url): void
        {
            $this->links[] = ['label' => $label, 'url' => $url];
            $this->markAsModified();
        }

        /**
         * Sets the current page label and marks the instance as modified.
         *
         * @param string $label The current page label.
         *
         * @return void
         */
        public function setCurrentPage(string $label): void
        {
            $this->currentPage = $label;
            $this->markAsModified();
        }

        /**
         * Sets the divider text and marks the instance as modified.
         *
         * @param string $text The divider text.
         *
         * @return void
         */
        public function setDivider(string $text): void
        {
            $this->divider = $text;
            $this->markAsModified();
        }

        /**
         * Parses POST data for the current request.
         *
         * @return void
         */
        public function parsePostData(): void
        {
        }

        /**
         * Validates the current instance.
         *
         * @return bool True when validation succeeds.
         */
        public function validate(): bool
        {
            return true;
        }

        /**
         * Builds the HTML markup for the breadcrumb navigation control.
         *
         * @return string The rendered breadcrumb navigation HTML.
         */
        protected function getControlHtml(): string
        {
            $items = [];
            foreach ($this->links as $link) {
                $anchor = Html::renderTag('a', ['class' => 'breadcrumb-link', 'href' => $link['url']],
                    QString::htmlEntities($link['label']));
                $items[] = Html::renderTag('li', ['class' => 'breadcrumb-item'], $anchor);
            }

            if ($this->currentPage !== null) {
                $label = Html::renderTag('span', ['class' => 'breadcrumb-link active'],
                    QString::htmlEntities($this->currentPage));
                $items[] = Html::renderTag('li', ['class' => 'breadcrumb-item', 'aria-current' => 'page'], $label);
            }

            $divider = Html::renderTag('li', ['class' => 'breadcrumb-divider', 'aria-hidden' => 'true'],
                QString::htmlEntities($this->divider));
            $list = Html::renderTag('ol', ['class' => 'breadcrumb'], implode($divider, $items));
            return $this->renderTag('nav', ['aria-label' => $this->getHtmlAttribute('aria-label') ?? 'Breadcrumb'],
                null, $list);
        }
    }
