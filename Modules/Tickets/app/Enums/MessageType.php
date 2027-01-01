<?php

namespace Modules\Tickets\Enums;

enum MessageType: string
{
    case Reply = 'reply';
    case InternalNote = 'internal_note';
}
