<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tbl_food;

class FoodReportController extends Controller
{
    public function index(Request $request)
    {
        $query = tbl_food::with('donor');

        // From Date
        if ($request->filled('from_date')) {
            $query->whereDate(
                'food_regdate',
                '>=',
                $request->from_date
            );
        }

        // To Date
        if ($request->filled('to_date')) {
            $query->whereDate(
                'food_regdate',
                '<=',
                $request->to_date
            );
        }

        // Veg / Non-Veg filter
        if ($request->filled('food_type')) {
            $query->where(
                'food_type',
                $request->food_type
            );
        }

        $foods = $query
            ->orderBy('food_regdate', 'desc')
            ->get();


        // Separate Veg and Non-Veg foods

        $vegFoods = $foods->filter(function ($food) {

            return strtolower(trim($food->food_type)) === 'veg';

        });


        $nonVegFoods = $foods->filter(function ($food) {

            return strtolower(trim($food->food_type)) === 'non-veg';

        });


        // Summary

        $totalFoods = $foods->count();

        $totalVegFoods = $vegFoods->count();

        $totalNonVegFoods = $nonVegFoods->count();


        // Total quantity

        $totalQuantity = $foods->sum('food_quantity');

        $vegQuantity = $vegFoods->sum('food_quantity');

        $nonVegQuantity = $nonVegFoods->sum('food_quantity');


        // Bar graph data

        $foodTypeLabels = [
            'Veg',
            'Non-Veg'
        ];

        $foodTypeQuantities = [
            $vegQuantity,
            $nonVegQuantity
        ];


        return view(
            'Admin.foodreport',
            compact(
                'foods',
                'vegFoods',
                'nonVegFoods',
                'totalFoods',
                'totalVegFoods',
                'totalNonVegFoods',
                'totalQuantity',
                'vegQuantity',
                'nonVegQuantity',
                'foodTypeLabels',
                'foodTypeQuantities'
            )
        );
    }
}