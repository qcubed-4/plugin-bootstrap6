<?php

namespace QCubed\Bootstrap6\Event;

use QCubed\Event\EventBase;

/**
 * Fires immediately before a Bootstrap dialog opens.
 *
 * @license MIT
 */
class DialogShow extends EventBase
{
    /** Bootstrap event name. */
    const string EVENT_NAME = 'show.bs.dialog';

    /** The ID of the element that opened the dialog, when available. */
    const string JS_RETURN_PARAM = 'event.relatedTarget?.id ?? null';
}
