<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tbl_food;
use App\Models\tbl_donor;
use App\Models\tbl_purchaserequest;

class FoodInventoryReportController extends Controller
{
    public function index(Request $request)
    {
        // Date filters
        $fromDate = $request->from_date;
        $toDate = $request->to_date;

        // Donor filter
        $donorId = $request->donor_id;

        // Status filter
        $status = $request->status;

        /*
        |--------------------------------------------------------------------------
        | FOOD QUERY
        |--------------------------------------------------------------------------
        */

        $foodQuery = tbl_food::withTrashed()
            ->with('donor');

        // From date
        if ($fromDate) {
            $foodQuery->whereDate('food_regdate', '>=', $fromDate);
        }

        // To date
        if ($toDate) {
            $foodQuery->whereDate('food_regdate', '<=', $toDate);
        }

        // Donor filter
        if ($donorId) {
            $foodQuery->where('donor_id', $donorId);
        }

        // Status filter
        if ($status === 'Active') {

            $foodQuery->whereNull('deleted_at')
                      ->where('status', 'Active');

        } elseif ($status === 'Expired') {

            $foodQuery->whereNotNull('deleted_at');

        }

        $foods = $foodQuery
            ->orderBy('food_regdate', 'desc')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | PURCHASE DATA
        |--------------------------------------------------------------------------
        */

        $purchaseQuery = tbl_purchaserequest::where(
            'status',
            'Paid'
        );

        if ($fromDate) {
            $purchaseQuery->whereDate(
                'request_date',
                '>=',
                $fromDate
            );
        }

        if ($toDate) {
            $purchaseQuery->whereDate(
                'request_date',
                '<=',
                $toDate
            );
        }

        $paidPurchases = $purchaseQuery->get();


        /*
        |--------------------------------------------------------------------------
        | SUMMARY
        |--------------------------------------------------------------------------
        */

        $totalFoodItems = $foods->count();

        $activeFoodItems = $foods
            ->whereNull('deleted_at')
            ->where('status', 'Active')
            ->count();

        $expiredFoodItems = $foods
            ->whereNotNull('deleted_at')
            ->count();

        $totalQuantityListed = $foods->sum('food_quantity');

        $totalQuantitySold = $paidPurchases
            ->sum('request_quantity');

        $remainingQuantity =
            $totalQuantityListed - $totalQuantitySold;


        /*
        |--------------------------------------------------------------------------
        | DONORS
        |--------------------------------------------------------------------------
        */

        $donors = tbl_donor::orderBy(
            'donor_name'
        )->get();


        /*
        |--------------------------------------------------------------------------
        | FOOD DETAILS
        |--------------------------------------------------------------------------
        */

        $foodReport = $foods->map(function ($food) use ($paidPurchases) {

            $soldQuantity = $paidPurchases
                ->where('food_id', $food->food_id)
                ->sum('request_quantity');

            $remainingQuantity =
                max(
                    0,
                    $food->food_quantity - $soldQuantity
                );

            if ($food->deleted_at) {

                $foodStatus = 'Expired';

            } elseif ($remainingQuantity <= 0) {

                $foodStatus = 'Sold Out';

            } else {

                $foodStatus = 'Active';
            }

            return [
                'food_id' => $food->food_id,

                'food_name' => $food->food_name,

                'donor_name' => $food->donor
                    ? $food->donor->donor_name
                    : 'Unknown',

                'quantity_listed' =>
                    $food->food_quantity,

                'quantity_sold' =>
                    $soldQuantity,

                'quantity_remaining' =>
                    $remainingQuantity,

                'price' =>
                    $food->food_offerprice
                    ?? $food->food_price,

                'registered_at' =>
                    $food->food_regdate,

                'expiry_at' =>
                    $food->food_regdate
                        ? $food->food_regdate
                            ->copy()
                            ->addMinutes(90)
                        : null,

                'status' =>
                    $foodStatus,
            ];
        });


        /*
        |--------------------------------------------------------------------------
        | CHART DATA
        |--------------------------------------------------------------------------
        */

        $foodChartLabels = $foodReport
            ->pluck('food_name')
            ->values()
            ->toArray();

        $listedChartData = $foodReport
            ->pluck('quantity_listed')
            ->values()
            ->toArray();

        $soldChartData = $foodReport
            ->pluck('quantity_sold')
            ->values()
            ->toArray();

        $remainingChartData = $foodReport
            ->pluck('quantity_remaining')
            ->values()
            ->toArray();


        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'Admin.foodinventoryreport',
            compact(
                'foods',
                'foodReport',
                'donors',

                'totalFoodItems',
                'activeFoodItems',
                'expiredFoodItems',
                'totalQuantityListed',
                'totalQuantitySold',
                'remainingQuantity',

                'foodChartLabels',
                'listedChartData',
                'soldChartData',
                'remainingChartData',

                'fromDate',
                'toDate',
                'donorId',
                'status'
            )
        );
    }
}