<?php

namespace App\Enum;

enum RoleType :string
{
    case ADMIN = 'Admin';
    case CLIENT = 'Client';
}
