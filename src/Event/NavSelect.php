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
     * Class NavSelect
     *
     * same as a tab select
     *
     * @package QCubed\Bootstrap6
     */
    class NavSelect extends EventBase {
        const string EVENT_NAME = 'shown.bs.tab';
        const string JS_RETURN_PARAM = 'ui';
    }
