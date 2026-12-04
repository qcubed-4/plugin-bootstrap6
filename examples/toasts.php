<?php

    require_once __DIR__ . '/qcubed.inc.php';

    use QCubed\Action\ActionParams;
    use QCubed\Action\Ajax;
    use QCubed\Bootstrap6\Button;
    use QCubed\Bootstrap6\Toast;
    use QCubed\Bootstrap6\ToastContainer;
    use QCubed\Project\Control\FormBase;

    /**
     * Form that configures a toast container, two toast notifications, and buttons
     * that display either an auto-hiding notification or a persistent notification.
     *
     * The form also adds the Bootstrap stylesheet required for the toast controls.
     */
    class ToastExampleForm extends FormBase
    {
        protected ToastContainer $stack;
        protected Toast $saved;
        protected Toast $review;
        protected Button $showSaved;
        protected Button $showReview;

        /**
         * Creates the notifications and the buttons that open them.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        protected function formCreate(): void
        {
            $this->stack = new ToastContainer($this, 'toastPreviewStack');
            $this->stack->setPlacement('bottom-end');

            $this->saved = new Toast($this->stack, 'savedToast');
            $this->saved->setTitle('Saved');
            $this->saved->setTheme('primary');
            $this->saved->Text = 'Your preferences were saved.';
            $this->saved->setAutoHideDelay(5000);

            $this->review = new Toast($this->stack, 'reviewToast');
            $this->review->setTitle('Review needed');
            $this->review->setTheme('accent');
            $this->review->Text = 'Check the report before sharing it.';
            $this->review->setAutoHideDelay(null);
            $this->review->addCssClass('toast-translucent');

            $this->showSaved = new Button($this, 'showSavedToast');
            $this->showSaved->Text = 'Show primary toast';
            $this->showSaved->CssClass = 'btn-solid theme-primary';
            $this->showSaved->onClick(new Ajax('showSaved'));

            $this->showReview = new Button($this, 'showReviewToast');
            $this->showReview->Text = 'Show accent toast';
            $this->showReview->CssClass = 'btn-outline theme-secondary';
            $this->showReview->onClick(new Ajax('showReview'));
        }

        /**
         * Shows the notification that closes on a timer.
         *
         * @param ActionParams $params QCubed click action parameters.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        protected function showSaved(ActionParams $params): void
        {
            $this->saved->show();
        }

        /**
         * Shows the notification that stays open until dismissed.
         *
         * @param ActionParams $params QCubed click action parameters.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        protected function showReview(ActionParams $params): void
        {
            $this->review->show();
        }

        /**
         * Adds the Bootstrap stylesheet to the inherited form styles.
         *
         * @return array The stylesheet URLs used by the example.
         */
        protected function getFormStyles(): array
        {
            return [
                ...parent::getFormStyles(),
                dirname(QCUBED_BASE_URL) . '/qcubed-4/plugin-bootstrap6/assets/bootstrap-6.0.0-alpha.2/dist/css/bootstrap.min.css',
            ];
        }
    }

    ToastExampleForm::run(ToastExampleForm::class, 'toasts.tpl.php');
