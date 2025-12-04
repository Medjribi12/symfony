<?php

namespace App\Enum;


enum StatusType : string
{
    case EN_COURS = 'en cours';
    case ACCEPTE = 'accepte';
    case REFUSE = 'refuse';
}
