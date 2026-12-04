<?php

    require_once __DIR__ . '/qcubed.inc.php';

    use QCubed\Bootstrap6\Accordion;
    use QCubed\Project\Control\FormBase;

    /**
     * Demonstrates a form containing Bootstrap-styled accordion controls with
     * different expansion behaviors, including an exclusive accordion and an
     * independently expandable accordion.
     */
    class AccordionExampleForm extends FormBase
    {
        protected Accordion $exclusive;
        protected Accordion $independent;

        /**
         * Creates and configures the form accordions, including their styling,
         * section content, and multiple-section expansion behavior.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        protected function formCreate(): void
        {
            $this->exclusive = new Accordion($this, 'exclusiveAccordion');
            $this->exclusive->addCssClass('theme-primary');
            $this->exclusive->addSection('Project overview', 'See the scope and goals of the project.');
            $this->exclusive->addSection('Team and responsibilities', 'Find the contacts for each workstream.');
            $this->exclusive->addSection('Delivery schedule', 'Review the next milestones.');

            $this->independent = new Accordion($this, 'independentAccordion');
            $this->independent->addCssClass('accordion-sm accordion-gap');
            $this->independent->setAllowMultiple(true);
            $this->independent->setInitiallyOpen(null);
            $this->independent->addSection('Billing notifications', 'Updates about payments and invoices.');
            $this->independent->addSection('Account notifications', 'Updates about changes to your account.');
        }

        /**
         * Returns the stylesheet paths required by the form, including inherited styles and the Bootstrap stylesheet.
         *
         * @return array Stylesheet URLs to be loaded for the form.
         */
        protected function getFormStyles(): array
        {
            return [
                ...parent::getFormStyles(),
                dirname(QCUBED_BASE_URL) . '/qcubed-4/plugin-bootstrap6/assets/bootstrap-6.0.0-alpha.2/dist/css/bootstrap.min.css',
            ];
        }
    }

    AccordionExampleForm::run(AccordionExampleForm::class, 'accordion.tpl.php');
