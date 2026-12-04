<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tbl_donor;
use App\Models\tbl_food;
use App\Models\tbl_payment;

class DonorReportController extends Controller
{
    public function index(Request $request)
    {
        // Validate the date filters.
        $request->validate([
            'from_date' => ['nullable', 'date'],
            'to_date' => [
                'nullable',
                'date',
                'after_or_equal:from_date',
            ],
        ]);

        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        // Total registered donors.
        $totalDonors = tbl_donor::count();

        // Total food items registered within the selected period.
        $foodQuery = tbl_food::withTrashed();

        if ($fromDate) {
            $foodQuery->whereDate('food_regdate', '>=', $fromDate);
        }

        if ($toDate) {
            $foodQuery->whereDate('food_regdate', '<=', $toDate);
        }

        $totalFoodItems = $foodQuery->count();

        /*
         * Use payment records for sales and payment splitting.
         * Only Paid payments are included in completed sales.
         */
        $paymentQuery = tbl_payment::with([
            'purchaseRequest.food.donor',
        ])->where('payment_status', 'Paid');

        // Filter using the payment date.
        if ($fromDate) {
            $paymentQuery->whereDate('payment_date', '>=', $fromDate);
        }

        if ($toDate) {
            $paymentQuery->whereDate('payment_date', '<=', $toDate);
        }

        $paidPayments = $paymentQuery->get();

        // Overall paid sales.
        $totalQuantitySold = $paidPayments->sum(
            fn ($payment) => (int) (
                $payment->purchaseRequest?->request_quantity ?? 0
            )
        );

        $totalSales = round(
            $paidPayments->sum(
                fn ($payment) => (float) ($payment->total_amount ?? 0)
            ),
            2
        );

        /*
         * Use saved amounts from the payment record.
         * For older records without saved split amounts,
         * calculate the 5% / 95% split from the paid amount.
         */
        $getCommission = function ($payment) {
            $amount = (float) ($payment->total_amount ?? 0);

            if ($payment->admin_commission !== null) {
                return (float) $payment->admin_commission;
            }

            if (
                isset($payment->commission_amount) &&
                $payment->commission_amount !== null
            ) {
                return (float) $payment->commission_amount;
            }

            return round($amount * 0.05, 2);
        };

        $getDonorShare = function ($payment) use ($getCommission) {
            if (
                isset($payment->donor_amount) &&
                $payment->donor_amount !== null
            ) {
                return (float) $payment->donor_amount;
            }

            if (
                isset($payment->donor_share) &&
                $payment->donor_share !== null
            ) {
                return (float) $payment->donor_share;
            }

            $amount = (float) ($payment->total_amount ?? 0);

            // Match the saved-payment split calculation.
            return round($amount - $getCommission($payment), 2);
        };

        $totalAdminCommission = round(
            $paidPayments->sum(
                fn ($payment) => $getCommission($payment)
            ),
            2
        );

        $totalDonorShare = round(
            $paidPayments->sum(
                fn ($payment) => $getDonorShare($payment)
            ),
            2
        );

        /*
         * Group paid payments by donor.
         * Payments without a linked food or donor cannot be
         * assigned to a donor performance row.
         */
        $donorPerformance = $paidPayments
            ->filter(function ($payment) {
                return $payment->purchaseRequest !== null
                    && $payment->purchaseRequest->food !== null
                    && $payment->purchaseRequest->food->donor !== null;
            })
            ->groupBy(function ($payment) {
                return $payment->purchaseRequest
                    ->food
                    ->donor
                    ->donor_id;
            })
            ->map(function ($donorPayments) use (
                $getCommission,
                $getDonorShare
            ) {
                $firstPayment = $donorPayments->first();

                $donor = $firstPayment->purchaseRequest
                    ->food
                    ->donor;

                $foodIds = $donorPayments
                    ->map(fn ($payment) => $payment->purchaseRequest->food->food_id)
                    ->unique();

                return [
                    'donor_id' => $donor->donor_id,
                    'donor_name' => $donor->donor_name,

                    'food_items' => $foodIds->count(),

                    'quantity_sold' => $donorPayments->sum(
                        fn ($payment) => (int) (
                            $payment->purchaseRequest->request_quantity ?? 0
                        )
                    ),

                    'paid_purchases' => $donorPayments->count(),

                    'sales' => round(
                        $donorPayments->sum(
                            fn ($payment) => (float) (
                                $payment->total_amount ?? 0
                            )
                        ),
                        2
                    ),

                    'admin_commission' => round(
                        $donorPayments->sum(
                            fn ($payment) => $getCommission($payment)
                        ),
                        2
                    ),

                    'donor_share' => round(
                        $donorPayments->sum(
                            fn ($payment) => $getDonorShare($payment)
                        ),
                        2
                    ),
                ];
            })
            ->sortByDesc('sales')
            ->values();

        // Top-performing donor.
        $topDonor = $donorPerformance->first();

        // Chart data.
        $donorChartLabels = $donorPerformance
            ->pluck('donor_name')
            ->toArray();

        $donorChartData = $donorPerformance
            ->pluck('sales')
            ->toArray();

        return view('Admin.donorreport', compact(
            'totalDonors',
            'totalFoodItems',
            'totalQuantitySold',
            'totalSales',
            'totalAdminCommission',
            'totalDonorShare',
            'donorPerformance',
            'topDonor',
            'donorChartLabels',
            'donorChartData',
            'fromDate',
            'toDate'
        ));
    }
}
