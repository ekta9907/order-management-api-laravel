<?php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PaymentWebhookController extends Controller
{
    public function handle(Request $request)
    {
        // 1. Get webhook secret from config
        $secret = config('services.payment.webhook_secret'); 
       dd([
    'payload' => $request->getContent(),
    'secret_length' => strlen(config('services.payment.webhook_secret')),
    'expected' => hash_hmac(
        'sha256',
        $request->getContent(),
        config('services.payment.webhook_secret')
    ),
    'received' => $request->header('X-Signature'),
]);

        if (!$secret) {
            return response()->json([
                'success' => false,
                'message' => 'Payment webhook secret is not configured.'
            ], 500);
        }

        // 2. Get raw request body for the signature
        $payload = $request->getContent();

        // 3. Generate expected HMAC SHA256 signature
        $expectedSignature = hash_hmac(
            'sha256',
            $payload,
            $secret
        );

        // 4. Get signature from request header
        $receivedSignature = $request->header('X-Signature');

        // 5. Verify signature
        if (
            !$receivedSignature ||
            !hash_equals($expectedSignature, $receivedSignature)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid payment signature.'
            ], 401);
        }

        // 6. Validate webhook data
        $validator = Validator::make($request->all(), [
            'order_number' => 'required|string',
            'transaction_id' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {

            $result = DB::transaction(function () use ($request) {

                // 7. Find order and lock its row
                $order = Order::where(
                    'order_number',
                    $request->order_number
                )
                ->lockForUpdate()
                ->first();

                if (!$order) {
                    return [
                        'status' => 404,
                        'body' => [
                            'success' => false,
                            'message' => 'Order not found.'
                        ]
                    ];
                }

                // 8. Check duplicate transaction
                if ($order->transaction_id === $request->transaction_id) {
                    return [
                        'status' => 200,
                        'body' => [
                            'success' => true,
                            'message' => 'Payment already processed.',
                            'data' => [
                                'order_number' => $order->order_number,
                                'status' => $order->status
                            ]
                        ]
                    ];
                }

                // 9. Prevent another transaction from paying
                // an order that is already paid
                if ($order->status === 'paid') {
                    return [
                        'status' => 409,
                        'body' => [
                            'success' => false,
                            'message' => 'Order has already been paid.'
                        ]
                    ];
                }

                // 10. Only pending orders can be paid
                if ($order->status !== 'pending') {
                    return [
                        'status' => 422,
                        'body' => [
                            'success' => false,
                            'message' => 'Order cannot be paid in its current status.'
                        ]
                    ];
                }

                // 11. Update payment details
                $order->update([
                    'transaction_id' => $request->transaction_id,
                    'status' => 'paid',
                ]);

                return [
                    'status' => 200,
                    'body' => [
                        'success' => true,
                        'message' => 'Payment processed successfully.',
                        'data' => [
                            'order_number' => $order->order_number,
                            'transaction_id' => $order->transaction_id,
                            'status' => $order->status
                        ]
                    ]
                ];
            });

            return response()->json(
                $result['body'],
                $result['status']
            );

        } catch (\Throwable $e) {

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to process payment webhook.'
            ], 500);
        }
    }
}
