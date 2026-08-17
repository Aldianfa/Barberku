<?php

namespace App\Enums;

enum BookingStatus: string
{
    case BOOKED = 'booked';
    case CONFIRMED = 'confirmed';
    case WAITING = 'waiting';
    case IN_SERVICE = 'in_service';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';
    case NO_SHOW = 'no_show';
}
