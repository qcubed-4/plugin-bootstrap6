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
     * Class DropdownSelect
     * Item in carousel is selected.
     *
     * @package QCubed\Bootstrap6\Event
     */
    class DropdownSelect extends EventBase
    {
        /** Event Name */
        const string EVENT_NAME = 'bsdropdownselect';
        const string JS_RETURN_PARAM = 'ui';
    }
