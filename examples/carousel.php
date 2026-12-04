<?php

require_once __DIR__ . '/qcubed.inc.php';

use QCubed\Bootstrap6\Carousel;
use QCubed\Bootstrap6\CarouselItem;
use QCubed\Project\Control\FormBase;

class CarouselExampleForm extends FormBase
{
    protected Carousel $gallery;
    protected Carousel $autoplayGallery;

    protected function formCreate(): void
    {
        $this->gallery = $this->createGallery('animalGallery', 'Manual animal photo gallery');

        $this->autoplayGallery = $this->createGallery('autoplayGallery', 'Automatic animal photo gallery');
        $this->autoplayGallery->setAutoplay(true);
        $this->autoplayGallery->setInterval(4000);
        $this->autoplayGallery->setEnds('wrap');

        $firstSlide = $this->autoplayGallery->getAllItems()[0];
        $firstSlide->setInterval(7000);
    }

    private function createGallery(string $id, string $label): Carousel
    {
        $gallery = new Carousel($this, $id);
        $gallery->setHtmlAttribute('aria-label', $label);
        $gallery->addListItems([
            new CarouselItem('cat.jpg', 'Cat', 'Cat'),
            new CarouselItem('rhino.jpg', 'Rhinoceros', 'Rhinoceros'),
            new CarouselItem('pig.jpg', 'Pig', 'Pig'),
        ]);
        return $gallery;
    }

    protected function getFormStyles(): array
    {
        return [
            ...parent::getFormStyles(),
            dirname(QCUBED_BASE_URL) . '/qcubed-4/plugin-bootstrap6/assets/bootstrap-6.0.0-alpha.2/dist/css/bootstrap.min.css',
        ];
    }
}

CarouselExampleForm::run(CarouselExampleForm::class, 'carousel.tpl.php');
