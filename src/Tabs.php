<?php
    /**
     *
     * Part of the QCubed-4 PHP framework.
     *
     * @license MIT
     *
     */

    namespace QCubed\Bootstrap6;

    use InvalidArgumentException;
    use QCubed\Control\ControlBase;
    use QCubed\Html;
    use QCubed\Project\Application;
    use QCubed\QString;
    use QCubed\Type;

    /**
     * Renders a Bootstrap 6 tabbed interface whose child controls become individual tab panes.
     *
     * The control manages server-side and posted client-side tab selection, validates selections
     * against visible and enabled child controls, and renders the navigation triggers, tab panes,
     * hidden selection field, and Bootstrap initialization metadata required to keep the selected
     * tab synchronized across requests.
     *
     * Supported presentation modes include standard tabs, buttons, pills, vertical pills, and
     * list-group navigation. The control can optionally use hash-aware tab links and can toggle
     * pane transition behavior.
     *
     * @throws \QCubed\Exception\Caller
     */
    class Tabs extends ControlBase
    {
        protected ?string $strSelectedId = null;
        protected string $variant = 'tabs';
        protected bool $hashLinks = false;
        protected bool $fade = true;

        /**
         * Initializes the control with the specified parent object and optional control ID.
         *
         * @param mixed $objParentObject Parent object for this control.
         * @param string|null $strControlId Optional control identifier.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        public function __construct($objParentObject, ?string $strControlId = null)
        {
            parent::__construct($objParentObject, $strControlId);
            $this->SaveState = true;
            $this->blnUseWrapper = false;
        }

        /**
         * Validates the current object state.
         *
         * @return bool True when validation succeeds.
         */
        public function validate(): bool
        {
            return true;
        }

        /**
         * Parses the posted selection data for this control and applies the client-side selection state.
         *
         * @return void
         */
        public function parsePostData(): void
        {
            $this->acceptClientSelection($_POST[$this->ControlId . '_selected'] ?? null);
        }

        /**
         * Accepts a client-provided selection when it matches a visible and enabled child control.
         *
         * @param mixed $selected Client-provided selected control ID to validate.
         *
         * @return void
         */
        private function acceptClientSelection(mixed $selected): void
        {
            if (!is_string($selected)) {
                return;
            }
            foreach ($this->getChildControls() as $child) {
                if ($child->ControlId === $selected && $child->Visible && $child->Enabled) {
                    $this->strSelectedId = $selected;
                    return;
                }
            }
        }

        /**
         * Sets a configurable property value and marks the control as modified when applicable.
         *
         * @param string $strName Name of the property to set.
         * @param mixed $mixValue Value to assign to the property.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         * @throws \QCubed\Exception\InvalidCast
         */
        public function __set(string $strName, mixed $mixValue): void
        {
            switch ($strName) {
                case '_TabSelection':
                    $this->acceptClientSelection($mixValue);
                    return;
                case 'SelectedId':
                    $this->strSelectedId = $mixValue === null ? null : (string) $mixValue;
                    break;
                case 'Variant':
                    if (!in_array($mixValue, ['tabs', 'buttons', 'pills', 'vertical-pills', 'list-group'], true)) {
                        throw new InvalidArgumentException('Unknown Bootstrap tab variant.');
                    }
                    $this->variant = $mixValue;
                    break;
                case 'HashLinks':
                    $this->hashLinks = Type::cast($mixValue, Type::BOOLEAN);
                    break;
                case 'Fade':
                    $this->fade = Type::cast($mixValue, Type::BOOLEAN);
                    break;
                default:
                    parent::__set($strName, $mixValue);
                    return;
            }
            $this->markAsModified();
        }

        /**
         * Retrieves the value of a dynamic property by name.
         *
         * @param string $strName Name of the property to retrieve.
         *
         * @return mixed Property value associated with the specified name.
         * @throws \QCubed\Exception\Caller
         */
        public function __get(string $strName): mixed
        {
            return match ($strName) {
                'SelectedId' => $this->strSelectedId,
                'Variant' => $this->variant,
                'HashLinks' => $this->hashLinks,
                'Fade' => $this->fade,
                default => parent::__get($strName),
            };
        }

        /**
         * Creates the base jQuery widget and initializes the Bootstrap 6 tabs behavior
         * for this control.
         *
         * @return void
         */
        protected function makeJqWidget(): void
        {
            parent::makeJqWidget();
            Application::executeControlCommand($this->ControlId, 'qcubedBs6Tabs', BOOTSTRAP_6_MODULE_URL);
        }

        /**
         * Builds and returns the rendered markup for the tab control, including tab headers, tab panes,
         * selected-tab state storage, Bootstrap behavior initialization, and accessibility attributes.
         *
         * @return string Rendered control markup.
         * @throws \QCubed\Exception\Caller
         */
        public function getControlHtml(): string
        {
            Bootstrap::loadJS($this);

            $children = array_filter($this->getChildControls(), static fn (ControlBase $child): bool => $child->Visible);
            $available = array_filter($children, static fn (ControlBase $child): bool => $child->Enabled);
            if (!in_array($this->strSelectedId, array_map(static fn (ControlBase $child): string => $child->ControlId, $available), true)) {
                $first = reset($available);
                $this->strSelectedId = $first ? $first->ControlId : null;
            }

            $listGroup = $this->variant === 'list-group';
            $vertical = $this->variant === 'vertical-pills' || $listGroup;
            $useList = !$vertical && $this->variant !== 'buttons';

            $headers = '';
            $panes = '';
            foreach ($children as $child) {
                $id = $child->ControlId;
                $triggerId = $id . '_tab_trigger';
                $paneId = $id . '_tab';
                $active = $id === $this->strSelectedId;

                $buttonClass = $listGroup ? 'list-group-item list-group-item-action' : 'nav-link';
                $trigger = Html::renderTag('button', [
                    'type' => 'button',
                    'class' => $buttonClass . ($active ? ' active' : ''),
                    'id' => $triggerId,
                    'role' => 'tab',
                    'data-bs-toggle' => 'tab',
                    'data-bs-target' => '#' . $paneId,
                    'data-qcubed-tab-value' => $id,
                    'aria-controls' => $paneId,
                    'aria-selected' => $active ? 'true' : 'false',
                    'tabindex' => $active ? '0' : '-1',
                    'disabled' => $child->Enabled ? null : 'disabled',
                ], QString::htmlEntities($child->Name));
                $headers .= $useList ? Html::renderTag('li', ['class' => 'nav-item', 'role' => 'presentation'], $trigger) : $trigger;

                $panes .= Html::renderTag('div', [
                    'class' => 'tab-pane' . ($active ? ' show active' : '') . ($this->fade ? '' : ' tab-pane-instant'),
                    'id' => $paneId,
                    'role' => 'tabpanel',
                    'aria-labelledby' => $triggerId,
                    'tabindex' => '0',
                    'data-bs-hash' => $this->hashLinks && $child->Enabled ? '' : null,
                ], $child->render(false));
            }

            $navClass = match ($this->variant) {
                'pills' => 'nav nav-pills',
                'vertical-pills' => 'nav nav-pills nav-pills-vertical',
                'list-group' => 'list-group',
                default => 'nav nav-tabs',
            };
            $headers = Html::renderTag($useList ? 'ul' : 'div', [
                'class' => $navClass,
                'role' => 'tablist',
                'aria-orientation' => $vertical ? 'vertical' : null,
            ], $headers);
            $content = Html::renderTag('div', ['class' => 'tab-content flex-grow-1'], $panes);
            if ($vertical) {
                $headers = Html::renderTag('div', ['class' => 'd-flex align-items-start gap-3'], $headers . $content);
                $content = '';
            }

            $hidden = Html::renderTag('input', [
                'type' => 'hidden',
                'id' => $this->ControlId . '_selected',
                'name' => $this->ControlId . '_selected',
                'value' => $this->strSelectedId ?? '',
            ], null, true);
            return $this->renderTag('div', ['data-qcubed-bs6-tabs' => ''], null, $hidden . $headers . $content);
        }

        /**
         * Adds a child control and sets it as the selected control if no selection has been assigned.
         *
         * @param ControlBase $objControl Child control to add.
         *
         * @return void
         */
        public function addChildControl(ControlBase $objControl): void
        {
            parent::addChildControl($objControl);
            $this->strSelectedId ??= $objControl->ControlId;
        }
    }
