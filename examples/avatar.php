<?php

    require_once __DIR__ . '/qcubed.inc.php';

    use QCubed\Bootstrap6\Avatar;
    use QCubed\Project\Control\FormBase;

    /**
     * Form that builds and displays avatars for initials, photos and team member groupings.
     *
     * The form initializes predefined avatar collections and includes the required Bootstrap stylesheet assets
     * in addition to the styles inherited from the base form.
     */
    class AvatarForm extends FormBase
    {
        /** @var list<Avatar> */
        protected array $initials = [];
        /** @var list<Avatar> */
        protected array $team = [];
        /** @var list<Avatar> */
        protected array $photoSizes = [];
        protected Avatar $photoWithStatus;

        /**
         * Creates the default avatar collections for initials and team displays.
         *
         * @return void
         * @throws \QCubed\Exception\Caller
         */
        protected function formCreate(): void
        {
            $this->initials[] = $this->createAvatar('Ada Lovelace', 'AL', 'theme-primary avatar-sm');
            $this->initials[] = $this->createAvatar('Grace Hopper', 'GH', 'theme-success avatar-subtle');
            $this->initials[] = $this->createAvatar('Katherine Johnson', 'KJ', 'theme-accent avatar-lg');

            $photoUrl = 'https://github.com/mdo.png';
            foreach (['avatar-xs', 'avatar-sm', '', 'avatar-lg', 'avatar-xl'] as $size) {
                $photo = new Avatar($this);
                $photo->Text = 'MO';
                $photo->setImage($photoUrl, 'mdo');
                if ($size !== '') {
                    $photo->addCssClass($size);
                }
                $this->photoSizes[] = $photo;
            }

            $this->photoWithStatus = new Avatar($this);
            $this->photoWithStatus->addCssClass('avatar-lg');
            $this->photoWithStatus->setImage($photoUrl, 'mdo');
            $this->photoWithStatus->setStatus('online');

            $this->team[] = $this->createAvatar('Ada Lovelace', 'AL', 'theme-primary');
            $this->team[] = $this->createAvatar('Grace Hopper', 'GH', 'theme-success');
            $this->team[] = $this->createAvatar('Katherine Johnson', 'KJ', 'theme-accent');
            $this->team[] = $this->createAvatar('Two more team members', '+2', 'theme-secondary');
        }

        /**
         * Creates an avatar label with display text, styling classes, and an accessible name.
         *
         * @param string $name Accessible name used for the avatar label.
         * @param string $text Text displayed inside the avatar.
         * @param string $classes Additional CSS classes applied to the avatar.
         *
         * @return Avatar Configured avatar instance.
         * @throws \QCubed\Exception\Caller
         */
        private function createAvatar(string $name, string $text, string $classes): Avatar
        {
            $avatar = new Avatar($this);
            $avatar->addCssClass($classes);
            $avatar->Text = $text;
            $avatar->setHtmlAttribute('role', 'img');
            $avatar->setHtmlAttribute('aria-label', $name);
            return $avatar;
        }

        /**
         * Returns the form stylesheet URLs, including inherited styles and Bootstrap 6 assets.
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

    AvatarForm::run(AvatarForm::class, 'avatar.tpl.php');
