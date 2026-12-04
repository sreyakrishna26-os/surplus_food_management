<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tbl_payment;

class PaymentReportController extends Controller
{
    public function index(Request $request)
    {
        $query = tbl_payment::with([
            'purchaseRequest.buyer',
            'purchaseRequest.food'
        ]);

        // From Date
        if ($request->filled('from_date')) {
            $query->whereDate(
                'payment_date',
                '>=',
                $request->from_date
            );
        }

        // To Date
        if ($request->filled('to_date')) {
            $query->whereDate(
                'payment_date',
                '<=',
                $request->to_date
            );
        }

        // Payment Status
        if ($request->filled('status')) {
            $query->where(
                'payment_status',
                $request->status
            );
        }

        $payments = $query
            ->orderBy('payment_date', 'desc')
            ->get();

        // Total payment records matching the filters
        $totalPayments = $payments->count();

        // Paid records only
        $paidPaymentRecords = $payments->where(
            'payment_status',
            'Paid'
        );

        $paidPayments = $paidPaymentRecords->count();

        // Total amount paid by buyers
        $totalAmount = $paidPaymentRecords->sum(
            'total_amount'
        );

        // Calculate commission and donor share.
        // Use saved values when available.
        // For older paid records, use the 5% rule.
        $totalAdminCommission = $paidPaymentRecords->sum(
            function ($payment) {
                if ($payment->admin_commission !== null) {
                    return (float) $payment->admin_commission;
                }

                return round(
                    (float) $payment->total_amount * 0.05,
                    2
                );
            }
        );

        $totalDonorShare = $paidPaymentRecords->sum(
            function ($payment) {
                if ($payment->donor_amount !== null) {
                    return (float) $payment->donor_amount;
                }

                $amount = (float) $payment->total_amount;

                $commission = round($amount * 0.05, 2);

                return round($amount - $commission, 2);
            }
        );

        return view(
            'Admin.paymentreport',
            compact(
                'payments',
                'totalPayments',
                'paidPayments',
                'totalAmount',
                'totalAdminCommission',
                'totalDonorShare'
            )
        );
    }
}
