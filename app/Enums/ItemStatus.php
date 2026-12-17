<?php

namespace App\Enums;

enum ItemStatus: string
{
    case Pending = 'pending';
    case Borrowed = 'borrowed';
    case ReturnRequested = 'return_requested';
    case Returned = 'returned';
    case Cancelled = 'cancelled';
}
