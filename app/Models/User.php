<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $fillable = [
    'name', 'email', 'password', 'role_id', 'is_active',
    ];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array
    {
    return [
    'email_verified_at' => 'datetime',
    'password' => 'hashed',
    'is_active' => 'boolean',
    ];
    }
    public function role(): BelongsTo
    {
    return $this->belongsTo(Role::class);
    }
    public function branches(): BelongsToMany
    {
    return $this->belongsToMany(Branch::class, 'user_branch')
    ->withPivot('is_default')
    ->withTimestamps();
    }
    public function isOwner(): bool
    {
    return $this->role?->name === 'owner';
    }
    public function hasBranchAccess(int $branchId): bool
    {
    if ($this->isOwner()) {
    return true;
    }
    return $this->branches()->where('branches.id', $branchId)->exists();
    }
}
