<?php

namespace QCubed\Bootstrap6\Event;

use QCubed\Event\EventBase;

/**
 * Fires after a Bootstrap dialog has closed.
 *
 * @license MIT
 */
class DialogHidden extends EventBase
{
    /** Bootstrap event name. */
    const string EVENT_NAME = 'hidden.bs.dialog';
}
