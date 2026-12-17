<?php

namespace App\Enums;

enum InventoryMovementType: string
{
    case Reserve = 'reserve';
    case Ship = 'ship';
    case Returned = 'return';
    case Release = 'release';
    case ManualAdjustment = 'manual_adjustment';
}
