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
    use QCubed\Exception\Caller;
    use QCubed\Html;
    use QCubed\Js;
    use QCubed\Project\Application;

    /**
     * Represents a Bootstrap-based carousel control for displaying a sequence of slide items.
     *
     * The control renders configured carousel items with optional captions, links, indicators,
     * directional navigation controls, and autoplay play or pause controls. It supports data-bound
     * item generation and validates that rendered entries are carousel item instances.
     */
    class Carousel extends HList
    {
        protected string $strCssClass = 'carousel slide';

        private bool $showArrows = true;
        private bool $showIndicators = true;

        /**
         * Sets whether autoplay is enabled.
         *
         * @param bool $enabled Whether autoplay should be enabled.
         *
         * @return void
         */
        public function setAutoplay(bool $enabled): void
        {
            $this->setHtmlAttribute('data-bs-autoplay', $enabled ? 'true' : null);
            $this->markAsModified();
        }

        /**
         * Sets the carousel cycling interval in milliseconds.
         *
         * @param int|null $milliseconds Interval duration in milliseconds, or null to disable the interval attribute.
         *
         * @return void
         */
        public function setInterval(?int $milliseconds): void
        {
            if ($milliseconds !== null && $milliseconds <= 0) {
                throw new \InvalidArgumentException('Carousel interval must be positive.');
            }
            $this->setHtmlAttribute('data-bs-interval', $milliseconds === null ? null : (string) $milliseconds);
            $this->markAsModified();
        }

        /**
         * Sets the carousel behavior when the end of the item sequence is reached.
         *
         * @param string $behavior End behavior to apply. Must be "loop", "wrap", or "stop".
         *
         * @return void
         *
         * @throws \InvalidArgumentException If the specified behavior is not supported.
         */
        public function setEnds(string $behavior): void
        {
            if (!in_array($behavior, ['loop', 'wrap', 'stop'], true)) {
                throw new \InvalidArgumentException('Carousel ends must be loop, wrap or stop.');
            }
            $this->setHtmlAttribute('data-bs-ends', $behavior);
            $this->markAsModified();
        }

        /**
         * Configures the visibility of navigation arrows and indicators.
         *
         * @param bool $arrows Whether navigation arrows should be shown.
         * @param bool $indicators Whether navigation indicators should be shown.
         *
         * @return void
         */
        public function setNavigation(bool $arrows = true, bool $indicators = true): void
        {
            $this->showArrows = $arrows;
            $this->showIndicators = $indicators;
            $this->markAsModified();
        }

        /**
         * Builds the rendered carousel item markup for all configured items.
         *
         * Validates that each item is a carousel item, renders its image, optional
         * anchor, optional caption, Bootstrap item classes, identifier, and interval
         * attribute, and marks the first item as active.
         *
         * @return string The concatenated carousel item markup.
         * @throws \QCubed\Exception\Caller
         */
        protected function getItemsHtml(): string
        {
            $html = '';
            $active = true;
            foreach ($this->getAllItems() as $item) {
                if (!$item instanceof CarouselItem) {
                    throw new Caller('Carousel items must be CarouselItem instances');
                }

                $image = Html::renderTag('img', [
                    'class' => 'd-block w-100',
                    'src' => $item->ImageUrl,
                    'alt' => $item->AltText ?? '',
                ], null, true);
                if ($item->Anchor) {
                    $image = Html::renderTag('a', ['href' => $item->Anchor], $image);
                }
                $caption = $item->Text === '' ? '' : Html::renderTag('div', [
                    'class' => 'carousel-caption p-2',
                ], $item->Text);
                $html .= Html::renderTag('div', [
                    'class' => $active ? 'carousel-item active' : 'carousel-item',
                    'id' => $item->Id,
                    'data-bs-interval' => $item->getInterval(),
                ], $image . $caption);
                $active = false;
            }
            return $html;
        }

        /**
         * Builds the Bootstrap carousel indicator button markup for all carousel items.
         *
         * Creates one indicator button per item, targeting this carousel control and assigning
         * the corresponding slide index. The first indicator is marked as active and current
         * for initial carousel state and accessibility.
         *
         * @return string Rendered HTML markup for the carousel indicators.
         */
        protected function getIndicatorsHtml(): string
        {
            $html = '';
            for ($index = 0; $index < $this->getItemCount(); $index++) {
                $html .= Html::renderTag('button', [
                    'type' => 'button',
                    'data-bs-target' => '#' . $this->ControlId,
                    'data-bs-slide-to' => $index,
                    'class' => $index === 0 ? 'active' : null,
                    'aria-current' => $index === 0 ? 'true' : null,
                    'aria-label' => 'Slide ' . ($index + 1),
                ], '');
            }
            return $html;
        }

        /**
         * Generates the carousel control markup.
         *
         * Loads the required Bootstrap JavaScript, invokes the data binder when present,
         * renders carousel items, and adds navigation, play or pause controls, and
         * indicators when multiple items are available and the corresponding options are
         * enabled. Clears bound items after rendering when a data binder is used.
         *
         * @return string The rendered carousel HTML.
         * @throws \QCubed\Exception\Caller
         * @throws \QCubed\Exception\DataBind
         */
        public function getControlHtml(): string
        {
            Bootstrap::loadJS($this);
            if ($this->hasDataBinder()) {
                $this->callDataBinder();
            }

            $html = Html::renderTag('div', ['class' => 'carousel-inner rounded-5'], $this->getItemsHtml());
            $multipleItems = $this->getItemCount() > 1;
            if ($multipleItems) {
                $buttons = $this->showArrows
                    ? $this->renderDirection('prev', 'Previous') . $this->renderDirection('next', 'Next')
                    : '';
                if ($this->getHtmlAttribute('data-bs-autoplay') === 'true') {
                    $buttons .= $this->renderPlayPause();
                }

                $controls = $buttons === '' ? '' : '<div class="d-flex gap-2">' . $buttons . '</div>';
                if ($this->showIndicators) {
                    $controls .= '<div class="carousel-indicators ms-auto">' . $this->getIndicatorsHtml() . '</div>';
                }
                if ($controls !== '') {
                    $html .= '<div class="d-flex justify-content-between align-items-center mt-2">' . $controls . '</div>';
                }
            }

            if ($this->hasDataBinder()) {
                $this->removeAllItems();
            }
            return $this->renderTag('div', $multipleItems ? null : ['data-bs-autoplay' => null], null, $html);
        }

        /**
         * Renders the carousel play and pause control button.
         *
         * Creates the button markup with Bootstrap carousel targeting attributes,
         * accessible labels, and icon content for toggling between play and pause states.
         *
         * @return string The rendered play and pause control button markup.
         */
        private function renderPlayPause(): string
        {
            return Html::renderTag('button', [
                'type' => 'button',
                'class' => 'btn-icon btn-sm carousel-control-play-pause',
                'data-bs-target' => '#' . $this->ControlId,
                'data-bs-pause-label' => 'Pause',
                'data-bs-play-label' => 'Play',
                'aria-label' => 'Pause',
            ], '<span class="carousel-icon-pause" aria-hidden="true"></span>'
                . '<span class="carousel-icon-play" aria-hidden="true"></span>');
        }

        /**
         * Renders a carousel direction control button.
         *
         * Builds a Bootstrap-compatible button for moving the carousel in the specified
         * direction, including the target carousel identifier, slide direction, accessible
         * label, and decorative direction icon.
         *
         * @param string $direction The carousel slide direction used for the Bootstrap data attribute and icon class.
         * @param string $label The accessible label applied to the direction control button.
         *
         * @return string The rendered HTML markup for the carousel direction button.
         */
        private function renderDirection(string $direction, string $label): string
        {
            return Html::renderTag('button', [
                'type' => 'button',
                'class' => 'btn-icon btn-sm',
                'data-bs-target' => '#' . $this->ControlId,
                'data-bs-slide' => $direction,
                'aria-label' => $label,
            ], Html::renderTag('span', ['class' => 'carousel-icon-' . $direction, 'aria-hidden' => 'true'], ''));
        }

        /**
         * Initializes the carousel widget and configures its client-side behavior.
         *
         * Enables autoplay when requested by the corresponding Bootstrap data attribute,
         * removes any existing carousel item click handler in the widget namespace, and
         * registers a click handler that triggers the carousel selection event with the
         * clicked item identifier.
         *
         * @return void
         */
        public function makeJqWidget(): void
        {
            parent::makeJqWidget();
            if ($this->getHtmlAttribute('data-bs-autoplay') === 'true') {
                Application::executeControlCommand($this->ControlId, 'qcubedBs6CarouselAutoplay', BOOTSTRAP_6_MODULE_URL);
            }
            Application::executeControlCommand($this->ControlId, 'off', 'click.qcubedBs6Carousel', '.carousel-item',
                Application::PRIORITY_HIGH);
            Application::executeControlCommand($this->ControlId, 'on', 'click.qcubedBs6Carousel', '.carousel-item',
                new Js\Closure("jQuery(this).trigger('bscarousselect', this.id)"), Application::PRIORITY_HIGH);
        }
    }
