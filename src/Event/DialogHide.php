<?php

namespace QCubed\Bootstrap6\Event;

use QCubed\Event\EventBase;

/**
 * Fires immediately before Bootstrap closes a dialog.
 *
 * @license MIT
 */
class DialogHide extends EventBase
{
    /** Bootstrap event name. */
    const string EVENT_NAME = 'hide.bs.dialog';
}
