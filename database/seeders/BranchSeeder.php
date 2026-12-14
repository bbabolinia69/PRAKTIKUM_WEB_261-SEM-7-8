<?php

namespace Database\Seeders;
use App\Models\Branch;
use Illuminate\Database\Seeder;
class BranchSeeder extends Seeder
{
 public function run(): void
 {
 $branches = [
 [
 'code' => 'BJM',
 'name' => 'Cabang Balikpapan',
 'phone' => '0542-111111',
 'address' => 'Jl. Contoh No. 1, Balikpapan',
 'timezone' => 'Asia/Makassar',
 ],
 [
 'code' => 'SMD',
 'name' => 'Cabang Samarinda',
 'phone' => '0541-222222',
 'address' => 'Jl. Contoh No. 2, Samarinda',
 'timezone' => 'Asia/Makassar',
 ],
 ];
 foreach ($branches as $branch) {
 Branch::updateOrCreate(['code' => $branch['code']], $branch);
 }
 }
}