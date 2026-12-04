@extends('layouts.Adminmaster')

@section('content')

<div class="container-fluid">

    <!-- =========================
         REPORT HEADER
    ========================== -->

    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h2 class="fw-bold mb-1">
                        SURPLUS+
                    </h2>

                    <h5 class="mb-1">
                        SURPLUS FOOD MANAGEMENT SYSTEM
                    </h5>

                    <h4 class="text-primary mb-0">
                        PURCHASE & SALES ANALYSIS REPORT
                    </h4>

                </div>

                <div class="text-end">

                    <p class="mb-1">
                        <strong>Generated On:</strong>
                    </p>

                    <p class="mb-0">
                        {{ now()->format('d-m-Y h:i A') }}
                    </p>

                    <button
                        onclick="window.print()"
                        class="btn btn-primary mt-2">

                        <i class="ti ti-printer"></i>
                        Print Report

                    </button>

                </div>

            </div>

        </div>

    </div>


    <!-- =========================
         FILTER SECTION
    ========================== -->

    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <h5 class="fw-bold mb-3">
                <i class="ti ti-filter"></i>
                Report Filters
            </h5>

            <form method="GET"
                  action="{{ route('purchase.report') }}">

                <div class="row">

                    <!-- From Date -->

                    <div class="col-md-3">

                        <label class="form-label">
                            From Date
                        </label>

                        <input
                            type="date"
                            name="from_date"
                            class="form-control"
                            value="{{ request('from_date') }}">

                    </div>


                    <!-- To Date -->

                    <div class="col-md-3">

                        <label class="form-label">
                            To Date
                        </label>

                        <input
                            type="date"
                            name="to_date"
                            class="form-control"
                            value="{{ request('to_date') }}">

                    </div>


                    <!-- Status -->

                    <div class="col-md-3">

                        <label class="form-label">
                            Purchase Status
                        </label>

                        <select
                            name="status"
                            class="form-control">

                            <option value="">
                                All Status
                            </option>

                            <option value="Pending"
                                {{ request('status') == 'Pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="Paid"
                                {{ request('status') == 'Paid' ? 'selected' : '' }}>
                                Paid
                            </option>

                        </select>

                    </div>


                    <!-- Buttons -->

                    <div class="col-md-3 d-flex align-items-end">

                        <button
                            type="submit"
                            class="btn btn-primary me-2">

                            <i class="ti ti-search"></i>
                            Apply

                        </button>

                        <a
                            href="{{ route('purchase.report') }}"
                            class="btn btn-secondary">

                            <i class="ti ti-refresh"></i>
                            Reset

                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>


    <!-- =========================
         SUMMARY CARDS
    ========================== -->

    <div class="row mb-4">


        <!-- Total Purchases -->

        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <p class="text-muted mb-1">
                                Total Purchases
                            </p>

                            <h3 class="fw-bold">
                                {{ $totalPurchases }}
                            </h3>

                        </div>

                        <div>

                            <i class="ti ti-shopping-cart"
                               style="font-size:40px;">
                            </i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- Pending -->

        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <p class="text-muted mb-1">
                                Pending Purchases
                            </p>

                            <h3 class="fw-bold">
                                {{ $pendingPurchases }}
                            </h3>

                        </div>

                        <div>

                            <i class="ti ti-clock"
                               style="font-size:40px;">
                            </i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- Paid -->

        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <p class="text-muted mb-1">
                                Successful Purchases
                            </p>

                            <h3 class="fw-bold">
                                {{ $paidPurchases }}
                            </h3>

                        </div>

                        <div>

                            <i class="ti ti-circle-check"
                               style="font-size:40px;">
                            </i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- Total Sales -->

        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <p class="text-muted mb-1">
                                Total Sales
                            </p>

                            <h3 class="fw-bold">
                                ₹{{ number_format($totalSales, 2) }}
                            </h3>

                        </div>

                        <div>

                            <i class="ti ti-currency-rupee"
                               style="font-size:40px;">
                            </i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- =========================
         CHART + SALES ANALYSIS
    ========================== -->

    <div class="row mb-4">


        <!-- PIE CHART -->

        <div class="col-md-7">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h5 class="fw-bold mb-3">
                        Purchase Status Analysis
                    </h5>

                    <div style="height:320px;">

                        <canvas id="purchaseStatusChart"></canvas>

                    </div>

                </div>

            </div>

        </div>


        <!-- SALES ANALYSIS -->

        <div class="col-md-5">

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h5 class="fw-bold mb-4">
                        Sales Performance
                    </h5>


                    <div class="mb-4">

                        <div class="d-flex justify-content-between">

                            <span>
                                Total Sales
                            </span>

                            <strong>
                                ₹{{ number_format($totalSales, 2) }}
                            </strong>

                        </div>

                        <hr>

                    </div>


                    <div class="mb-4">

                        <div class="d-flex justify-content-between">

                            <span>
                                Successful Purchases
                            </span>

                            <strong>
                                {{ $paidPurchases }}
                            </strong>

                        </div>

                        <hr>

                    </div>


                    <div class="mb-4">

                        <div class="d-flex justify-content-between">

                            <span>
                                Pending Purchases
                            </span>

                            <strong>
                                {{ $pendingPurchases }}
                            </strong>

                        </div>

                        <hr>

                    </div>


                    <div>

                        <div class="d-flex justify-content-between">

                            <span>
                                Average Purchase Value
                            </span>

                            <strong>
                                ₹{{ number_format($averagePurchaseValue, 2) }}
                            </strong>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- =========================
         TOP 5 PURCHASED FOODS
    ========================== -->

    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h5 class="fw-bold mb-0">

                    <i class="ti ti-trophy"></i>
                    Top 5 Most Purchased Foods

                </h5>

                <span class="badge bg-primary">
                    Based on Paid Purchases
                </span>

            </div>


            @if($topFoods->count() > 0)

                <div class="table-responsive">

                    <table class="table table-bordered align-middle">

                        <thead class="table-light">

                            <tr>

                                <th width="10%">
                                    Rank
                                </th>

                                <th>
                                    Food Name
                                </th>

                                <th>
                                    Quantity Purchased
                                </th>

                                <th>
                                    Sales Amount
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach($topFoods as $index => $topFood)

                                <tr>

                                    <td>

                                        @if($index == 0)

                                            🥇

                                        @elseif($index == 1)

                                            🥈

                                        @elseif($index == 2)

                                            🥉

                                        @else

                                            {{ $index + 1 }}

                                        @endif

                                    </td>


                                    <td class="fw-semibold">

                                        {{ $topFood['food_name'] }}

                                    </td>


                                    <td>

                                        {{ $topFood['quantity'] }}

                                    </td>


                                    <td>

                                        ₹{{ number_format($topFood['sales'], 2) }}

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="alert alert-info mb-0">

                    No paid purchases available for the selected filters.

                </div>

            @endif

        </div>

    </div>


    <!-- =========================
         DETAILED PURCHASE REPORT
    ========================== -->

    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <h5 class="fw-bold mb-3">
                Detailed Purchase Records
            </h5>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">

                        <tr>

                            <th>
                                Sl. No.
                            </th>

                            <th>
                                Request ID
                            </th>

                            <th>
                                Buyer
                            </th>

                            <th>
                                Food
                            </th>

                            <th>
                                Quantity
                            </th>

                            <th>
                                Amount
                            </th>

                            <th>
                                Request Date
                            </th>

                            <th>
                                Status
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($purchases as $index => $purchase)

                            <tr>

                                <td>
                                    {{ $index + 1 }}
                                </td>


                                <td>
                                    {{ $purchase->request_id }}
                                </td>


                                <td>

                                    {{ $purchase->buyer->buyer_name ?? 'N/A' }}

                                </td>


                                <td>

                                    {{ $purchase->food->food_name ?? 'N/A' }}

                                </td>


                                <td>

                                    {{ $purchase->request_quantity }}

                                </td>


                                <td>

                                    ₹{{ number_format($purchase->total_amount, 2) }}

                                </td>


                                <td>

                                    {{ $purchase->request_date
                                        ? \Carbon\Carbon::parse($purchase->request_date)->format('d-m-Y h:i A')
                                        : 'N/A'
                                    }}

                                </td>


                                <td>

                                    @if($purchase->status == 'Paid')

                                        <span class="badge bg-success">
                                            Paid
                                        </span>

                                    @else

                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8"
                                    class="text-center">

                                    No purchase records found.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    <!-- =========================
         REPORT FOOTER
    ========================== -->

    <div class="card shadow-sm mb-4">

        <div class="card-body text-center">

            <p class="mb-1 fw-semibold">
                SURPLUS+ | Surplus Food Management System
            </p>

            <small class="text-muted">
                Purchase and sales analysis generated from system records.
            </small>

        </div>

    </div>

</div>


<!-- =========================
     CHART.JS
========================== -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

    const purchaseStatusLabels = @json($purchaseStatusLabels);

    const purchaseStatusData = @json($purchaseStatusData);


    const ctx = document
        .getElementById('purchaseStatusChart')
        .getContext('2d');


    new Chart(ctx, {

        type: 'pie',

        data: {

            labels: purchaseStatusLabels,

            datasets: [{

                data: purchaseStatusData,

                borderWidth: 2

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {

                    position: 'bottom'

                },

                tooltip: {

                    callbacks: {

                        label: function(context) {

                            const value = context.raw;

                            return ' ' + context.label + ': ' + value + ' purchases';

                        }

                    }

                }

            }

        }

    });

</script>


<!-- =========================
     PRINT CSS
========================== -->

<style>

@media print {

    body {

        background: white !important;

    }

    .sidebar,
    .navbar,
    .header,
    .footer,
    button,
    .btn,
    form {

        display: none !important;

    }

    .container-fluid {

        width: 100% !important;

        margin: 0 !important;

        padding: 0 !important;

    }

    .card {

        box-shadow: none !important;

        border: 1px solid #ddd !important;

        break-inside: avoid;

    }

    table {

        width: 100% !important;

    }

    .table {

        font-size: 11px;

    }

    h2 {

        font-size: 24px;

    }

    h4 {

        font-size: 18px;

    }

}

</style>

@endsection