<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'customer_name',
        'total_price',
        'order_date',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
