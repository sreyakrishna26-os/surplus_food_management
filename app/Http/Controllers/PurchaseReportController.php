<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tbl_purchaserequest;

class PurchaseReportController extends Controller
{
    public function index(Request $request)
    {
        // Get all purchase requests
        $query = tbl_purchaserequest::with([
            'buyer',
            'food'
        ]);

        // From Date Filter
        if ($request->filled('from_date')) {
            $query->whereDate(
                'request_date',
                '>=',
                $request->from_date
            );
        }

        // To Date Filter
        if ($request->filled('to_date')) {
            $query->whereDate(
                'request_date',
                '<=',
                $request->to_date
            );
        }

        // Purchase Status Filter
        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->status
            );
        }

        // Get purchases
        $purchases = $query
            ->orderBy('request_date', 'desc')
            ->get();

        // -----------------------------
        // SUMMARY
        // -----------------------------

        $totalPurchases = $purchases->count();

        $pendingPurchases = $purchases
            ->where('status', 'Pending')
            ->count();

        $paidPurchases = $purchases
            ->where('status', 'Paid')
            ->count();

        $totalSales = $purchases
            ->where('status', 'Paid')
            ->sum('total_amount');

        // Average purchase value
        $averagePurchaseValue = $paidPurchases > 0
            ? $totalSales / $paidPurchases
            : 0;

        // -----------------------------
        // PIE CHART DATA
        // -----------------------------

        $purchaseStatusLabels = [
            'Pending',
            'Paid'
        ];

        $purchaseStatusData = [
            $pendingPurchases,
            $paidPurchases
        ];

        // -----------------------------
        // TOP 5 PURCHASED FOODS
        // -----------------------------


$topFoods = $purchases
    ->where('status', 'Paid')
    ->groupBy('food_id')
    ->map(function ($foodPurchases) {

        $firstPurchase = $foodPurchases->first();

        return [
            'food_name' => optional($firstPurchase->food)->food_name
                ?? 'Food ID ' . $firstPurchase->food_id,

            'quantity' => $foodPurchases->sum('request_quantity'),

            'sales' => $foodPurchases->sum('total_amount')
        ];
    })
    ->sortByDesc('quantity')
    ->take(5)
    ->values();
        return view(
            'Admin.purchasereport',
            compact(
                'purchases',
                'totalPurchases',
                'pendingPurchases',
                'paidPurchases',
                'totalSales',
                'averagePurchaseValue',
                'purchaseStatusLabels',
                'purchaseStatusData',
                'topFoods'
            )
        );
    }
}