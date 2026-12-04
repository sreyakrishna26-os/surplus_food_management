
@extends('layouts.Adminmaster')

@section('content')

<style>
    .payment-report {
        padding: 20px;
        color: #263238;
    }

    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 24px;
    }

    .report-header h2 {
        font-size: 25px;
        font-weight: 700;
        margin: 0 0 6px;
        color: #263238;
    }

    .report-header p {
        margin: 0;
        color: #718096;
        font-size: 14px;
    }

    .report-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .report-actions .btn {
        padding: 9px 15px;
        border-radius: 6px;
        font-weight: 600;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 25px;
    }

    .summary-card {
        background: #fff;
        border: 1px solid #e5eaf0;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.035);
        min-width: 0;
    }

    .summary-label {
        font-size: 13px;
        color: #718096;
        margin-bottom: 12px;
    }

    .summary-value {
        font-size: 23px;
        font-weight: 700;
        color: #263238;
        overflow-wrap: anywhere;
    }

    .summary-description {
        font-size: 12px;
        color: #8a94a6;
        margin-top: 8px;
    }

    .report-panel {
        background: #fff;
        border: 1px solid #e5eaf0;
        border-radius: 10px;
        margin-bottom: 24px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.035);
    }

    .panel-heading {
        padding: 18px 20px;
        border-bottom: 1px solid #e5eaf0;
    }

    .panel-heading h5 {
        font-size: 17px;
        font-weight: 700;
        margin: 0;
        color: #263238;
    }

    .panel-heading p {
        font-size: 13px;
        color: #718096;
        margin: 5px 0 0;
    }

    .filter-body {
        padding: 20px;
    }

    .filter-body label {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 7px;
        color: #4a5568;
    }

    .filter-body .form-control,
    .filter-body .form-select {
        min-height: 40px;
        border: 1px solid #dce3eb;
        border-radius: 6px;
        font-size: 14px;
    }

    .table-responsive {
        width: 100%;
    }

    .payment-table {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
        white-space: nowrap;
    }

    .payment-table thead th {
        background: #f5f7fa;
        color: #4a5568;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        padding: 14px 12px;
        border-bottom: 1px solid #e5eaf0;
    }

    .payment-table tbody td {
        padding: 14px 12px;
        font-size: 13px;
        border-bottom: 1px solid #edf0f4;
        vertical-align: middle;
    }

    .payment-table tbody tr:hover {
        background: #fafbfd;
    }

    .payment-table tbody tr:last-child td {
        border-bottom: none;
    }

    .payment-id {
        font-weight: 700;
        color: #344054;
    }

    .buyer-name,
    .food-name {
        font-weight: 600;
        color: #263238;
    }

    .secondary-text {
        display: block;
        color: #8a94a6;
        font-size: 11px;
        margin-top: 4px;
    }

    .amount {
        font-weight: 700;
        color: #263238;
    }

    .commission {
        color: #b7791f;
        font-weight: 600;
    }

    .donor-share {
        color: #16805d;
        font-weight: 600;
    }

    .payment-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .badge-paid {
        background: #e6f7ee;
        color: #18794e;
    }

    .badge-pending {
        background: #fff4d6;
        color: #956400;
    }

    .badge-failed,
    .badge-rejected {
        background: #fde8e8;
        color: #b42318;
    }

    .badge-other {
        background: #edf0f5;
        color: #475467;
    }

    .empty-state {
        padding: 45px 20px !important;
        text-align: center;
        color: #718096;
        white-space: normal;
    }

    .empty-state strong {
        display: block;
        font-size: 16px;
        color: #344054;
        margin-bottom: 6px;
    }

    .table-footer {
        padding: 15px 20px;
        background: #fafbfd;
        border-top: 1px solid #e5eaf0;
        color: #718096;
        font-size: 12px;
    }

    @media (max-width: 1200px) {
        .summary-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .payment-report {
            padding: 12px;
        }

        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .summary-card {
            padding: 15px;
        }

        .summary-value {
            font-size: 19px;
        }

        .report-header h2 {
            font-size: 21px;
        }
    }

    @media (max-width: 420px) {
        .summary-grid {
            grid-template-columns: 1fr;
        }
    }

    @media print {
        @page {
            size: landscape;
            margin: 10mm;
        }

        body {
            background: #fff !important;
        }

        .payment-report {
            padding: 0 !important;
        }

        .no-print,
        .sidebar,
        aside,
        nav,
        .main-sidebar,
        .navbar,
        header {
            display: none !important;
        }

        .summary-grid {
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 8px;
        }

        .summary-card,
        .report-panel {
            box-shadow: none !important;
            break-inside: avoid;
        }

        .summary-card {
            padding: 10px;
        }

        .summary-value {
            font-size: 16px;
        }

        .table-responsive {
            overflow: visible !important;
        }

        .payment-table {
            white-space: normal;
            font-size: 10px;
        }

        .payment-table thead th,
        .payment-table tbody td {
            padding: 7px 5px;
            font-size: 9px;
        }

        .payment-table thead {
            display: table-header-group;
        }

        .payment-table tr {
            break-inside: avoid;
        }
    }
</style>

@php
    $currency = function ($value) {
        return '₹' . number_format((float) ($value ?? 0), 2);
    };

    $paymentStatus = function ($payment) {
        return strtolower(trim((string) ($payment->payment_status ?? 'Unknown')));
    };

    $isPaid = function ($payment) use ($paymentStatus) {
        return $paymentStatus($payment) === 'paid';
    };

    $adminCommission = function ($payment) use ($isPaid) {
        if (!$isPaid($payment)) {
            return null;
        }

        $amount = (float) ($payment->total_amount ?? 0);

        return $payment->admin_commission
            ?? $payment->commission_amount
            ?? ($amount * 0.05);
    };

    $donorShare = function ($payment) use ($isPaid) {
        if (!$isPaid($payment)) {
            return null;
        }

        $amount = (float) ($payment->total_amount ?? 0);

        return $payment->donor_share
            ?? $payment->donor_amount
            ?? ($amount * 0.95);
    };
@endphp

<div class="payment-report">

    {{-- Page heading --}}
    <div class="report-header">
        <div>
            <h2>Payment Report</h2>
            <p>Monitor payments, admin commission and donor earnings.</p>
        </div>

        <div class="report-actions no-print">
            <button type="button"
                    class="btn btn-outline-secondary"
                    onclick="window.print()">
                <i class="fas fa-print"></i> Print Report
            </button>

            <a href="{{ route('payment.report') }}"
               class="btn btn-outline-primary">
                <i class="fas fa-sync-alt"></i> Reset
            </a>
        </div>
    </div>

    {{-- Summary cards --}}
    <div class="summary-grid">

        <div class="summary-card">
            <div class="summary-label">Total Payments</div>
            <div class="summary-value">
                {{ number_format((int) ($totalPayments ?? 0)) }}
            </div>
            <div class="summary-description">
                Payments matching the selected filters
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-label">Paid Payments</div>
            <div class="summary-value">
                {{ number_format((int) ($paidPayments ?? 0)) }}
            </div>
            <div class="summary-description">
                Successfully completed payments
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-label">Total Paid Amount</div>
            <div class="summary-value">
                {{ $currency($totalAmount ?? 0) }}
            </div>
            <div class="summary-description">
                Amount received from paid orders
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-label">Admin Commission (5%)</div>
            <div class="summary-value">
                {{ $currency($totalAdminCommission ?? 0) }}
            </div>
            <div class="summary-description">
                Commission on paid purchases
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-label">Donor Share (95%)</div>
            <div class="summary-value">
                {{ $currency($totalDonorShare ?? 0) }}
            </div>
            <div class="summary-description">
                Donor earnings from paid purchases
            </div>
        </div>

    </div>

    {{-- Filters --}}
    <div class="report-panel no-print">
        <div class="panel-heading">
            <h5>Filter Payments</h5>
            <p>Choose a date range or payment status to narrow the report.</p>
        </div>

        <div class="filter-body">
            <form action="{{ route('payment.report') }}"
                  method="GET">

                <div class="row align-items-end">

                    <div class="col-md-3 col-sm-6 mb-3">
                        <label for="from_date">From Date</label>
                        <input type="date"
                               id="from_date"
                               name="from_date"
                               class="form-control"
                               value="{{ request('from_date') }}"
                               max="{{ date('Y-m-d') }}">
                    </div>

                    <div class="col-md-3 col-sm-6 mb-3">
                        <label for="to_date">To Date</label>
                        <input type="date"
                               id="to_date"
                               name="to_date"
                               class="form-control"
                               value="{{ request('to_date') }}"
                               max="{{ date('Y-m-d') }}">
                    </div>

                    <div class="col-md-3 col-sm-6 mb-3">
                        <label for="status">Payment Status</label>
                        <select name="status"
                                id="status"
                                class="form-control">
                            <option value="">All Statuses</option>
                            <option value="Paid"
                                {{ request('status') === 'Paid' ? 'selected' : '' }}>
                                Paid
                            </option>
                            <option value="Pending"
                                {{ request('status') === 'Pending' ? 'selected' : '' }}>
                                Pending
                            </option>
                            <option value="Failed"
                                {{ request('status') === 'Failed' ? 'selected' : '' }}>
                                Failed
                            </option>
                            <option value="Rejected"
                                {{ request('status') === 'Rejected' ? 'selected' : '' }}>
                                Rejected
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 col-sm-6 mb-3">
                        <button type="submit"
                                class="btn btn-primary btn-block">
                            <i class="fas fa-filter"></i> Apply Filters
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Payment table --}}
    <div class="report-panel">

        <div class="panel-heading">
            <h5>Payment Transactions</h5>
            <p>Detailed payment information and the distribution of paid amounts.</p>
        </div>

        <div class="table-responsive">
            <table class="payment-table">

                <thead>
                    <tr>
                        <th>Payment ID</th>
                        <th>Request ID</th>
                        <th>Buyer</th>
                        <th>Food Item</th>
                        <th>Amount</th>
                        <th>Admin Commission (5%)</th>
                        <th>Donor Share (95%)</th>
                        <th>Payment Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($payments as $payment)

                        @php
                            $status = $paymentStatus($payment);

                            $statusClass = match ($status) {
                                'paid' => 'badge-paid',
                                'pending' => 'badge-pending',
                                'failed', 'rejected' => 'badge-failed',
                                default => 'badge-other',
                            };

                            $request = $payment->purchaseRequest;
                            $buyer = $request?->buyer;
                            $food = $request?->food;

                            $amount = (float) ($payment->total_amount ?? 0);
                            $commission = $adminCommission($payment);
                            $share = $donorShare($payment);
                        @endphp

                        <tr>
                            <td>
                                <span class="payment-id">
                                    #{{ $payment->payment_id ?? '—' }}
                                </span>
                            </td>

                            <td>
                                {{ $payment->request_id ?? '—' }}
                            </td>

                            <td>
                                <span class="buyer-name">
                                    {{ $buyer->buyer_name ?? 'Buyer unavailable' }}
                                </span>
                            </td>

                            <td>
                                <span class="food-name">
                                    {{ $food->food_name ?? 'Food unavailable' }}
                                </span>
                            </td>

                            <td>
                                <span class="amount">
                                    {{ $currency($amount) }}
                                </span>
                            </td>

                            <td>
                                @if ($commission !== null)
                                    <span class="commission">
                                        {{ $currency($commission) }}
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                    <span class="secondary-text">Not yet earned</span>
                                @endif
                            </td>

                            <td>
                                @if ($share !== null)
                                    <span class="donor-share">
                                        {{ $currency($share) }}
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                    <span class="secondary-text">Not yet payable</span>
                                @endif
                            </td>

                            <td>
                                @if ($payment->payment_date)
                                    {{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            <td>
                                <span class="payment-badge {{ $statusClass }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="empty-state">
                                <strong>No payment records found</strong>
                                No payments match your selected filters.
                                Try changing the date range or payment status.
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="table-footer">
            Showing {{ count($payments) }} payment record(s).
            Commission and donor share are displayed only for paid payments.
        </div>

    </div>

</div>

@endsection
