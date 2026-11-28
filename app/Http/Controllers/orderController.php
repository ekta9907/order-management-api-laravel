<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator;


use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Jobs\SendOrderConfirmationEmail;
use App\Services\OrderService;
use App\Http\Requests\StoreOrderRequest;

class orderController extends Controller
{
      public function create(
        StoreOrderRequest $request,
        OrderService $orderService
    ) {
        try {

            // Call OrderService
            $order = $orderService->createOrder(
                $request->user(),
                $request->validated()['items']
            );

            // Dispatch confirmation email
            SendOrderConfirmationEmail::dispatch($order->id);

            return response()->json([
                'success' => true,
                'message' => 'Order created successfully',
                'data' => $order
            ], 201);

        } catch (ValidationException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Order validation failed',
                'errors' => $e->errors()
            ], 422);
        }
    }

     public function createOld(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|distinct|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

try {

    $order = DB::transaction(function () use ($request) {

        $totalAmount = 0;
        $orderItems = [];

        foreach ($request->items as $item) {

            $product = Product::where('id', $item['product_id'])
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            if (!$product) {
                throw ValidationException::withMessages([
                    'items' => [
                        "Product ID {$item['product_id']} is unavailable."
                    ]
                ]);
            }

            if ($product->stock_quantity < $item['quantity']) {
                throw ValidationException::withMessages([
                    'items' => [
                        "Insufficient stock for {$product->name}."
                    ]
                ]);
            }

            // Calculate price using database value
            $unitPrice = (float) $product->price;

            $subtotal = round(
                $unitPrice * $item['quantity'],
                2
            );

            $totalAmount += $subtotal;

            $orderItems[] = [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'quantity' => $item['quantity'],
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
            ];

            // Deduct available stock
            $product->decrement(
                'stock_quantity',
                $item['quantity']
            );
        }

        // Create order
        $order = Order::create([
            'order_number' => 'ORD-' . Str::upper(Str::random(10)),
            'user_id' => $request->user()->id,
            'total_amount' => round($totalAmount, 2),
            'status' => 'pending',
        ]);

        // Create order items
        $order->items()->createMany($orderItems);

        return $order->load('items');
    });


        // Dispatch email job after successful order creation
        SendOrderConfirmationEmail::dispatch($order->id);

    return response()->json([
        'success' => true,
        'message' => 'Order created successfully',
        'data' => $order
    ], 201);

} catch (ValidationException $e) {

    return response()->json([
        'success' => false,
        'message' => 'Order validation failed',
        'errors' => $e->errors()
    ], 422);
}
    }

}
