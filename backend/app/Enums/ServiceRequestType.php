<?php

namespace App\Enums;

enum ServiceRequestType: string
{
    case Promotion = 'promotion';
    case Advertising = 'advertising';
    case ContentCreation = 'content_creation';
}
