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
    use QCubed\Js;
    use QCubed\Project\Application;
    use QCubed\Project\Control\ControlBase;
    use QCubed\Project\Control\FormBase;
    use QCubed\Type;

    /**
     * Renders a Bootstrap-based navigation bar control with optional brand text,
     * responsive drawer menu behavior, and support for links and dropdown menus.
     *
     * The control loads the required Bootstrap assets, manages menu item selection,
     * and exposes configurable labels, style classes, container classes, and
     * expansion behavior through dynamic properties.
     *
     * Part of the QCubed-4 PHP framework.
     *
     * @license MIT
     */
    class Navbar extends ControlBase
    {
        protected string $strCssClass = 'navbar';
        protected string $strContainerClass = 'container-fluid';
        protected string $strExpandClass = 'md:navbar-expand';
        protected string $strHeaderText = '';
        protected string $strHeaderAnchor = '#';
        protected string $strMenuLabel = 'Navigation';
        protected string $strCloseLabel = 'Close';
        protected string $strSelectedId = '';
        protected string $strStyleClass = 'bg-1';
        protected ?NavbarList $defaultList = null;

        /**
         * Initializes the control with its parent and optional control ID, then loads the required Bootstrap
         * JavaScript and CSS assets.
         *
         * @param ControlBase|FormBase $objParent The parent control or form.
         * @param string|null $strControlId Optional control identifier.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        public function __construct(ControlBase|FormBase $objParent, ?string $strControlId = null)
        {
            parent::__construct($objParent, $strControlId);
            Bootstrap::loadJS($this);
            $this->addCssFile(BOOTSTRAP_6_CSS);
        }

        /**
         * Adds a link item to the navbar using the provided display text, URL, and optional value.
         *
         * @param string $text The text displayed for the navbar link.
         * @param string $url The URL assigned to the navbar link.
         * @param string|null $value Optional value associated with the navbar item.
         *
         * @return NavbarItem The newly created navbar item.
         * @throws \QCubed\Exception\Caller
         */
        public function addLink(string $text, string $url, ?string $value = null): NavbarItem
        {
            $item = new NavbarItem($text, $value, $url);
            $this->addMenuItem($item);
            return $item;
        }

        /**
         * Creates a dropdown menu with the specified label, adds it to the navbar, and returns the created menu.
         *
         * @param string $label The label displayed for the dropdown menu.
         *
         * @return NavbarDropdown The created dropdown menu instance.
         * @throws \QCubed\Exception\Caller
         */
        public function addMenu(string $label): NavbarDropdown
        {
            $menu = new NavbarDropdown($label);
            $this->addMenuItem($menu);
            return $menu;
        }

        /**
         * Adds a menu item to the default navigation list, creating the list if it has not
         * already been initialized.
         *
         * @param NavbarItem $item The navigation item to add.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        public function addMenuItem(NavbarItem $item): void
        {
            $this->defaultList ??= new NavbarList($this);
            $this->defaultList->addMenuItem($item);
        }

        /**
         * Validates the current instance.
         *
         * @return bool Always returns true.
         */
        public function validate(): bool
        {
            return true;
        }

        /**
         * Parses submitted post data for the control.
         *
         * @return void
         */
        public function parsePostData(): void
        {
        }

        /**
         * Builds and returns the rendered navigation markup with Bootstrap drawer support, including the optional
         * brand link, toggle button, drawer title, close button, rendered child controls, styling classes,
         * theme attributes, and accessibility attributes.
         *
         * @return string The rendered navigation control markup.
         * @throws \QCubed\Exception\Caller
         */
        protected function getControlHtml(): string
        {
            Bootstrap::loadJS($this);
            $drawerId = $this->ControlId . '_drawer';
            $titleId = $drawerId . '_title';
            $brand = $this->strHeaderText === '' ? '' : Html::renderTag('a', [
                'class' => 'navbar-brand',
                'href' => $this->strHeaderAnchor,
            ], $this->strHeaderText);
            $toggle = Html::renderTag('button', [
                'class' => 'btn-icon navbar-toggler',
                'type' => 'button',
                'data-bs-toggle' => 'drawer',
                'data-bs-target' => '#' . $drawerId,
                'aria-controls' => $drawerId,
                'aria-label' => $this->strMenuLabel,
            ], '<span class="navbar-toggler-icon" aria-hidden="true"></span>');
            $title = Html::renderTag('h2', ['class' => 'drawer-title', 'id' => $titleId],
                htmlspecialchars($this->strMenuLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
            $close = Html::renderTag('button', [
                'class' => 'btn-close',
                'type' => 'button',
                'data-bs-dismiss' => 'drawer',
                'aria-label' => $this->strCloseLabel,
            ], '');
            $drawer = Html::renderTag('dialog', [
                'class' => 'drawer drawer-end',
                'id' => $drawerId,
                'aria-labelledby' => $titleId,
            ], '<div class="drawer-header">' . $title . $close . '</div>'
                . '<div class="drawer-body">' . $this->renderChildren(false) . '</div>');
            $container = Html::renderTag('div', ['class' => $this->strContainerClass], $brand . $toggle . $drawer);

            $class = $this->CssClass;
            Html::addClass($class, 'navbar');
            Html::addClass($class, $this->strExpandClass);
            $attributes = [];
            if ($this->strStyleClass === Bootstrap::NAVBAR_INVERSE) {
                Html::addClass($class, 'bg-1');
                $attributes['data-bs-theme'] = $this->getHtmlAttribute('data-bs-theme') ?? 'dark';
            } else {
                Html::addClass($class, $this->strStyleClass);
            }
            $attributes['class'] = $class;
            return $this->renderTag('nav', $attributes, null, $container);
        }

        /**
         * Initializes the jQuery widget behavior for the navbar and binds the delegated click handler
         * used to record the selected menu item and trigger the menu selection event.
         *
         * @return void
         */
        protected function makeJqWidget(): void
        {
            parent::makeJqWidget();
            Application::executeControlCommand(
                $this->ControlId, 'off', 'click.qcubedBs6Navbar', 'li'
            );
            Application::executeControlCommand(
                $this->ControlId, 'on', 'click.qcubedBs6Navbar', 'li',
                new Js\Closure("
                if (!this.id || jQuery(event.target).closest('li')[0] !== this ||
                    !jQuery(event.target).closest('a').length) {
                    return;
                }
                qc.recordControlModification(event.delegateTarget.id, 'SelectedId', this.id);
                jQuery(this).trigger('bsmenubarselect', {id: this.id, value: jQuery(this).data('value')});
            ", ['event'])
            );
        }

        /**
         * Retrieves the value of a supported dynamic property by name, or delegates lookup to the parent
         * implementation when the property is not handled by this class.
         *
         * @param string $strName The name of the property to retrieve.
         *
         * @return mixed The value of the requested property.
         * @throws \QCubed\Exception\Caller
         */
        public function __get(string $strName): mixed
        {
            return match ($strName) {
                'ContainerClass' => $this->strContainerClass,
                'ExpandClass' => $this->strExpandClass,
                'HeaderText' => $this->strHeaderText,
                'HeaderAnchor' => $this->strHeaderAnchor,
                'MenuLabel' => $this->strMenuLabel,
                'CloseLabel' => $this->strCloseLabel,
                'Value', 'SelectedId' => $this->strSelectedId,
                'StyleClass' => $this->strStyleClass,
                default => parent::__get($strName),
            };
        }

        /**
         * Sets a supported dynamic property value, casting it to a string and marking the control as modified
         * when applicable. Unsupported property names are delegated to the parent implementation.
         *
         * @param string $strName The name of the dynamic property to set.
         * @param mixed $mixValue The value to assign to the property.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        public function __set(string $strName, mixed $mixValue): void
        {
            $property = match ($strName) {
                'ContainerClass', 'ExpandClass', 'HeaderText', 'HeaderAnchor',
                'MenuLabel', 'CloseLabel', 'SelectedId', 'StyleClass' => 'str' . $strName,
                'Value' => 'strSelectedId',
                default => null,
            };
            if ($property === null) {
                parent::__set($strName, $mixValue);
                return;
            }

            $value = Type::cast($mixValue, Type::STRING);
            if ($this->$property !== $value) {
                $this->$property = $value;
                if ($property !== 'strSelectedId') {
                    $this->markAsModified();
                }
            }
        }
    }
