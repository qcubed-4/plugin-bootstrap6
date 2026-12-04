<?php

namespace QCubed\Bootstrap6\Event;

use QCubed\Event\EventBase;

/**
 * Fires when backdrop or keyboard configuration prevents dialog dismissal.
 *
 * @license MIT
 */
class DialogHidePrevented extends EventBase
{
    /** Bootstrap event name. */
    const string EVENT_NAME = 'hidePrevented.bs.dialog';
}
