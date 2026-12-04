<?php
    /**
     *
     * Part of the QCubed-4 PHP framework.
     *
     * @license MIT
     *
     */

    namespace QCubed\Bootstrap6;

    use QCubed\Control\Label as QLabel;

    /**
     * Bootstrap 6 label control rendered as plaintext form content.
     *
     * Provides Bootstrap-compatible default presentation for a QCubed label,
     * suitable for displaying read-only text within form layouts.
     *
     * @license MIT
     */
    class Label extends QLabel
    {
        protected string $strCssClass = "form-control-plaintext";
        protected string $strTagName = "p";
    }
