<?php

namespace App\Enums;

enum RequestStatus: string
{
    case Pending = 'pending';
    case PartiallyApproved = 'partially_approved';
    case Approved = 'approved';
    case Rejected = 'rejected';
}
