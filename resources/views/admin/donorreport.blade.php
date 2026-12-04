
@extends('layouts.Adminmaster')

@section('content')

<style>
    .donor-report {
        padding: 20px;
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
        font-weight: 700;
        margin-bottom: 6px;
    }

    .report-header p {
        color: #718096;
        margin: 0;
    }

    .summary-card {
        border: 0;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, .05);
        height: 100%;
    }

    .summary-card .card-body {
        padding: 20px;
    }

    .summary-label {
        color: #718096;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .summary-value {
        font-size: 25px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .report-panel {
        border: 0;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, .05);
        margin-bottom: 24px;
    }

    .report-panel .card-body {
        padding: 22px;
    }

    .report-title {
        font-weight: 700;
        margin-bottom: 5px;
    }

    .report-subtitle {
        color: #718096;
        font-size: 13px;
        margin-bottom: 18px;
    }

    .report-table th {
        white-space: nowrap;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .3px;
        vertical-align: middle;
    }

    .report-table td {
        vertical-align: middle;
        font-size: 13px;
    }

    .money {
        white-space: nowrap;
        font-weight: 600;
    }

    .commission {
        color: #b7791f;
    }

    .donor-share {
        color: #16805d;
    }

    .filter-card {
        border: 0;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, .05);
    }

    .filter-card label {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .top-donor-value {
        font-size: 28px;
        font-weight: 700;
        color: #16805d;
    }

    .empty-state {
        padding: 35px 15px !important;
        text-align: center;
        color: #718096;
    }

    @media (max-width: 768px) {
        .donor-report {
            padding: 12px;
        }

        .summary-value {
            font-size: 21px;
        }
    }

    @media print {
        @page {
            size: landscape;
            margin: 10mm;
        }

        .no-print,
        .sidebar,
        .main-sidebar,
        .navbar,
        nav,
        aside {
            display: none !important;
        }

        .donor-report {
            padding: 0;
        }

        .report-panel,
        .summary-card,
        .filter-card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
            break-inside: avoid;
        }

        .table-responsive {
            overflow: visible !important;
        }

        .report-table {
            width: 100%;
        }

        .report-table th,
        .report-table td {
            font-size: 9px;
            padding: 6px;
        }

        .report-table thead {
            display: table-header-group;
        }

        .report-table tr {
            break-inside: avoid;
        }

        canvas {
            max-width: 100% !important;
        }
    }
</style>

<div class="container-fluid donor-report">

    {{-- PAGE HEADER --}}
    <div class="report-header">
        <div>
            <h2>Donor Performance &amp; Contribution</h2>
            <p>
                Monitor donor sales, admin commission and donor earnings.
            </p>
        </div>

        <div class="no-print">
            <button type="button"
                    onclick="window.print()"
                    class="btn btn-dark">
                <i class="fas fa-print"></i> Print Report
            </button>
        </div>
    </div>

    {{-- DATE FILTER --}}
    <div class="card filter-card mb-4 no-print">
        <div class="card-body">
            <form method="GET"
                  action="{{ route('admin.donorreport') }}"
                  class="row g-3 align-items-end">

                <div class="col-md-4">
                    <label for="from_date">From Date</label>
                    <input type="date"
                           id="from_date"
                           name="from_date"
                           value="{{ $fromDate }}"
                           max="{{ date('Y-m-d') }}"
                           class="form-control">
                </div>

                <div class="col-md-4">
                    <label for="to_date">To Date</label>
                    <input type="date"
                           id="to_date"
                           name="to_date"
                           value="{{ $toDate }}"
                           min="{{ $fromDate }}"
                           max="{{ date('Y-m-d') }}"
                           class="form-control">
                </div>

                <div class="col-md-2">
                    <button type="submit"
                            class="btn btn-primary w-100">
                        <i class="fas fa-filter"></i> Apply
                    </button>
                </div>

                <div class="col-md-2">
                    <a href="{{ route('admin.donorreport') }}"
                       class="btn btn-outline-secondary w-100">
                        Reset
                    </a>
                </div>

            </form>
        </div>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-4 col-md-6">
            <div class="card summary-card">
                <div class="card-body">
                    <div class="summary-label">Total Registered Donors</div>
                    <div class="summary-value">
                        {{ number_format($totalDonors) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card summary-card">
                <div class="card-body">
                    <div class="summary-label">Food Items Listed</div>
                    <div class="summary-value">
                        {{ number_format($totalFoodItems) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card summary-card">
                <div class="card-body">
                    <div class="summary-label">Quantity Sold</div>
                    <div class="summary-value">
                        {{ number_format($totalQuantitySold) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card summary-card">
                <div class="card-body">
                    <div class="summary-label">Total Paid Sales</div>
                    <div class="summary-value">
                        ₹{{ number_format($totalSales, 2) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card summary-card">
                <div class="card-body">
                    <div class="summary-label">Admin Commission (5%)</div>
                    <div class="summary-value commission">
                        ₹{{ number_format($totalAdminCommission, 2) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card summary-card">
                <div class="card-body">
                    <div class="summary-label">Donor Share (95%)</div>
                    <div class="summary-value donor-share">
                        ₹{{ number_format($totalDonorShare, 2) }}
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- TOP DONOR --}}
    @if($topDonor)
        <div class="card report-panel">
            <div class="card-body">
                <div class="row align-items-center">

                    <div class="col-md-7">
                        <div class="report-subtitle mb-2">
                            <i class="fas fa-trophy"></i>
                            TOP PERFORMING DONOR
                        </div>

                        <h3 class="fw-bold">
                            {{ $topDonor['donor_name'] }}
                        </h3>

                        <p class="text-muted mb-0">
                            Highest paid sales in the selected period.
                        </p>
                    </div>

                    <div class="col-md-5 text-md-end mt-3 mt-md-0">
                        <div class="top-donor-value">
                            ₹{{ number_format($topDonor['sales'], 2) }}
                        </div>
                        <div class="text-muted small">Total Paid Sales</div>

                        <div class="mt-2">
                            <span class="commission fw-semibold">
                                Admin: ₹{{ number_format($topDonor['admin_commission'], 2) }}
                            </span>
                            <br>
                            <span class="donor-share fw-semibold">
                                Donor: ₹{{ number_format($topDonor['donor_share'], 2) }}
                            </span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    @endif

    {{-- DONOR SALES CHART --}}
    <div class="card report-panel">
        <div class="card-body">
            <h5 class="report-title">Donor Sales Comparison</h5>
            <p class="report-subtitle">
                Comparison based on paid payment records.
            </p>

            @if(count($donorChartLabels) > 0)
                <div style="height:350px; position:relative;">
                    <canvas id="donorSalesChart"></canvas>
                </div>
            @else
                <div class="empty-state">
                    No paid sales data is available for the selected period.
                </div>
            @endif
        </div>
    </div>

    {{-- DONOR PERFORMANCE TABLE --}}
    <div class="card report-panel">
        <div class="card-body">

            <h5 class="report-title">Donor Performance Ranking</h5>
            <p class="report-subtitle">
                Donors ranked by paid sales amount.
            </p>

            <div class="table-responsive">
                <table class="table table-hover table-bordered report-table">

                    <thead class="table-dark">
                        <tr>
                            <th>Rank</th>
                            <th>Donor ID</th>
                            <th>Donor Name</th>
                            <th>Food Items Sold</th>
                            <th>Quantity Sold</th>
                            <th>Paid Purchases</th>
                            <th>Sales Amount</th>
                            <th>Admin Commission (5%)</th>
                            <th>Donor Share (95%)</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($donorPerformance as $index => $donor)
                            <tr>
                                <td class="text-center">
                                    @if($index === 0)
                                        🥇
                                    @elseif($index === 1)
                                        🥈
                                    @elseif($index === 2)
                                        🥉
                                    @else
                                        {{ $index + 1 }}
                                    @endif
                                </td>

                                <td>{{ $donor['donor_id'] }}</td>

                                <td>
                                    <strong>{{ $donor['donor_name'] }}</strong>
                                </td>

                                <td>{{ number_format($donor['food_items']) }}</td>

                                <td>{{ number_format($donor['quantity_sold']) }}</td>

                                <td>{{ number_format($donor['paid_purchases']) }}</td>

                                <td class="money">
                                    ₹{{ number_format($donor['sales'], 2) }}
                                </td>

                                <td class="money commission">
                                    ₹{{ number_format($donor['admin_commission'], 2) }}
                                </td>

                                <td class="money donor-share">
                                    ₹{{ number_format($donor['donor_share'], 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="empty-state">
                                    No paid purchase records found for this period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    @if($donorPerformance->isNotEmpty())
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="6" class="text-end">
                                    Overall Paid Totals
                                </th>

                                <th class="money">
                                    ₹{{ number_format($totalSales, 2) }}
                                </th>

                                <th class="money commission">
                                    ₹{{ number_format($totalAdminCommission, 2) }}
                                </th>

                                <th class="money donor-share">
                                    ₹{{ number_format($totalDonorShare, 2) }}
                                </th>
                            </tr>
                        </tfoot>
                    @endif

                </table>
            </div>

            <div class="small text-muted mt-3">
                Only paid payments contribute to sales, commission and donor earnings.
                Donor-wise rows include payments linked to a valid food item and donor.
            </div>

        </div>
    </div>

    <div class="text-center text-muted mt-4 mb-3">
        <small>Surplus+ | Donor Performance &amp; Contribution Report</small>
    </div>

</div>

{{-- CHART --}}
@if(count($donorChartLabels) > 0)
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('donorSalesChart');

            if (!canvas) {
                return;
            }

            const labels = @json($donorChartLabels);
            const sales = @json($donorChartData);

            new Chart(canvas, {
                type: 'bar',

                data: {
                    labels: labels,

                    datasets: [{
                        label: 'Paid Sales (₹)',
                        data: sales,
                        borderWidth: 1,
                        borderRadius: 5
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {
                        legend: {
                            display: true
                        },

                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return '₹' + Number(context.raw)
                                        .toLocaleString('en-IN', {
                                            minimumFractionDigits: 2,
                                            maximumFractionDigits: 2
                                        });
                                }
                            }
                        }
                    },

                    scales: {
                        y: {
                            beginAtZero: true,

                            title: {
                                display: true,
                                text: 'Sales Amount (₹)'
                            }
                        },

                        x: {
                            title: {
                                display: true,
                                text: 'Donor'
                            }
                        }
                    }
                }
            });
        });
    </script>
@endif

@endsection
