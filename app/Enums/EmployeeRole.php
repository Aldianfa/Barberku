<?php

namespace App\Enums;

enum EmployeeRole: string
{
    case OWNER = 'owner';
    case DEVELOPER = 'developer';
    case CASHIER = 'cashier';
    case BARBER = 'barber';
}
