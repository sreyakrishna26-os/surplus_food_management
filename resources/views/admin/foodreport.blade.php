@extends('layouts.Adminmaster')

@section('content')

<div class="container-fluid mt-4">

    <div class="card shadow-sm">

        <div class="card-body">


            {{-- ========================================= --}}
            {{-- REPORT HEADER --}}
            {{-- ========================================= --}}

            <div class="text-center mb-4">

                <h2 class="fw-bold mb-1">
                    SURPLUS+
                </h2>

                <h5 class="mb-1">
                    SURPLUS FOOD MANAGEMENT SYSTEM
                </h5>

                <h4 class="fw-bold mt-3">
                    FOOD REPORT
                </h4>

                <p class="text-muted mb-0">
                    Generated on:
                    {{ now()->format('d-m-Y h:i A') }}
                </p>

            </div>


            {{-- ========================================= --}}
            {{-- FILTER SECTION --}}
            {{-- ========================================= --}}

            <div class="card border mb-4">

                <div class="card-body">

                    <h5 class="fw-bold mb-3">
                        Report Filters
                    </h5>

                    <form method="GET"
                          action="{{ route('food.report') }}">

                        <div class="row g-3 align-items-end">


                            {{-- From Date --}}

                            <div class="col-md-3">

                                <label class="form-label fw-bold">
                                    From Date
                                </label>

                                <input type="date"
                                       name="from_date"
                                       class="form-control"
                                       value="{{ request('from_date') }}">

                            </div>


                            {{-- To Date --}}

                            <div class="col-md-3">

                                <label class="form-label fw-bold">
                                    To Date
                                </label>

                                <input type="date"
                                       name="to_date"
                                       class="form-control"
                                       value="{{ request('to_date') }}">

                            </div>


                            {{-- Food Type --}}

                            <div class="col-md-3">

                                <label class="form-label fw-bold">
                                    Food Type
                                </label>

                                <select name="food_type"
                                        class="form-select">

                                    <option value="">
                                        All
                                    </option>

                                    <option value="Veg"
                                        {{ request('food_type') == 'Veg' ? 'selected' : '' }}>
                                        Veg
                                    </option>

                                    <option value="Non-Veg"
                                        {{ request('food_type') == 'Non-Veg' ? 'selected' : '' }}>
                                        Non-Veg
                                    </option>

                                </select>

                            </div>


                            {{-- Buttons --}}

                            <div class="col-md-3">

                                <button type="submit"
                                        class="btn btn-primary me-2">

                                    <i class="ti ti-filter"></i>
                                    Filter

                                </button>


                                <a href="{{ route('food.report') }}"
                                   class="btn btn-secondary">

                                    Reset

                                </a>

                            </div>

                        </div>

                    </form>

                </div>

            </div>


            {{-- ========================================= --}}
            {{-- SUMMARY SECTION --}}
            {{-- ========================================= --}}

            <div class="row mb-4">


                {{-- Total Foods --}}

                <div class="col-md-3">

                    <div class="card border shadow-sm">

                        <div class="card-body text-center">

                            <h6 class="text-muted">
                                Total Food Items
                            </h6>

                            <h3 class="fw-bold">
                                {{ $totalFoods }}
                            </h3>

                        </div>

                    </div>

                </div>


                {{-- Veg Foods --}}

                <div class="col-md-3">

                    <div class="card border shadow-sm">

                        <div class="card-body text-center">

                            <h6 class="text-muted">
                                Veg Food Items
                            </h6>

                            <h3 class="fw-bold">
                                {{ $totalVegFoods }}
                            </h3>

                            <small class="text-muted">
                                Total Quantity:
                                {{ $vegQuantity }}
                            </small>

                        </div>

                    </div>

                </div>


                {{-- Non-Veg Foods --}}

                <div class="col-md-3">

                    <div class="card border shadow-sm">

                        <div class="card-body text-center">

                            <h6 class="text-muted">
                                Non-Veg Food Items
                            </h6>

                            <h3 class="fw-bold">
                                {{ $totalNonVegFoods }}
                            </h3>

                            <small class="text-muted">
                                Total Quantity:
                                {{ $nonVegQuantity }}
                            </small>

                        </div>

                    </div>

                </div>


                {{-- Total Quantity --}}

                <div class="col-md-3">

                    <div class="card border shadow-sm">

                        <div class="card-body text-center">

                            <h6 class="text-muted">
                                Total Quantity
                            </h6>

                            <h3 class="fw-bold">
                                {{ $totalQuantity }}
                            </h3>

                        </div>

                    </div>

                </div>

            </div>


            {{-- ========================================= --}}
            {{-- BAR GRAPH --}}
            {{-- ========================================= --}}

            <div class="card border shadow-sm mb-4">

                <div class="card-body">

                    <h5 class="fw-bold text-center mb-4">
                        Veg and Non-Veg Food Quantity Analysis
                    </h5>

                    <div style="height: 350px;">

                        <canvas id="foodTypeBarChart"></canvas>

                    </div>

                </div>

            </div>


            {{-- ========================================= --}}
            {{-- VEG FOOD DETAILS --}}
            {{-- ========================================= --}}

            @if(!request('food_type') ||
                request('food_type') == 'Veg')

                <div class="card border shadow-sm mb-4">

                    <div class="card-body">

                        <h5 class="fw-bold mb-3">
                            VEG FOOD DETAILS
                        </h5>


                        <div class="table-responsive">

                            <table class="table table-bordered
                                          table-striped align-middle">

                                <thead class="table-success">

                                    <tr>

                                        <th>Sl. No.</th>

                                        <th>Food ID</th>

                                        <th>Food Name</th>

                                        <th>Quantity</th>

                                        <th>Price</th>

                                        <th>Offer Price</th>

                                        <th>Expiry Date</th>

                                        <th>Donor</th>

                                        <th>Status</th>

                                    </tr>

                                </thead>


                                <tbody>

                                    @forelse($vegFoods as $index => $food)

                                        <tr>

                                            <td>
                                                {{ $index + 1 }}
                                            </td>

                                            <td>
                                                {{ $food->food_id }}
                                            </td>

                                            <td class="fw-semibold">
                                                {{ $food->food_name }}
                                            </td>

                                            <td>
                                                {{ $food->food_quantity }}
                                            </td>

                                            <td>
                                                ₹{{ number_format($food->food_price, 2) }}
                                            </td>

                                            <td>
                                                ₹{{ number_format($food->food_offerprice, 2) }}
                                            </td>

                                            <td>
                                                {{ $food->food_expiry_date }}
                                            </td>

                                            <td>
                                                {{ $food->donor->name ?? 'N/A' }}
                                            </td>

                                            <td>

                                                @if($food->status == 'Active')

                                                    <span class="badge bg-success">
                                                        Active
                                                    </span>

                                                @else

                                                    <span class="badge bg-danger">
                                                        {{ $food->status }}
                                                    </span>

                                                @endif

                                            </td>

                                        </tr>

                                    @empty

                                        <tr>

                                            <td colspan="9"
                                                class="text-center">

                                                No Veg food records found.

                                            </td>

                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            @endif


            {{-- ========================================= --}}
            {{-- NON-VEG FOOD DETAILS --}}
            {{-- ========================================= --}}

            @if(!request('food_type') ||
                request('food_type') == 'Non-Veg')

                <div class="card border shadow-sm mb-4">

                    <div class="card-body">

                        <h5 class="fw-bold mb-3">
                            NON-VEG FOOD DETAILS
                        </h5>


                        <div class="table-responsive">

                            <table class="table table-bordered
                                          table-striped align-middle">

                                <thead class="table-danger">

                                    <tr>

                                        <th>Sl. No.</th>

                                        <th>Food ID</th>

                                        <th>Food Name</th>

                                        <th>Quantity</th>

                                        <th>Price</th>

                                        <th>Offer Price</th>

                                        <th>Expiry Date</th>

                                        <th>Donor</th>

                                        <th>Status</th>

                                    </tr>

                                </thead>


                                <tbody>

                                    @forelse($nonVegFoods as $index => $food)

                                        <tr>

                                            <td>
                                                {{ $index + 1 }}
                                            </td>

                                            <td>
                                                {{ $food->food_id }}
                                            </td>

                                            <td class="fw-semibold">
                                                {{ $food->food_name }}
                                            </td>

                                            <td>
                                                {{ $food->food_quantity }}
                                            </td>

                                            <td>
                                                ₹{{ number_format($food->food_price, 2) }}
                                            </td>

                                            <td>
                                                ₹{{ number_format($food->food_offerprice, 2) }}
                                            </td>

                                            <td>
                                                {{ $food->food_expiry_date }}
                                            </td>

                                            <td>
                                                {{ $food->donor->name ?? 'N/A' }}
                                            </td>

                                            <td>

                                                @if($food->status == 'Active')

                                                    <span class="badge bg-success">
                                                        Active
                                                    </span>

                                                @else

                                                    <span class="badge bg-danger">
                                                        {{ $food->status }}
                                                    </span>

                                                @endif

                                            </td>

                                        </tr>

                                    @empty

                                        <tr>

                                            <td colspan="9"
                                                class="text-center">

                                                No Non-Veg food records found.

                                            </td>

                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            @endif


            {{-- ========================================= --}}
            {{-- PRINT BUTTON --}}
            {{-- ========================================= --}}

            <div class="text-end mt-4">

                <button onclick="window.print()"
                        class="btn btn-dark">

                    <i class="ti ti-printer"></i>
                    Print Report

                </button>

            </div>

        </div>

    </div>

</div>


{{-- ========================================= --}}
{{-- CHART.JS --}}
{{-- ========================================= --}}

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

    const foodTypeLabels =
        @json($foodTypeLabels);

    const foodTypeQuantities =
        @json($foodTypeQuantities);


    const ctx =
        document
            .getElementById('foodTypeBarChart')
            .getContext('2d');


    new Chart(ctx, {

        type: 'bar',

        data: {

            labels: foodTypeLabels,

            datasets: [

                {
                    label: 'Food Quantity',

                    data: foodTypeQuantities,

                    borderWidth: 1
                }

            ]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            scales: {

                y: {

                    beginAtZero: true,

                    title: {

                        display: true,

                        text: 'Total Quantity'

                    }

                },

                x: {

                    title: {

                        display: true,

                        text: 'Food Type'

                    }

                }

            },

            plugins: {

                legend: {

                    display: true

                }

            }

        }

    });

</script>


{{-- ========================================= --}}
{{-- PRINT STYLE --}}
{{-- ========================================= --}}

<style>

@media print {

    body {
        background: white !important;
    }

    .sidebar,
    .topbar,
    .navbar,
    form,
    button,
    .btn {
        display: none !important;
    }

    .card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }

    .container-fluid {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    table {
        font-size: 10px;
    }

    @page {
        size: landscape;
        margin: 10mm;
    }

}

</style>

@endsection