<?php

namespace App;

enum status_alat: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Declined = 'declined';
}
