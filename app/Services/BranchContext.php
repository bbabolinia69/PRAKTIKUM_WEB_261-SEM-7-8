<?php
namespace App\Services;
use App\Models\Branch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
class BranchContext
{
 public function id(): ?int
 {
 return session('active_branch_id');
 }
 public function branch(): ?Branch
 {
 $id = $this->id();
 return $id ? Branch::find($id) : null;
 }
 public function userCanAccess(int $branchId): bool
 {
 $user = Auth::user();
 if (!$user) {
 return false;
 }
 return $user->hasBranchAccess($branchId);
 }
 /**
 * Terapkan branch scope ke query yang punya kolom `branch_id`.
 * Owner: seluruh data. Non-owner: hanya cabang yang di-assign.
 */
 public function scope(Builder $query): Builder
 {
 $user = Auth::user();
 if (!$user) {
 return $query->whereRaw('1 = 0');
 }
 if ($user->isOwner()) {
 return $query;
 }
 $branchIds = $user->branches()->pluck('branches.id')->all();
 return $query->whereIn('branch_id', $branchIds);
 }
}