<?php

    require_once __DIR__ . '/qcubed.inc.php';

    use QCubed\Bootstrap6\Button;
    use QCubed\Bootstrap6\Label;
    use QCubed\Control\ControlBase;
    use QCubed\Project\Control\FormBase;

    /**
     * Demonstrates label and button controls styled as badges within a QCubed form.
     *
     * The form creates an email label, a heading badge, badge-enhanced buttons for
     * notification-style indicators, and a collection of badge variants using
     * Bootstrap-compatible CSS classes.
     *
     * Badge creation is centralized through helper methods that configure label
     * controls as inline badge elements and create accessible buttons suitable for
     * displaying badge content.
     */
    class LabelsForm extends FormBase
    {
        protected Label $email;
        protected Label $headingBadge;
        protected Button $notifications;
        protected Button $inbox;
        protected Button $profile;
        /** @var list<Label> */
        protected array $variants = [];

        /**
         * Creates the form controls and badge elements displayed by the form.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        protected function formCreate(): void
        {
            $this->email = new Label($this);
            $this->email->Text = 'ada@example.com';

            $this->headingBadge = $this->createBadge($this, 'New', 'badge theme-primary');

            $this->notifications = $this->createBadgeButton('Notifications', 'Notifications: 4 unread');
            $this->createBadge($this->notifications, '4', 'badge theme-danger ms-2');

            $position = 'position-absolute top-0 start-100 translate-middle';
            $this->inbox = $this->createBadgeButton('Inbox', 'Inbox: 99 or more unread messages');
            $this->createBadge($this->inbox, '99+', $position . ' badge rounded-pill border border-bg theme-danger');

            $this->profile = $this->createBadgeButton('Profile', 'Profile: new alerts');
            $this->createBadge($this->profile, '', $position . ' p-2 bg-danger border border-bg rounded-circle');

            foreach ([
                         ['Active', 'badge theme-success'],
                         ['Pending', 'badge badge-subtle theme-warning'],
                         ['Archived', 'badge badge-outline theme-secondary'],
                     ] as [$text, $classes]) {
                $this->variants[] = $this->createBadge($this, $text, $classes);
            }
        }

        /**
         * Creates a label-based badge control with the specified text and CSS classes.
         *
         * @param ControlBase|FormBase $parent The parent control or form that will contain the badge.
         * @param string $text The text displayed inside the badge.
         * @param string $classes The CSS classes applied to the badge.
         *
         * @return Label The configured badge label control.
         * @throws \QCubed\Exception\Caller
         */
        private function createBadge(ControlBase|FormBase $parent, string $text, string $classes): Label
        {
            $badge = new Label($parent);
            $badge->TagName = 'span';
            $badge->UseWrapper = false;
            $badge->CssClass = $classes;
            $badge->Text = $text;
            return $badge;
        }

        /**
         * Creates a styled badge button with visible text and an accessible label.
         *
         * @param string $text The text displayed on the button.
         * @param string $accessibleName The accessible name assigned to the button aria-label attribute.
         *
         * @return Button The configured badge button control.
         * @throws \QCubed\Exception\Caller
         */
        private function createBadgeButton(string $text, string $accessibleName): Button
        {
            $button = new Button($this);
            $button->Text = $text;
            $button->CssClass = 'btn-solid theme-primary position-relative';
            $button->AutoRenderChildren = true;
            $button->setHtmlAttribute('aria-label', $accessibleName);
            return $button;
        }

        /**
         * Returns the stylesheet URLs required by the form, including the parent form styles and Bootstrap CSS.
         *
         * @return array The list of stylesheet URLs used by the form.
         */
        protected function getFormStyles(): array
        {
            return [
                ...parent::getFormStyles(),
                dirname(QCUBED_BASE_URL) . '/qcubed-4/plugin-bootstrap6/assets/bootstrap-6.0.0-alpha.2/dist/css/bootstrap.min.css',
            ];
        }
    }

    LabelsForm::run(LabelsForm::class, 'labels.tpl.php');
