<?php

namespace QCubed\Bootstrap6\Event;

use QCubed\Event\EventBase;

/**
 * Fires when Bootstrap handles a native cancel request for a dialog.
 *
 * @license MIT
 */
class DialogCancel extends EventBase
{
    /** Bootstrap event name. */
    const string EVENT_NAME = 'cancel.bs.dialog';
}
