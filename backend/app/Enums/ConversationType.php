<?php

namespace App\Enums;

enum ConversationType: string
{
    case Product = 'product';
    case Order = 'order';
    case General = 'general';
}
