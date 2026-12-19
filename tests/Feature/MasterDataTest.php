<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\BranchServicePrice;
use App\Models\Customer;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $email): User
    {
        $this->seed();

        return User::where('email', $email)->firstOrFail();
    }

    public function test_kasir_can_manage_customers_but_cannot_access_master_data(): void
    {
        $kasir = $this->user('kasir.bjm@laundry.test');

        $this->actingAs($kasir)->get(route('customers.create'))->assertOk();
        $this->actingAs($kasir)->post(route('customers.store'), [
            'name' => 'Pelanggan Kasir', 'phone' => '081299999999', 'type' => 'umum',
        ])->assertRedirect(route('customers.index'));

        $this->assertDatabaseHas('customers', ['phone' => '081299999999']);
        $this->actingAs($kasir)->get(route('services.index'))->assertForbidden();
    }

    public function test_customer_phone_must_be_unique(): void
    {
        $owner = $this->user('owner@laundry.test');
        $customer = Customer::firstOrFail();

        $this->actingAs($owner)->post(route('customers.store'), [
            'name' => 'Duplikat', 'phone' => $customer->phone, 'type' => 'umum',
        ])->assertSessionHasErrors('phone');
    }

    public function test_owner_can_create_category_service_and_payment_method(): void
    {
        $owner = $this->user('owner@laundry.test');

        $this->actingAs($owner)->post(route('service-categories.store'), [
            'name' => 'Express', 'sort_order' => 5, 'is_active' => true,
        ])->assertRedirect(route('service-categories.index'));
        $category = ServiceCategory::where('name', 'Express')->firstOrFail();

        $this->actingAs($owner)->post(route('services.store'), [
            'category_id' => $category->id, 'code' => 'EXP-01', 'name' => 'Express Test',
            'unit' => 'pcs', 'base_price' => 10000, 'minimum_quantity' => 1,
            'quantity_step' => 1, 'estimated_hours' => 1, 'is_active' => true,
        ])->assertRedirect(route('services.index'));
        $this->actingAs($owner)->post(route('payment-methods.store'), [
            'code' => 'TESTPAY', 'name' => 'Pembayaran Test', 'type' => 'cash',
            'sort_order' => 9, 'is_active' => true,
        ])->assertRedirect(route('payment-methods.index'));

        $this->assertDatabaseHas('services', ['code' => 'EXP-01']);
        $this->assertDatabaseHas('payment_methods', ['code' => 'TESTPAY']);
    }

    public function test_branch_prices_reject_overlapping_periods_and_enforce_branch_scope(): void
    {
        $admin = $this->user('admin.bjm@laundry.test');
        $bjm = Branch::where('code', 'BJM')->firstOrFail();
        $smd = Branch::where('code', 'SMD')->firstOrFail();
        $service = Service::where('code', 'KIL-CK')->firstOrFail();
        BranchServicePrice::create([
            'branch_id' => $bjm->id, 'service_id' => $service->id, 'price' => 7000,
            'effective_from' => '2026-01-01 00:00:00', 'effective_until' => '2026-01-10 23:59:59',
        ]);

        $this->actingAs($admin)->post(route('branch-prices.store'), [
            'branch_id' => $bjm->id, 'service_id' => $service->id, 'price' => 7500,
            'effective_from' => '2026-01-05 00:00:00', 'effective_until' => '2026-01-15 23:59:59',
        ])->assertSessionHasErrors('effective_from');
        $this->actingAs($admin)->get(route('branch-prices.index', ['branch_id' => $smd->id]))->assertForbidden();
    }
}
