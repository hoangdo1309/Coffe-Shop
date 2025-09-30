<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    use HasFactory; 
protected $fillable = ['user_id', 'total', 'status', 'payment_method']; 
// Quan hệ một-nhiều với OrderItems 
public function items () 
{ 
return $this->hasMany (OrderItems::class); 
} 
// Quan hệ với User 
    public function user() 
{ 
    return $this->belongsTo (User::class);
} 


    public function up () 
{ 
    Schema::create('orders', function (Blueprint $table) { 
    $table->id(); 
    $table->foreignId('user_id')->constrained ()->onDelete('cascade'); 
    $table->decimal('total', 10, 2); 
    $table->enum('status', ['processing', 'paid', 'cancelled'])->default('processing'); $table->enum ('payment_method', ['COD', 'online'])->default('COD'); $table->timestamps(); 
    }); 
} 
public function orderItems()
{
    return $this->hasMany(OrderItems::class, 'order_id');
}
}