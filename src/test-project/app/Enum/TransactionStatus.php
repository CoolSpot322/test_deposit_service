<?php

namespace App\Enum;

enum TransactionStatus: string {
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Failed = 'failed';
}