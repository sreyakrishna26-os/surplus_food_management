@extends('layouts.Adminmaster')

@section('content')

<div class="container-fluid py-4">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">
                📦 Food Inventory & Expiry Report
            </h2>

            <p class="text-muted mb-0">
                Monitor food availability, sales quantity and expiry status.
            </p>
        </div>

        <div>
            <button onclick="window.print()" class="btn btn-dark">
                🖨 Print Report
            </button>
        </div>

    </div>


    {{-- FILTER SECTION --}}
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-body">

            <form method="GET"
                  action="{{ route('admin.foodinventoryreport') }}"
                  class="row g-3 align-items-end">

                {{-- FROM DATE --}}
                <div class="col-md-3">

                    <label class="form-label fw-semibold">
                        From Date
                    </label>

                    <input
                        type="date"
                        name="from_date"
                        value="{{ $fromDate }}"
                        class="form-control"
                    >

                </div>


                {{-- TO DATE --}}
                <div class="col-md-3">

                    <label class="form-label fw-semibold">
                        To Date
                    </label>

                    <input
                        type="date"
                        name="to_date"
                        value="{{ $toDate }}"
                        class="form-control"
                    >

                </div>


                {{-- DONOR --}}
                <div class="col-md-3">

                    <label class="form-label fw-semibold">
                        Donor
                    </label>

                    <select name="donor_id" class="form-select">

                        <option value="">
                            All Donors
                        </option>

                        @foreach($donors as $donor)

                            <option
                                value="{{ $donor->donor_id }}"
                                {{ $donorId == $donor->donor_id ? 'selected' : '' }}
                            >
                                {{ $donor->donor_name }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- STATUS --}}
                <div class="col-md-2">

                    <label class="form-label fw-semibold">
                        Status
                    </label>

                    <select name="status" class="form-select">

                        <option value="">
                            All
                        </option>

                        <option
                            value="Active"
                            {{ $status == 'Active' ? 'selected' : '' }}
                        >
                            Active
                        </option>

                        <option
                            value="Expired"
                            {{ $status == 'Expired' ? 'selected' : '' }}
                        >
                            Expired
                        </option>

                    </select>

                </div>


                {{-- APPLY --}}
                <div class="col-md-1">

                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                    >
                        🔍
                    </button>

                </div>

            </form>


            {{-- RESET --}}
            <div class="mt-3">

                <a
                    href="{{ route('admin.foodinventoryreport') }}"
                    class="btn btn-outline-secondary btn-sm"
                >
                    ↻ Reset Filters
                </a>

            </div>

        </div>

    </div>



    {{-- SUMMARY CARDS --}}
    <div class="row g-4 mb-4">


        {{-- TOTAL FOOD --}}
        <div class="col-md-4 col-lg-2">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <p class="text-muted mb-1">
                        Total Food Items
                    </p>

                    <h3 class="fw-bold mb-0">
                        {{ $totalFoodItems }}
                    </h3>

                </div>

            </div>

        </div>


        {{-- ACTIVE --}}
        <div class="col-md-4 col-lg-2">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <p class="text-muted mb-1">
                        Active Items
                    </p>

                    <h3 class="fw-bold text-success mb-0">
                        {{ $activeFoodItems }}
                    </h3>

                </div>

            </div>

        </div>


        {{-- EXPIRED --}}
        <div class="col-md-4 col-lg-2">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <p class="text-muted mb-1">
                        Expired Items
                    </p>

                    <h3 class="fw-bold text-danger mb-0">
                        {{ $expiredFoodItems }}
                    </h3>

                </div>

            </div>

        </div>


        {{-- LISTED QUANTITY --}}
        <div class="col-md-4 col-lg-2">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <p class="text-muted mb-1">
                        Quantity Listed
                    </p>

                    <h3 class="fw-bold mb-0">
                        {{ $totalQuantityListed }}
                    </h3>

                </div>

            </div>

        </div>


        {{-- SOLD --}}
        <div class="col-md-4 col-lg-2">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <p class="text-muted mb-1">
                        Quantity Sold
                    </p>

                    <h3 class="fw-bold text-primary mb-0">
                        {{ $totalQuantitySold }}
                    </h3>

                </div>

            </div>

        </div>


        {{-- REMAINING --}}
        <div class="col-md-4 col-lg-2">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <p class="text-muted mb-1">
                        Remaining Quantity
                    </p>

                    <h3 class="fw-bold text-warning mb-0">
                        {{ $remainingQuantity }}
                    </h3>

                </div>

            </div>

        </div>

    </div>



    {{-- INVENTORY CHART --}}
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-body">

            <div class="mb-3">

                <h5 class="fw-bold mb-1">
                    📊 Food Quantity Analysis
                </h5>

                <p class="text-muted mb-0">
                    Comparison of listed, sold and remaining food quantities.
                </p>

            </div>

            <div style="height: 350px;">

                <canvas id="foodInventoryChart"></canvas>

            </div>

        </div>

    </div>



    {{-- INVENTORY TABLE --}}
    <div class="card shadow-sm border-0">

        <div class="card-body">

            <div class="mb-3">

                <h5 class="fw-bold mb-1">
                    📋 Food Inventory Details
                </h5>

                <p class="text-muted mb-0">
                    Detailed food availability and expiry information.
                </p>

            </div>


            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th>#</th>

                            <th>Food</th>

                            <th>Donor</th>

                            <th>Listed Qty</th>

                            <th>Sold Qty</th>

                            <th>Remaining</th>

                            <th>Price</th>

                            <th>Registered</th>

                            <th>Expires</th>

                            <th>Status</th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($foodReport as $index => $food)

                            <tr>

                                <td>
                                    {{ $index + 1 }}
                                </td>


                                <td>
                                    <strong>
                                        {{ $food['food_name'] }}
                                    </strong>
                                </td>


                                <td>
                                    {{ $food['donor_name'] }}
                                </td>


                                <td>
                                    {{ $food['quantity_listed'] }}
                                </td>


                                <td>
                                    {{ $food['quantity_sold'] }}
                                </td>


                                <td>

                                    <strong>
                                        {{ $food['quantity_remaining'] }}
                                    </strong>

                                </td>


                                <td>

                                    ₹{{ number_format($food['price'], 2) }}

                                </td>


                                <td>

                                    @if($food['registered_at'])

                                        {{ $food['registered_at']->format('d-m-Y h:i A') }}

                                    @else

                                        -

                                    @endif

                                </td>


                                <td>

                                    @if($food['expiry_at'])

                                        {{ $food['expiry_at']->format('d-m-Y h:i A') }}

                                    @else

                                        -

                                    @endif

                                </td>


                                <td>

                                    @if($food['status'] == 'Active')

                                        <span class="badge bg-success">
                                            Active
                                        </span>

                                    @elseif($food['status'] == 'Expired')

                                        <span class="badge bg-danger">
                                            Expired
                                        </span>

                                    @else

                                        <span class="badge bg-secondary">
                                            Sold Out
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="10"
                                    class="text-center text-muted py-4"
                                >
                                    No food inventory records found.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>



    {{-- FOOTER --}}
    <div class="text-center text-muted mt-4">

        <small>
            Surplus+ | Food Inventory & Expiry Report
        </small>

    </div>

</div>



{{-- CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

    const foodLabels =
        @json($foodChartLabels);

    const listedData =
        @json($listedChartData);

    const soldData =
        @json($soldChartData);

    const remainingData =
        @json($remainingChartData);


    const ctx =
        document
            .getElementById('foodInventoryChart')
            .getContext('2d');


    new Chart(ctx, {

        type: 'bar',

        data: {

            labels: foodLabels,

            datasets: [

                {
                    label: 'Listed Quantity',
                    data: listedData,
                    borderWidth: 1
                },

                {
                    label: 'Sold Quantity',
                    data: soldData,
                    borderWidth: 1
                },

                {
                    label: 'Remaining Quantity',
                    data: remainingData,
                    borderWidth: 1
                }

            ]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {
                    display: true
                }

            },

            scales: {

                y: {

                    beginAtZero: true,

                    title: {
                        display: true,
                        text: 'Quantity'
                    }

                },

                x: {

                    title: {
                        display: true,
                        text: 'Food Items'
                    }

                }

            }

        }

    });

</script>



{{-- PRINT STYLE --}}
<style>

@media print {

    .btn,
    form {
        display: none !important;
    }

    body {
        background: white !important;
    }

    .card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }

    canvas {
        max-height: 350px !important;
    }

}

</style>

@endsection