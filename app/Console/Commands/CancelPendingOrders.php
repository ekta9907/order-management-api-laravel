<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use Carbon\Carbon;

class CancelPendingOrders extends Command
{
    protected $signature = 'orders:cancel-pending';

    protected $description = 'Cancel pending orders older than 30 minutes and restore stock';

    public function handle()
    {
        $cutoffTime = Carbon::now()->subMinutes(30);

        $orders = Order::where('status', 'pending')
            ->where('created_at', '<=', $cutoffTime)
            ->pluck('id');

        if ($orders->isEmpty()) {
            $this->info('No expired pending orders found.');
            return self::SUCCESS;
        }

        $cancelledCount = 0;

        foreach ($orders as $orderId) {

            DB::transaction(function () use ($orderId, &$cancelledCount) {

                // Lock the order to prevent concurrent processing
                $order = Order::where('id', $orderId)
                    ->lockForUpdate()
                    ->first();

                // Recheck status and age inside transaction
                if (
                    !$order ||
                    $order->status !== 'pending' ||
                    $order->created_at > Carbon::now()->subMinutes(30)
                ) {
                    return;
                }

                // Lock order items
                $items = $order->items;

                foreach ($items as $item) {

                    // Lock product before restoring stock
                    $product = DB::table('products')
                        ->where('id', $item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if ($product) {
                        DB::table('products')
                            ->where('id', $item->product_id)
                            ->increment('stock_quantity', $item->quantity);
                    }
                }

                // Cancel order after restoring stock
                $order->update([
                    'status' => 'cancelled'
                ]);

                $cancelledCount++;
            });
        }

        $this->info("Successfully cancelled {$cancelledCount} pending orders.");

        return self::SUCCESS;
    }
}
