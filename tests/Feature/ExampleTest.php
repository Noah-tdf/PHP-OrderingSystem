<?php

namespace Tests\Feature;

use App\Models\Order;
use Database\Seeders\OrderProcessingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_and_order_queue_load(): void
    {
        $this->seed(OrderProcessingSeeder::class);

        $this->get('/')->assertOk()->assertSee('67 Supply Co.');
        $this->get('/orders')->assertOk()->assertSee('Orders');
    }

    public function test_pending_order_cannot_skip_to_shipped(): void
    {
        $this->seed(OrderProcessingSeeder::class);

        $order = Order::query()->where('status', Order::STATUS_PENDING)->firstOrFail();

        $this->post(route('orders.ship', $order), [
            'changed_by' => 'Test user',
            'note' => 'Trying to skip processing.',
        ])->assertSessionHasErrors('status');
    }
}
