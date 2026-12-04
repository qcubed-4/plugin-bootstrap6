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
     * Class AlertClosing
     * Event is fired just after an alert is closed, after the button is clicked.
     *
     * @package QCubed\Bootstrap6\Event
     */
    class AlertClosed extends EventBase
    {
        /** Event Name */
        const string EVENT_NAME = 'closed.bs.alert';
    }
