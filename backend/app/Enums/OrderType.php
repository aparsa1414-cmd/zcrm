<?php

namespace App\Enums;

enum OrderType: string
{
    case Purchase = 'purchase';
    case FreeRequest = 'free_request';
}
