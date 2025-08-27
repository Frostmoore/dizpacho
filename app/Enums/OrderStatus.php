<?php

namespace App\Enums;

enum OrderStatus: string
{
    case received   = 'received';   // appena creato
    case confirmed  = 'confirmed';  // confermato dal cliente/operatore
    case processing = 'processing'; // in preparazione
    case completed  = 'completed';  // evaso/chiuso
    case cancelled  = 'cancelled';  // annullato
}
