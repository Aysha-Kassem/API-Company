<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Service;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'service_id',
        'order_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'message',
        'total_amount',
        'state',
    ];

    // العلاقة مع Service
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
