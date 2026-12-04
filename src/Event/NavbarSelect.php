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
     * Class NavbarSelect
     *
     * @package QCubed\Bootstrap6
     */
    class NavbarSelect extends EventBase {
        const string EVENT_NAME = 'bsmenubarselect';
        const string JS_RETURN_PARAM = 'ui';
    }
