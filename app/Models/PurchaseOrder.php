<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model as BaseModel;

class PurchaseOrder extends BaseModel
{
    protected $table = 'purchase_orders';

    protected $fillable = [
        'status',
        'approved_by'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
