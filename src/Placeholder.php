<?php

namespace QCubed\Bootstrap6;

use QCubed\Html;

/**
 * Represents a decorative Bootstrap placeholder line for content that is loading.
 *
 * The surrounding application can announce its loading state separately.
 *
 * @license MIT
 */
class Placeholder extends Label
{
    protected string $strTagName = 'span';
    protected string $strCssClass = 'd-block';
    protected bool $blnUseWrapper = false;

    private string $barClasses = '';
    private ?string $animation = null;

    /**
     * Sets the placeholder's width as a percentage of its container.
     *
     * @param int $percent The width from 1 to 100.
     * @return void
     * @throws \InvalidArgumentException If the width is outside the supported range.
     */
    public function setWidth(int $percent): void
    {
        if ($percent < 1 || $percent > 100) {
            throw new \InvalidArgumentException('Placeholder width must be between 1 and 100 percent.');
        }
        $this->setCssStyle('width', $percent . '%');
        $this->markAsModified();
    }

    /**
     * Sets extra classes on the placeholder bar, such as placeholder-sm or bg-info.
     *
     * @param string $classes A space-separated list of CSS classes.
     * @return void
     */
    public function setBarClasses(string $classes): void
    {
        $this->barClasses = $classes;
        $this->markAsModified();
    }

    /**
     * Configures the animation applied to the placeholder.
     *
     * @param string|null $animation Wave, pulse, or null for a static placeholder.
     * @return void
     * @throws \InvalidArgumentException If the animation is unsupported.
     */
    public function setAnimation(?string $animation): void
    {
        if ($animation !== null && !in_array($animation, ['wave', 'pulse'], true)) {
            throw new \InvalidArgumentException('Placeholder animation must be wave or pulse.');
        }
        $this->animation = $animation;
        $this->markAsModified();
    }

    /**
     * Renders the decorative placeholder and its optional animation wrapper.
     *
     * @return string The generated placeholder markup.
     */
    protected function getControlHtml(): string
    {
        $class = $this->CssClass;
        if ($this->animation !== null) {
            Html::addClass($class, 'placeholder-' . $this->animation);
        }

        $barClass = 'placeholder w-100';
        Html::addClass($barClass, $this->barClasses);
        return $this->renderTag($this->strTagName, ['class' => $class, 'aria-hidden' => 'true'], null,
            Html::renderTag('span', ['class' => $barClass], ''));
    }
}
