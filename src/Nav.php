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
    use QCubed\Control\HList;
    use QCubed\Control\HListItem;
    use QCubed\Control\ListItemStyle;
    use QCubed\Cryptography;
    use QCubed\Exception\Caller;
    use QCubed\Exception\DataBind;
    use QCubed\Html;
    use QCubed\Action\ActionParams;
    use QCubed\Project\Application;
    use QCubed\QString;
    use QCubed\Type;

    /**
     * Class Nav
     *
     * This Bootstrap Nav has many modes of operation, and can implement a Nav panel as described in the Bootstrap
     * Components documentation, or a Tabs panel as described in the Bootstrap Javascript documentation.
     *
     * The simplest way to use it is to simply add Panels to the control as child controls. Give each panel a Name, and
     * that will create a Tab panel.
     *
     * If you are just creating a Nav, or want more control of what is displayed, use the \QCubed\Control\HList functionality to
     * add items. The items will be drawn as Navs.
     *
     * @property string $ButtonStyle Either Bootstrap::NavPills or Bootstrap::NavTabs
     * @property bool $Justified True to justify the items.
     *
     * @package QCubed\Bootstrap
     */
    class Nav extends HList
    {
        /** @var  null|string */
        protected ?string $strActiveItemId = null;
        /** @var  string */
        protected string $strButtonStyle = 'nav-tabs';
        /** @var  bool */
        protected bool $blnJustified = false;

        /**
         * Nav constructor.
         *
         * @param ControlBase|FormBase $objParent
         * @param null|string $strControlId
         *
         * @throws Caller
         */
        public function __construct(ControlBase|FormBase $objParent, ?string $strControlId = null)
        {
            parent::__construct($objParent, $strControlId);

            $this->addCssClass('nav nav-tabs');    // default to tabs
            $this->setHtmlAttribute('role', 'tablist');

            $this->objItemStyle = new ListItemStyle();
            $this->objItemStyle->setHtmlAttribute('role', 'presentation');

            $this->blnUseWrapper = true;    // since it's a compound control, a wrapper is required if redraw is forced.
            $this->blnIsBlockElement = true;
        }

        /**
         * Retrieves a styled list item based on the provided item and applies specific styles
         * if the item is the active one.
         *
         * @param mixed $objItem The item to be styled. Typically, an object with identifiable properties.
         *
         * @return ListItemStyle|null The styled item or null if no styling is applied.
         * @throws Caller
         * @throws Cryptography
         * @throws \Exception
         */
        protected function getItemStyler(mixed $objItem): ?ListItemStyle
        {
            $styler = parent::getItemStyler($objItem);
            $styler?->addCssClass('nav-item');
            return $styler;
        }

        /**
         * @param HListItem $objItem
         * @return string
         */
        protected function getItemText(mixed $objItem): string
        {
            $id = $objItem->Id;
            $target = $objItem->Anchor;
            $label = QString::htmlEntities($objItem->Text);
            if (!$target) {
                return Html::renderTag('span', ['class' => 'nav-link'], $label);
            }

            $this->strActiveItemId ??= $id;
            return $this->renderTabTrigger($id, ltrim($target, '#'), $label);
        }

        /**
         * A tab was clicked. Records the value of the clicked tab.
         *
         * @param ActionParams $params
         */
        protected function tab_Click(ActionParams $params): void
        {
            $this->strActiveItemId = $params->Param;
        }

        /**
         * Returns the HTML for the control and all subitems. If no items or panels are added, nothing will be drawn.
         *
         * @return string
         * @throws Caller
         * @throws DataBind
         */
        public function getControlHtml(): string
        {
            Bootstrap::loadJS($this);
            if ($this->hasDataBinder()) {
                $this->callDataBinder();
            }
            $strHtml = $this->renderNav();
            $strHtml .= $this->renderPanels();

            if ($this->hasDataBinder()) {
                $this->removeAllItems();
            }

            return $strHtml;
        }

        /**
         * Renders the nav tag.
         *
         * @return string
         * @throws Caller
         * @throws Cryptography
         */
        protected function renderNav(): string
        {
            $strHtml = '';

            // If items are present, use them
            if ($this->getItemCount()) {
                foreach ($this->getAllItems() as $objItem) {
                    $strHtml .= $this->getItemHtml($objItem);
                }
            } else {
                $panels = array_filter($this->getChildControls(), static fn (ControlBase $panel): bool => $panel->Visible);
                $enabled = array_filter($panels, static fn (ControlBase $panel): bool => $panel->Enabled);
                $ids = array_map(static fn (ControlBase $panel): string => $panel->ControlId, $enabled);
                if (!in_array($this->strActiveItemId, $ids, true)) {
                    $this->strActiveItemId = reset($ids) ?: null;
                }
                foreach ($panels as $panel) {
                    $strHtml .= $this->renderChildPanelName($panel);
                }
            }
            if ($strHtml) {
                $strHtml = $this->renderTag($this->strTag, ['data-qcubed-bs6-tabs' => ''], null, $strHtml);
            }
            return $strHtml;
        }

        /**
         * Renders the child panels as follows on panes.
         *
         * @param ControlBase $objControl
         * @return string
         */
        protected function renderChildPanelName(ControlBase $objControl): string
        {
            $id = $objControl->ControlId;
            $trigger = $this->renderTabTrigger($id, $id . '_tab', QString::htmlEntities($objControl->Name), !$objControl->Enabled);
            return Html::renderTag('li', ['class' => 'nav-item', 'role' => 'presentation'], $trigger);
        }

        /**
         * Renders the button element used as a tab trigger.
         *
         * @param string $id The tab item identifier used to determine active state and store the tab value.
         * @param string $target The ID of the tab content panel targeted by the trigger.
         * @param string $label The text or markup displayed inside the tab trigger.
         * @param bool $disabled Whether the tab trigger should be rendered as disabled.
         *
         * @return string The rendered tab trigger markup.
         */
        private function renderTabTrigger(string $id, string $target, string $label, bool $disabled = false): string
        {
            $active = !$disabled && $id === $this->strActiveItemId;
            return Html::renderTag('button', [
                'type' => 'button',
                'class' => 'nav-link' . ($active ? ' active' : ''),
                'id' => $this->ControlId . '_' . $id . '_trigger',
                'data-bs-toggle' => 'tab',
                'data-bs-target' => '#' . $target,
                'data-qcubed-tab-value' => $id,
                'role' => 'tab',
                'aria-controls' => $target,
                'aria-selected' => $active ? 'true' : 'false',
                'tabindex' => $active ? '0' : '-1',
                'disabled' => $disabled ? 'disabled' : null,
            ], $label);
        }

        /**
         * Initializes the Bootstrap 6 tabs jQuery widget for this control.
         *
         * @return void
         */
        protected function makeJqWidget(): void
        {
            parent::makeJqWidget();
            Application::executeControlCommand($this->ControlId, 'qcubedBs6Tabs', BOOTSTRAP_6_MODULE_URL);
        }

        /**
         * Renders the tab content container and its visible child control panels.
         *
         * Each visible child control is wrapped in a tab panel with the appropriate
         * accessibility attributes and active state classes based on the current active item.
         *
         * @return string The rendered tab content markup.
         * @throws \QCubed\Exception\Caller
         */
        protected function renderPanels(): string
        {
            $strHtml = '';
            $itemIds = [];
            foreach ($this->getAllItems() as $item) {
                if ($item->Anchor) {
                    $itemIds[ltrim($item->Anchor, '#')] = (string) $item->Id;
                }
            }

            foreach ($this->getChildControls() as $objControl) {
                if (!$objControl->Visible) {
                    continue;
                }
                // Render each child control inside a tab pane, so that child control can have a wrapper if desired.
                $paneId = $objControl->ControlId . '_tab';
                $itemId = $itemIds[$paneId] ?? $objControl->ControlId;
                $attr['role'] = 'tabpanel';
                $attr['class'] = 'tab-pane';
                if ($objControl->Enabled && $itemId === $this->strActiveItemId) {
                    $attr['class'] .= ' show active';
                }
                $attr['id'] = $paneId;
                $attr['aria-labelledby'] = $this->ControlId . '_' . $itemId . '_trigger';
                $attr['tabindex'] = '0';
                $strHtml .= Html::renderTag('div', $attr, $objControl->render(false));
            }

            $attributes['class'] = 'tab-content';
            if (!empty($strHtml)) {
                $strHtml = Html::renderTag('div', $attributes, $strHtml);
            }
            return $strHtml;
        }

        /**
         * Retrieves the value of a tab control property by name.
         *
         * @param string $strName The name of the property to retrieve.
         *
         * @return mixed The value of the requested property.
         * @throws \QCubed\Exception\Caller
         */
        public function __get(string $strName): mixed
        {
            switch ($strName) {
                case 'ButtonStyle': return $this->strButtonStyle;
                case 'Justified': return $this->blnJustified;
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
         * Sets configurable properties for the tab control, including active tab selection,
         * button style, and justified navigation state.
         *
         * @param string $strName The name of the property being set.
         * @param mixed $mixValue The value to assign to the specified property.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         * @throws \QCubed\Exception\InvalidCast
         */
        public function __set(string $strName, mixed $mixValue): void
        {
            switch ($strName) {
                case '_TabSelection':
                    if (is_string($mixValue)) {
                        $this->strActiveItemId = $mixValue;
                    }
                    break;

                case 'ButtonStyle':
                    try {
                        $buttonStyle = Type::cast($mixValue, Type::STRING);
                        $this->removeCssClass(Bootstrap::NAV_PILLS);
                        $this->removeCssClass(Bootstrap::NAV_TABS);
                        $this->addCssClass($buttonStyle);
                        $this->strButtonStyle = $buttonStyle;
                    } catch (Caller $objExc) {
                        $objExc->incrementOffset();
                        throw $objExc;
                    }
                    break;

                case 'Justified':
                    try {
                        $blnJustified = Type::cast($mixValue, Type::BOOLEAN);
                        $this->blnJustified = $blnJustified;
                        if ($blnJustified) {
                            $this->addCssClass(Bootstrap::NAV_JUSTIFIED);
                        } else {
                            $this->removeCssClass(Bootstrap::NAV_JUSTIFIED);
                        }
                    } catch (Caller $objExc) {
                        $objExc->incrementOffset();
                        throw $objExc;
                    }
                    break;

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
