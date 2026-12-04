<?php

    require_once __DIR__ . '/qcubed.inc.php';

    use QCubed\Bootstrap6\Breadcrumbs;
    use QCubed\Project\Control\FormBase;

    /**
     * Demonstrates a form that renders Bootstrap breadcrumb navigation with multiple
     * divider styles and accessibility labels.
     */
    class BreadcrumbExampleForm extends FormBase
    {
        protected Breadcrumbs $defaultTrail;
        protected Breadcrumbs $slashTrail;

        /**
         * Initializes the breadcrumb trails used by the form and configures their
         * links, current page labels, dividers, and accessibility attributes.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        protected function formCreate(): void
        {
            $this->defaultTrail = new Breadcrumbs($this);
            $this->slashTrail = new Breadcrumbs($this);
            $this->slashTrail->setDivider('/');

            foreach ([$this->defaultTrail, $this->slashTrail] as $trail) {
                $trail->addLink('Forms', 'forms.php');
                $trail->addLink('Navigation', 'navbar.php');
                $trail->setCurrentPage('Breadcrumb');
            }
            $this->defaultTrail->setHtmlAttribute('aria-label', 'Chevron breadcrumb');
            $this->slashTrail->setHtmlAttribute('aria-label', 'Slash breadcrumb');
        }

        /**
         * Returns the stylesheet URLs required by the form, including inherited form
         * styles and the Bootstrap 6 CSS asset provided by the plugin.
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

    BreadcrumbExampleForm::run(BreadcrumbExampleForm::class, 'breadcrumb.tpl.php');
