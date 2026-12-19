<?php
namespace App\Services;
use App\Models\BranchServicePrice;
use App\Models\Service;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
class PricingService
{
 /**
 * Harga efektif untuk cabang + layanan pada waktu tertentu.
 * Prioritas: harga cabang aktif > base_price layanan.
 */
 public function priceFor(int $branchId, int $serviceId, ?CarbonInterface $at = null): int
 {
 $at ??= Carbon::now();
 $branchPrice = BranchServicePrice::query()
 ->where('branch_id', $branchId)
 ->where('service_id', $serviceId)
 ->where('effective_from', '<=', $at)
 ->where(function ($q) use ($at) {
    $q->whereNull('effective_until')
 ->orWhere('effective_until', '>=', $at);
 })
 ->orderByDesc('effective_from')
 ->first();
 if ($branchPrice) {
 return (int) $branchPrice->price;
 }
 $service = Service::find($serviceId);
 return $service ? (int) $service->base_price : 0;
 }
 /**
 * Mengembalikan seluruh harga efektif untuk satu cabang.
 * Berguna untuk view daftar layanan per cabang.
 */
 public function allForBranch(int $branchId, ?CarbonInterface $at = null): array
 {
 $at ??= Carbon::now();
 $result = [];
 foreach (Service::where('is_active', true)->get() as $service) {
 $result[$service->id] = $this->priceFor($branchId, $service->id, $at);
 }
 return $result;
 }
}
