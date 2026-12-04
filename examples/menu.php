<?php

    require_once __DIR__ . '/qcubed.inc.php';

    use QCubed\Action\ActionParams;
    use QCubed\Action\Ajax;
    use QCubed\Bootstrap6\MenuToggle;
    use QCubed\Control\Label;
    use QCubed\Project\Control\FormBase;

    /**
     * Demonstrates a form that builds Bootstrap-backed menu toggle controls with
     * direct links, nested navigation items, an AJAX-triggered action, and a status
     * label used to display server-side action feedback.
     */
    class MenuExampleForm extends FormBase
    {
        protected MenuToggle $quickLinks;
        protected MenuToggle $components;
        protected Label $status;

        /**
         * Creates the form controls, including quick link and component menus,
         * nested navigation links, an AJAX-enabled preview action, and a status label.
         *
         * @return void
         */
        protected function formCreate(): void
        {
            $this->quickLinks = new MenuToggle($this, 'quickLinks');
            $this->quickLinks->getTrigger()->Text = 'Quick links';
            $this->quickLinks->addLink('Form layouts', 'forms.php');
            $this->quickLinks->addLink('Choice controls', 'choices.php');
            $this->quickLinks->addDivider();
            $this->quickLinks->addActionItem('Run preview action', 'previewAction')
                ->onClick(new Ajax('showPreviewStatus'));

            $this->components = new MenuToggle($this, 'components');
            $this->components->getTrigger()->Text = 'Components';
            $this->components->addLink('Avatars', 'avatar.php');
            $navigation = $this->components->addMenu('Navigation');
            $navigation->addLink('Navbars', 'navbar.php');
            $navigation->addLink('Breadcrumbs', 'breadcrumb.php');
            $navigation->addLink('Steppers', 'stepper.php');

            $this->status = new Label($this);
            $this->status->setHtmlAttribute('role', 'status');
            $this->status->Text = 'Ready';
        }

        /**
         * Updates the status label to indicate that the menu action was received by the server.
         *
         * @param ActionParams $params Parameters supplied by the triggered action.
         *
         * @return void
         */
        protected function showPreviewStatus(ActionParams $params): void
        {
            $this->status->Text = 'The menu action reached the server.';
        }

        /**
         * Returns the form stylesheet URLs, including inherited styles and the Bootstrap 6 CSS asset.
         *
         * @return array
         */
        protected function getFormStyles(): array
        {
            return [
                ...parent::getFormStyles(),
                dirname(QCUBED_BASE_URL) . '/qcubed-4/plugin-bootstrap6/assets/bootstrap-6.0.0-alpha.2/dist/css/bootstrap.min.css',
            ];
        }
    }

    MenuExampleForm::run(MenuExampleForm::class, 'menu.tpl.php');
