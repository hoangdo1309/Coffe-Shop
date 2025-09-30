<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    // Các cột có thể được gán thông qua mass assignment
    protected $fillable = ['order_id', 'amount', 'payment_date', 'payment_method'];

    // Định nghĩa quan hệ với bảng orders
    public function order()
    {
        return $this->belongsTo(Orders::class); // Sử dụng belongsTo với model Order
    }
}