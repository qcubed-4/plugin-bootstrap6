<?php

    require_once __DIR__ . '/qcubed.inc.php';

    use QCubed\Action\ActionParams;
    use QCubed\Action\Ajax;
    use QCubed\Bootstrap6 as Bs;
    use QCubed\Control\ControlBase;
    use QCubed\Control\Label;
    use QCubed\Control\Panel;
    use QCubed\Project\Control\FormBase;

    /**
     * Demonstrates Bootstrap-based navigation controls within a QCubed form.
     *
     * The form builds several navigation and tab configurations, including standard navigation,
     * button tabs, pills, vertical pills, list-group tabs, hash-linked tabs, and instant tabs.
     * It also provides an AJAX refresh action that redraws the button tabs while preserving
     * and reporting the current selection state.
     *
     * Navigation panels are created consistently across each control, with selectable overview
     * and details panels and a disabled unavailable panel.
     */
    class NavigationForm extends FormBase
    {
        protected Bs\Nav $nav;
        protected Bs\Tabs $buttonTabs;
        protected Bs\Tabs $pills;
        protected Bs\Tabs $verticalPills;
        protected Bs\Tabs $listTabs;
        protected Bs\Tabs $hashTabs;
        protected Bs\Tabs $instantTabs;
        protected Bs\Button $refreshTabs;
        protected Label $selection;

        /**
         * Creates and configures the form controls, including navigation panels, tab variants,
         * hash-link and instant tab behavior, an AJAX refresh button, and a status label.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        protected function formCreate(): void
        {
            $this->nav = new Bs\Nav($this, 'exampleNav');
            $this->addPanels($this->nav);

            $this->buttonTabs = $this->createTabs('buttonTabs', 'buttons');
            $this->pills = $this->createTabs('pills', 'pills');
            $this->verticalPills = $this->createTabs('verticalPills', 'vertical-pills');
            $this->listTabs = $this->createTabs('listTabs', 'list-group');

            $this->hashTabs = $this->createTabs('hashTabs', 'tabs');
            $this->hashTabs->HashLinks = true;

            $this->instantTabs = $this->createTabs('instantTabs', 'tabs');
            $this->instantTabs->Fade = false;

            $this->refreshTabs = new Bs\Button($this);
            $this->refreshTabs->Text = 'Redraw the button tabs via AJAX';
            $this->refreshTabs->CssClass = 'btn-outline theme-secondary';
            $this->refreshTabs->onClick(new Ajax('refreshTabs_Click'));

            $this->selection = new Label($this);
            $this->selection->setHtmlAttribute('role', 'status');
        }

        /**
         * Creates a tabs control with the specified identifier and visual variant, adds its panels,
         * and returns the configured tabs instance.
         *
         * @param string $id Control identifier used when creating the tabs control.
         * @param string $variant Tabs display variant to assign to the control.
         *
         * @return Bs\Tabs Configured tabs control instance.
         * @throws \QCubed\Exception\Caller
         */
        private function createTabs(string $id, string $variant): Bs\Tabs
        {
            $tabs = new Bs\Tabs($this, $id);
            $tabs->Variant = $variant;
            $this->addPanels($tabs);
            return $tabs;
        }

        /**
         * Adds the overview, details, and unavailable panels to the specified tab control.
         *
         * @param ControlBase $tabs The tab control that will contain the panels.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        private function addPanels(ControlBase $tabs): void
        {
            $overview = new Panel($tabs, $tabs->ControlId . 'Overview');
            $overview->Name = 'Overview';
            $overview->Text = 'This is the overview panel.';

            $details = new Panel($tabs, $tabs->ControlId . 'Details');
            $details->Name = 'Details';
            $details->Text = 'This is the details panel.';

            $unavailable = new Panel($tabs, $tabs->ControlId . 'Unavailable');
            $unavailable->Name = 'Unavailable';
            $unavailable->Text = 'This panel cannot be selected.';
            $unavailable->Enabled = false;
        }

        /**
         * Refreshes the tab selection display and marks the button tabs control as modified.
         *
         * @param ActionParams $params The action parameters provided by the click event.
         *
         * @return void
         */
        protected function refreshTabs_Click(ActionParams $params): void
        {
            $selected = $this->buttonTabs->SelectedId;
            $this->selection->Text = $selected === 'buttonTabsDetails' ? 'Details is still selected.' : 'Overview is still selected.';
            $this->buttonTabs->markAsModified();
        }

        /**
         * Returns the form stylesheet URLs, including inherited styles and the Bootstrap stylesheet.
         *
         * @return array The list of stylesheet URLs to include for the form.
         */
        protected function getFormStyles(): array
        {
            return [
                ...parent::getFormStyles(),
                dirname(QCUBED_BASE_URL) . '/qcubed-4/plugin-bootstrap6/assets/bootstrap-6.0.0-alpha.2/dist/css/bootstrap.min.css',
            ];
        }
    }

    NavigationForm::run(NavigationForm::class, 'nav.tpl.php');
