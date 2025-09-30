<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItems extends Model
{
    use HasFactory; 
protected $fillable = ['order_id', 'product_id', 'quantity', 'price']; 
// Quan hệ nhiều-một với Order 
public function order() 
{ 
return $this->belongsTo (Orders::class); 
} 
// Quan hệ nhiều-một với Product 
public function product() 
{ 
return $this->belongsTo (Product::class); 
} 

    public function up() 
{ 
    Schema::create('order_items', function (Blueprint $table) { 
    $table->id(); 
    $table->foreignId('order_id')->constrained()->onDelete('cascade'); $table->foreignId('product_id')->constrained()->onDelete('cascade'); 
    $table->integer('quantity'); 
    $table->decimal('price', 10, 2); 
    $table->timestamps (); 
    }); 
} 

}
