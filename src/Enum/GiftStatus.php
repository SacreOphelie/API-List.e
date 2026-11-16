<?php 

namespace App\Enum;

enum GiftStatus: string
{
    case Available = 'available';
    case Reserved = 'reserved';
    case Pooling = 'pooling';
}