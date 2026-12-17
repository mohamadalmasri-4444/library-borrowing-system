<?php

namespace App\Enums;

enum BorrowingRequestStatus: string
{
    case Pending = 'pending';
    case Preparing = 'preparing';
    case Sent = 'sent';
    case Received = 'received';
    case Returned = 'returned';
    case Rejected = 'rejected';
    case Cancelled = 'cancelled';
}
