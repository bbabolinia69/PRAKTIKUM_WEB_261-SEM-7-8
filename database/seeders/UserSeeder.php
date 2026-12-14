<?php

namespace Database\Seeders;
use App\Models\Branch;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class UserSeeder extends Seeder
{
 public function run(): void
 {
 $ownerRole = Role::where('name', 'owner')->first();
 $adminRole = Role::where('name', 'admin_cabang')->first();
 $kasirRole = Role::where('name', 'kasir')->first();
 $operatorRole= Role::where('name', 'operator')->first();
 $bjm = Branch::where('code', 'BJM')->first();
 $smd = Branch::where('code', 'SMD')->first();
 // Owner: akses semua cabang
 $owner = User::updateOrCreate(
 ['email' => 'owner@laundry.test'],
 [
 'name' => 'Pemilik Usaha',
 'password' => Hash::make('password'),
 'role_id' => $ownerRole->id,
 'is_active' => true,
 'email_verified_at' => now(),
 ]
 );
 $owner->branches()->syncWithoutDetaching([
 $bjm->id => ['is_default' => true],
 $smd->id => ['is_default' => false],
 ]);
 // Admin Cabang BJM
 $adminA = User::updateOrCreate(
 ['email' => 'admin.bjm@laundry.test'],
 [
 'name' => 'Admin Balikpapan',
 'password' => Hash::make('password'),
 'role_id' => $adminRole->id,
 'is_active' => true,
 'email_verified_at' => now(),
 ]
 );
 $adminA->branches()->syncWithoutDetaching([
 $bjm->id => ['is_default' => true],
 ]);
 // Kasir Cabang BJM
 $kasirA = User::updateOrCreate(
 ['email' => 'kasir.bjm@laundry.test'],
 [
 'name' => 'Kasir Balikpapan',
 'password' => Hash::make('password'),
 'role_id' => $kasirRole->id,
 'is_active' => true,
 'email_verified_at' => now(),
 ]
 );
 $kasirA->branches()->syncWithoutDetaching([
 $bjm->id => ['is_default' => true],
 ]);
 // Kasir Cabang SMD
 $kasirB = User::updateOrCreate(
 ['email' => 'kasir.smd@laundry.test'],
 [
 'name' => 'Kasir Samarinda',
 'password' => Hash::make('password'),
 'role_id' => $kasirRole->id,
 'is_active' => true,
 'email_verified_at' => now(),
 ]
 );
 $kasirB->branches()->syncWithoutDetaching([
 $smd->id => ['is_default' => true],
 ]);
 // Operator Cabang BJM
 $opA = User::updateOrCreate(
 ['email' => 'operator.bjm@laundry.test'],
 [
 'name' => 'Operator Balikpapan',
 'password' => Hash::make('password'),
 'role_id' => $operatorRole->id,
 'is_active' => true,
 'email_verified_at' => now(),
 ]
 );
 $opA->branches()->syncWithoutDetaching([
 $bjm->id => ['is_default' => true],
 ]);
 }
}
