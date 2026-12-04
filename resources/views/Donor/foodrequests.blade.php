@extends('layouts.Donormaster')

@section('content')

    <style>
        .requests-container {
            padding: 20px;
        }

        .requests-header {
            margin-bottom: 25px;
        }

        .requests-header h2 {
            font-weight: 700;
            color: #263238;
            margin-bottom: 8px;
        }

        .requests-header p {
            color: #6c757d;
            margin-bottom: 0;
        }

        .requests-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .08);
            margin-bottom: 25px;
        }

        .table-responsive {
            overflow-x: auto;
            width: 100%;
        }

        .requests-table {
            width: 100%;
            min-width: 1650px;
            border-collapse: collapse;
            margin-bottom: 0;
        }

        .requests-table thead th {
            background: #f1f5f9;
            color: #334155;
            font-size: 13px;
            font-weight: 700;
            padding: 14px 12px;
            white-space: nowrap;
            border-bottom: 2px solid #dee2e6;
        }

        .requests-table tbody td {
            padding: 14px 12px;
            font-size: 13px;
            color: #495057;
            vertical-align: middle;
            border-bottom: 1px solid #edf0f2;
            white-space: nowrap;
        }

        .requests-table tbody tr:hover {
            background: #f8fafc;
        }

        .amount,
        .donor-balance {
            font-weight: 700;
            color: #198754 !important;
        }

        .commission {
            font-weight: 600;
            color: #dc3545 !important;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
        }

        .status-pending,
        .payment-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-accepted,
        .payment-paid {
            background: #d1e7dd;
            color: #0f5132;
        }

        .status-rejected {
            background: #f8d7da;
            color: #842029;
        }

        .payment-not-created {
            background: #e2e3e5;
            color: #41464b;
        }

        .action-buttons {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .action-buttons form {
            display: inline-block;
            margin: 0;
        }

        .btn-action {
            border: none;
            border-radius: 6px;
            padding: 7px 11px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-accept {
            background: #198754;
            color: #fff;
        }

        .btn-accept:hover {
            background: #146c43;
            color: #fff;
        }

        .btn-reject {
            background: #dc3545;
            color: #fff;
        }

        .btn-reject:hover {
            background: #bb2d3b;
            color: #fff;
        }

        .btn-disabled {
            background: #e9ecef;
            color: #6c757d;
        }

        .alert {
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 20px;
        }

        .empty-state {
            text-align: center;
            padding: 45px 20px;
            color: #6c757d;
        }

        .empty-state h5 {
            font-weight: 700;
            margin-bottom: 8px;
            color: #495057;
        }

        .commission-note {
            background: #f8f9fa;
            border-left: 4px solid #198754;
            border-radius: 6px;
            padding: 12px 15px;
            font-size: 13px;
            color: #495057;
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .requests-container {
                padding: 10px;
            }

            .requests-card {
                padding: 12px;
            }
        }
    </style>

    <div class="container-fluid requests-container">

        <div class="requests-header">
            <h2>Food Requests</h2>
            <p>View buyer requests, payment status, admin commission and your balance.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Please check the following:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="requests-card">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">All Food Requests</h5>
                <span class="badge bg-secondary">
                    Total Requests: {{ $requests->count() }}
                </span>
            </div>

            @if($requests->count() > 0)

                <div class="table-responsive">
                    <table class="requests-table">
                        <thead>
                            <tr>
                                <th>Request ID</th>
                                <th>Buyer Name</th>
                                <th>Buyer Type</th>
                                <th>Phone</th>
                                <th>Location</th>
                                <th>Food Name</th>
                                <th>Quantity</th>
                                <th>Total Amount</th>
                                <th>Admin Commission (5%)</th>
                                <th>Donor Balance (95%)</th>
                                <th>Payment Status</th>
                                <th>Request Date</th>
                                <th>Request Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($requests as $request)

                                @php
                                    $payment = $payments->get($request->request_id);
                                    $paymentStatus = $payment->payment_status ?? 'Not Created';
                                    $requestStatus = $request->status ?? 'Pending';

                                    $totalAmount = (float) ($request->total_amount ?? 0);
                                    $adminCommission = round($totalAmount * 0.05, 2);
                                    $donorBalance = round($totalAmount - $adminCommission, 2);
                                @endphp

                                <tr>
                                    <td>#{{ $request->request_id }}</td>

                                    <td>{{ $request->buyer->buyer_name ?? 'N/A' }}</td>

                                    <td>{{ $request->buyer->buyer_type ?? 'N/A' }}</td>

                                    <td>{{ $request->buyer->buyer_phone ?? 'N/A' }}</td>

                                    <td>{{ $request->buyer->location->location_name ?? 'N/A' }}</td>

                                    <td>{{ $request->food->food_name ?? 'N/A' }}</td>

                                    <td>{{ $request->request_quantity ?? 0 }}</td>

                                    <td class="amount">
                                        ₹{{ number_format($totalAmount, 2) }}
                                    </td>

                                    <td class="commission">
                                        ₹{{ number_format($adminCommission, 2) }}
                                    </td>

                                    <td class="donor-balance">
                                        ₹{{ number_format($donorBalance, 2) }}
                                    </td>

                                    <td>
                                        @if(strtolower($paymentStatus) === 'paid')
                                            <span class="status-badge payment-paid">Paid</span>
                                        @elseif(strtolower($paymentStatus) === 'pending')
                                            <span class="status-badge payment-pending">Pending</span>
                                        @else
                                            <span class="status-badge payment-not-created">
                                                {{ $paymentStatus }}
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($request->request_date)
                                            {{ \Carbon\Carbon::parse($request->request_date)->format('d-m-Y h:i A') }}
                                        @else
                                            N/A
                                        @endif
                                    </td>

                                    <td>
                                        @if(strtolower($requestStatus) === 'pending')
                                            <span class="status-badge status-pending">Pending</span>
                                        @elseif(strtolower($requestStatus) === 'accepted')
                                            <span class="status-badge status-accepted">Accepted</span>
                                        @elseif(strtolower($requestStatus) === 'rejected')
                                            <span class="status-badge status-rejected">Rejected</span>
                                        @else
                                            <span class="status-badge">{{ $requestStatus }}</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if(strtolower($requestStatus) === 'pending')

                                            <div class="action-buttons">

                                                {{-- Accept Button --}}
                                                <form method="POST"
                                                    action="{{ route('donor.food.request.accept', $request->request_id) }}">

                                                    @csrf
                                                    @method('PUT')

                                                    <button type="submit" class="btn-action btn-accept">
                                                        Accept
                                                    </button>

                                                </form>


                                                {{-- Reject Button --}}
                                                <form method="POST"
                                                    action="{{ route('donor.food.request.reject', $request->request_id) }}">

                                                    @csrf
                                                    @method('PUT')

                                                    <button type="submit" class="btn-action btn-reject">
                                                        Reject
                                                    </button>

                                                </form>

                                            </div>

                                        @else

                                            <span class="btn-action btn-disabled">
                                                No Action
                                            </span>

                                        @endif
                                    </td>
                                </tr>

                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else

                <div class="empty-state">
                    <h5>No Food Requests Found</h5>
                    <p class="mb-0">Buyer food requests will appear here.</p>
                </div>

            @endif

            <div class="commission-note">
                <strong>Payment Breakdown:</strong>
                Admin commission is calculated at 5% of the total amount.
                The donor balance is the remaining 95%.
                These amounts are displayed per request.
            </div>

        </div>
    </div>

@endsection