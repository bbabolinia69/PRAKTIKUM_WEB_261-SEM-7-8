<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class OrderItem extends Model
{
    public const STATUS_RECEIVED = 'received';
    
 use HasFactory;
 protected $fillable = [
 'order_id', 'service_id',
 'service_name_snapshot', 'unit_snapshot',
 'quantity', 'unit_price', 'discount_amount', 'additional_fee', 'subtotal',
 'status', 'item_notes',
 ];
 protected $casts = [
 'quantity' => 'decimal:3',
 'unit_price' => 'integer',
 'discount_amount' => 'integer',
 'additional_fee' => 'integer',
 'subtotal' => 'integer',
 ];
 public function order(): BelongsTo
 {
 return $this->belongsTo(Order::class);
 }
 public function service(): BelongsTo
 {
 return $this->belongsTo(Service::class);
 }
}
