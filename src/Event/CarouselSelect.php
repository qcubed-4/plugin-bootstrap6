<?php
    /**
     *
     * Part of the QCubed PHP framework.
     *
     * @license MIT
     *
     */

    namespace QCubed\Bootstrap6\Event;

    use QCubed\Event\EventBase;

    /**
     * Class CarouselSelect
     * Item in carousel is selected.
     *
     * @package QCubed\Bootstrap6\Event
     */
    class CarouselSelect extends EventBase
    {
        /** Event Name */
        const string EVENT_NAME = 'bscarousselect';
        const string JS_RETURN_PARAM = 'ui';
    }
