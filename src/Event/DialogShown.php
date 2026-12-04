<?php

namespace QCubed\Bootstrap6\Event;

use QCubed\Event\EventBase;

/**
 * Fires after a Bootstrap dialog is visible and its opening transition ends.
 *
 * @license MIT
 */
class DialogShown extends EventBase
{
    /** Bootstrap event name. */
    const string EVENT_NAME = 'shown.bs.dialog';

    /** The ID of the element that opened the dialog, when available. */
    const string JS_RETURN_PARAM = 'event.relatedTarget?.id ?? null';
}
