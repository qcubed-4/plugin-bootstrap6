<?php

    require_once __DIR__ . '/qcubed.inc.php';

    use QCubed\Bootstrap6\Navbar;
    use QCubed\Bootstrap6\NavbarDivider;
    use QCubed\Project\Control\FormBase;

    /**
     * Form used to demonstrate QCubed navbar configuration.
     *
     * Creates responsive and drawer-style navigation controls with headers, menu labels,
     * nested menu groups, links, divider items, expansion settings, and theme attributes.
     */
    class NavbarExampleForm extends FormBase
    {
        protected Navbar $responsiveNavbar;
        protected Navbar $drawerNavbar;

        /**
         * Initializes the form navigation controls, including responsive and drawer-style navbars
         * with their menu hierarchy, links, divider, labels, anchors, and theme attributes.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         * @throws \QCubed\Exception\InvalidCast
         */
        protected function formCreate(): void
        {
            $this->responsiveNavbar = new Navbar($this, 'responsiveNavbar');
            $this->responsiveNavbar->HeaderText = 'QCubed examples';
            $this->responsiveNavbar->HeaderAnchor = 'navbar.php';
            $this->responsiveNavbar->MenuLabel = 'Example navigation';
            $this->responsiveNavbar->addLink('Forms', 'forms.php');
            $this->responsiveNavbar->addLink('Buttons', 'buttons.php');

            $components = $this->responsiveNavbar->addMenu('Components');
            $display = $components->addMenu('Display');
            $display->addLink('Avatars', 'avatar.php');
            $display->addLink('Labels and badges', 'labels.php');

            $navigation = $components->addMenu('Navigation');
            $navigation->addLink('Tabs and navs', 'nav.php');
            $navigation->addLink('Breadcrumbs', 'breadcrumb.php');
            $navigation->addLink('Menus', 'menu.php');
            $navigation->addLink('Steppers', 'stepper.php');
            $lists = $navigation->addMenu('Lists');
            $lists->addLink('List group', 'list_group.php');
            $components->addItem(new NavbarDivider());
            $components->addLink('Choice controls', 'choices.php');

            $this->drawerNavbar = new Navbar($this, 'drawerNavbar');
            $this->drawerNavbar->HeaderText = 'QCubed navigation';
            $this->drawerNavbar->HeaderAnchor = 'nav.php';
            $this->drawerNavbar->MenuLabel = 'Navigation examples';
            $this->drawerNavbar->ExpandClass = '';
            $this->drawerNavbar->setHtmlAttribute('data-bs-theme', 'dark');
            $this->drawerNavbar->addLink('Tabs and navs', 'nav.php');
            $this->drawerNavbar->addLink('Choice controls', 'choices.php');
        }
    }

    NavbarExampleForm::run(NavbarExampleForm::class, 'navbar.tpl.php');
