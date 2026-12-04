<?php

namespace QCubed\Bootstrap6;

use QCubed\Html;
use QCubed\QString;

/**
 * Represents a Bootstrap loading spinner with an optional screen-reader label.
 *
 * @license MIT
 */
class Spinner extends Label
{
    protected string $strTagName = 'span';
    protected string $strCssClass = '';
    protected ?string $strText = 'Loading…';
    protected bool $blnUseWrapper = false;

    private string $variant = 'border';
    private bool $small = false;

    /**
     * Selects the spinner's animation style.
     *
     * @param string $variant Border or grow.
     * @return void
     * @throws \InvalidArgumentException If the variant is unsupported.
     */
    public function setVariant(string $variant): void
    {
        if (!in_array($variant, ['border', 'grow'], true)) {
            throw new \InvalidArgumentException('Spinner variant must be border or grow.');
        }
        $this->variant = $variant;
        $this->markAsModified();
    }

    /**
     * Enables the Bootstrap small size, suitable for use inside a button.
     *
     * @param bool $small Whether to use the small size.
     * @return void
     */
    public function setSmall(bool $small = true): void
    {
        $this->small = $small;
        $this->markAsModified();
    }

    /**
     * Renders the spinner as a status or a decorative icon when Text is empty.
     *
     * @return string The generated spinner markup.
     */
    protected function getControlHtml(): string
    {
        $class = $this->CssClass;
        Html::addClass($class, 'spinner-' . $this->variant);
        if ($this->small) {
            Html::addClass($class, 'spinner-sm');
        }

        $text = trim($this->Text ?? '');
        return $this->renderTag($this->strTagName, [
            'class' => $class,
            'role' => $text === '' ? null : 'status',
            'aria-hidden' => $text === '' ? 'true' : null,
        ], null, $text === '' ? '' : Html::renderTag('span', ['class' => 'visually-hidden'], QString::htmlEntities($text)));
    }
}
