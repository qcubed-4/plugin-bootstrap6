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
    use QCubed\QString;

    /**
     * Represents an avatar label control that can render either an image or text content.
     *
     * The control supports optional presence status indicators with accessible labels and
     * preserves an empty render target when no image or text is available, allowing later
     * updates without replacing the surrounding control structure.
     *
     * @see Label
     */
    class Avatar extends Label
    {
        private const array STATUS_LABELS = [
            'online' => 'Online',
            'offline' => 'Offline',
            'busy' => 'Busy',
            'away' => 'Away',
        ];

        protected string $strCssClass = 'avatar';
        protected string $strTagName = 'span';
        protected bool $blnUseWrapper = false;

        private string $imageUrl = '';
        private string $imageAlt = '';
        private ?string $status = null;
        private ?string $statusLabel = null;

        /**
         * Sets the image URL and alternative text, then marks the object as modified.
         *
         * @param string|null $url The image URL to set, or null to clear it.
         * @param string $alt The alternative text for the image.
         *
         * @return void
         */
        public function setImage(?string $url, string $alt = ''): void
        {
            $this->imageUrl = trim($url ?? '');
            $this->imageAlt = $alt;
            $this->markAsModified();
        }

        /**
         * Sets the avatar status and optional status label, then marks the object as modified.
         *
         * @param string|null $status The status to set, or null to clear it.
         * @param string|null $label The optional label associated with the status.
         *
         * @return void
         *
         * @throws \InvalidArgumentException If the specified status is not recognized.
         */
        public function setStatus(?string $status, ?string $label = null): void
        {
            if ($status !== null && !isset(self::STATUS_LABELS[$status])) {
                throw new \InvalidArgumentException('Unknown avatar status: ' . $status);
            }

            $this->status = $status;
            $this->statusLabel = $label;
            $this->markAsModified();
        }

        /**
         * Builds the control markup, preserving an empty update target when no image or text is available.
         *
         * @return string The rendered control markup.
         */
        protected function getControlHtml(): string
        {
            if ($this->imageUrl === '' && trim($this->strText ?? '') === '') {
                // Keep a target for a later AJAX update without displaying an avatar.
                return Html::renderTag('span', ['id' => $this->ControlId, 'hidden' => false], '');
            }

            return parent::getControlHtml();
        }

        /**
         * Builds the avatar inner markup from the configured image or text content,
         * optionally including the status indicator markup when a status is set.
         *
         * @return string Rendered inner HTML for the avatar.
         */
        protected function getInnerHtml(): string
        {
            $content = $this->imageUrl !== ''
                ? Html::renderTag('img', ['class' => 'avatar-img', 'src' => $this->imageUrl, 'alt' => $this->imageAlt], null, true)
                : QString::htmlEntities($this->strText ?? '');

            if ($this->status !== null) {
                $content .= Html::renderTag('span', [
                    'class' => 'avatar-status status-' . $this->status,
                    'role' => 'img',
                    'aria-label' => $this->statusLabel ?? self::STATUS_LABELS[$this->status],
                ], '');
            }

            return $content;
        }
    }
