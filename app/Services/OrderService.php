<?php
namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function createOrder(User $user, array $items): Order
    {
        return DB::transaction(function () use ($user, $items) {

            $totalAmount = 0;
            $orderItems = [];

            foreach ($items as $item) {

                // Find active product and lock its row
                $product = Product::where('id', $item['product_id'])
                    ->where('status', 'active')
                    ->lockForUpdate()
                    ->first();

                // Check product availability
                if (!$product) {
                    throw ValidationException::withMessages([
                        'items' => [
                            "Product ID {$item['product_id']} is unavailable."
                        ]
                    ]);
                }

                // Check available stock
                if ($product->stock_quantity < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => [
                            "Insufficient stock for {$product->name}."
                        ]
                    ]);
                }

                // Calculate price
                $unitPrice = (float) $product->price;

                $subtotal = round(
                    $unitPrice * $item['quantity'],
                    2
                );

                $totalAmount += $subtotal;

                // Prepare order item data
                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $item['quantity'],
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ];

                // Deduct product stock
                $product->decrement(
                    'stock_quantity',
                    $item['quantity']
                );
            }

            // Create order
            $order = Order::create([
                'order_number' => 'ORD-' . Str::upper(Str::random(10)),
                'user_id' => $user->id,
                'total_amount' => round($totalAmount, 2),
                'status' => 'pending',
            ]);

            // Create order items
            $order->items()->createMany($orderItems);

            return $order->load('items');
        });
    }
}
