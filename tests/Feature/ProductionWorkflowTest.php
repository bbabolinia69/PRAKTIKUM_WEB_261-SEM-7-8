<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\ItemStatusHistory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Service;
use App\Models\User;
use App\Services\ItemStatusService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductionWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function loginKasirBjm(): void
    {
        $user = User::where('email', 'kasir.bjm@laundry.test')->first();
        $branch = Branch::where('code', 'BJM')->first();
        $this->actingAs($user);
        session(['active_branch_id' => $branch->id]);
    }

    private function createOrderWithItems(array $serviceCodes, array $quantities = null): Order
    {
        $customer = Customer::first();
        $services = collect($serviceCodes)->map(
            fn($code) => Service::where('code', $code)->first()
        );

        $items = $services->map(function ($s, $i) use ($quantities) {
            return [
                'service_id' => $s->id,
                'quantity' => $quantities[$i] ?? 2,
            ];
        })->all();

        $this->post('/orders', [
            'customer_id' => $customer->id,
            'items' => $items,
        ]);

        return Order::latest('id')->first();
    }

    public function test_advance_creates_history_and_updates_order_to_in_process(): void
    {
        $this->loginKasirBjm();
        $order = $this->createOrderWithItems(['KIL-CS'], [3]);
        $item = $order->items->first();

        $this->post("/production/orders/{$order->id}/items/{$item->id}/advance", ['note' => ''])
            ->assertRedirect();

        $item->refresh();
        $order->refresh();

        $this->assertSame('washing', $item->status);
        $this->assertSame(Order::STATUS_IN_PROCESS, $order->status);
        $this->assertDatabaseHas('item_status_histories', [
            'order_item_id' => $item->id,
            'from_status' => 'received',
            'to_status' => 'washing',
        ]);
    }

    public function test_all_items_ready_makes_order_ready(): void
    {
        $this->loginKasirBjm();
        $order = $this->createOrderWithItems(['KIL-CS'], [3]);
        $item = $order->items->first();

        // Advance sampai ready
        $statusService = app(ItemStatusService::class);
        while ($next = $statusService->nextStage($item->fresh())) {
            $statusService->transition($item->fresh(), $next);
        }

        $order->refresh();
        $this->assertSame(Order::STATUS_READY, $order->status);
        $this->assertSame('ready', $item->fresh()->status);
    }

    public function test_regress_requires_note(): void
    {
        $this->loginKasirBjm();
        $order = $this->createOrderWithItems(['KIL-CS'], [3]);
        $item = $order->items->first();

        // Advance sekali dulu
        app(ItemStatusService::class)->transition($item, 'washing');

        $response = $this->post("/production/orders/{$order->id}/items/{$item->id}/regress", []);
        $response->assertSessionHasErrors('note');
    }

    public function test_invalid_transition_rejected(): void
    {
        $this->loginKasirBjm();
        $order = $this->createOrderWithItems(['KIL-CS'], [3]);
        $item = $order->items->first();

        // Coba lompat dari received ke ready
        $this->expectException(\Illuminate\Validation\ValidationException::class);
        app(ItemStatusService::class)->transition($item, 'ready');
    }

    public function test_handover_requires_ready_status(): void
    {
        $this->loginKasirBjm();
        $order = $this->createOrderWithItems(['KIL-CS'], [3]);

        $this->post("/production/orders/{$order->id}/handover")
            ->assertSessionHas('error');

        $this->assertSame(Order::STATUS_RECEIVED, $order->fresh()->status);
    }

    public function test_handover_marks_order_completed(): void
    {
        $this->loginKasirBjm();
        $order = $this->createOrderWithItems(['KIL-CS'], [3]);
        $item = $order->items->first();

        // Bawa sampai ready
        $statusService = app(ItemStatusService::class);
        while ($next = $statusService->nextStage($item->fresh())) {
            $statusService->transition($item->fresh(), $next);
        }
        $order->refresh();
        $this->assertSame(Order::STATUS_READY, $order->status);

        $this->post("/production/orders/{$order->id}/handover")
            ->assertRedirect(route('orders.show', $order));

        $order->refresh();
        $this->assertSame(Order::STATUS_COMPLETED, $order->status);
        $this->assertNotNull($order->picked_up_at);
    }

    public function test_cannot_access_other_branch_production(): void
    {
        $this->loginKasirBjm();
        $order = $this->createOrderWithItems(['KIL-CS'], [3]);

        $kasirSmd = User::where('email', 'kasir.smd@laundry.test')->first();
        $smd = Branch::where('code', 'SMD')->first();
        $this->actingAs($kasirSmd);
        session(['active_branch_id' => $smd->id]);

        $this->get("/production/orders/{$order->id}")->assertStatus(403);
    }
}
