<?php

namespace App\Enum;

class PurchaseOrderStatus extends EnumValueName
{
    const DRAFT = 1;
    const SUBMITTED = 2;
    const IN_REVIEW = 3;
    const APPROVED = 4;
    const REJECTED = 5;
    const CANCELLED = 6;
}
