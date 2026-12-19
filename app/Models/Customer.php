<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Customer extends Model
{
 use HasFactory;
 public const TYPES = ['umum', 'member', 'korporat'];
 protected $fillable = [
 'name', 'phone', 'email', 'address', 'type', 'notes', 'is_active',
 ];
 protected $casts = ['is_active' => 'boolean'];
 public function scopeSearch($query, ?string $term)
 {
 if (!$term) {
 return $query;
 }
 return $query->where(function ($q) use ($term) {
 $q->where('name', 'like', "%{$term}%")
 ->orWhere('phone', 'like', "%{$term}%")
 ->orWhere('email', 'like', "%{$term}%");
 });
 }

    public function orders()
    {
    return $this->hasMany(\App\Models\Order::class);
    }
}