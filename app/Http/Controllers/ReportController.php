<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function topSellingProducts(Request $request)
    {
        // Validate date range
        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date_format:Y-m-d',
            'end_date' => 'required|date_format:Y-m-d|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Include the complete start and end dates
        $startDate = Carbon::parse($request->start_date)->startOfDay();
        $endDate = Carbon::parse($request->end_date)->endOfDay();

        // Single query: join orders and order items
        $products = DB::table('order_items as oi')
            ->join('order as o', 'o.id', '=', 'oi.order_id')
            ->where('o.status', 'paid')
            ->whereBetween('o.created_at', [$startDate, $endDate])
            ->select(
                'oi.product_id',
                'oi.product_name',
                DB::raw('SUM(oi.quantity) as total_quantity_sold')
            )
            ->groupBy('oi.product_id', 'oi.product_name')
            ->orderByDesc('total_quantity_sold')
            ->limit(5)
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Top selling products fetched successfully',
            'filters' => [
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ],
            'data' => $products
        ], 200);
    }
}
