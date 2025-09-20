<?php

namespace App\Enums;

enum WalletTransactionMethodEnums: string
{
    case MANUAL   = 'manual';
    case BANK     = 'bank';
    case TRANSFER = 'transfer';
    case SYSTEM   = 'system';
    case WALLET   = 'wallet';
}
