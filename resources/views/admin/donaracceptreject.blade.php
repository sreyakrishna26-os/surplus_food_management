
@extends('layouts.Adminmaster')

@section('content')

<div class="container-fluid py-4">

    <h4 class="fw-bold mb-4">
        Donor Details
    </h4>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ERROR MESSAGE --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning">
            {{ session('warning') }}
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">

        <div class="card-body">

            <h5 class="mb-4">
                {{ $donor->donor_name }}
            </h5>

            <p>
                <strong>Email:</strong>
                {{ $donor->donor_email ?? 'N/A' }}
            </p>

            <p>
                <strong>Phone:</strong>
                {{ $donor->donor_phone ?? 'N/A' }}
            </p>

            <p>
                <strong>Address:</strong>
                {{ $donor->donor_address ?? 'N/A' }}
            </p>

            <p>
                <strong>Registration Date:</strong>
                {{ $donor->reg_date ?? 'N/A' }}
            </p>

            <p>
                <strong>License Number:</strong>
                {{ $donor->license_number ?? 'N/A' }}
            </p>

            <p>
                <strong>Status:</strong>

                @if(($donor->status ?? '') === 'Pending')
<form action="{{ route('donor_accept', $donor->donor_id) }}"
      method="POST"
      style="display:inline;">
    @csrf
    @method('PUT')

    <button type="submit" class="btn btn-success">
        Accept
    </button>
</form>
<form action="{{ route('donor_reject', $donor->donor_id) }}"
      method="POST"
      style="display:inline;">
    @csrf
    @method('PUT')

    <button type="submit" class="btn btn-success">
Reject    </button>
</form>

                @elseif(($donor->status ?? '') === 'Active')
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-secondary">
                        {{ $donor->status ?? 'N/A' }}
                    </span>
                @endif
            </p>

            <hr class="my-4">

            {{-- REMOVE DONOR SECTION --}}
            @if(($donor->status ?? '') === 'Active')

                <div class="card border-danger mb-4">

                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-user-times me-2"></i>
                            Remove Donor
                        </h5>
                    </div>

                    <div class="card-body">

                        <p class="text-muted">
                            If a verified food safety issue or other
                            policy violation is identified, the admin
                            can deactivate this donor and notify them
                            of the reason.
                        </p>

                        <form
                            action="{{ route('admin.donor.remove', $donor->donor_id) }}"
                            method="POST"
                            onsubmit="return confirm('Are you sure you want to remove this donor? Their account will be deactivated and an email notification will be attempted.');"
                        >

                            @csrf

                            <div class="mb-3">

                                <label for="reason" class="form-label fw-bold">
                                    Reason for Removal
                                </label>

                                <select
                                    name="reason"
                                    id="reason"
                                    class="form-select @error('reason') is-invalid @enderror"
                                    required
                                >

                                    <option value="Food safety policy violation"
                                        {{ old('reason', 'Food safety policy violation') == 'Food safety policy violation' ? 'selected' : '' }}>
                                        Food safety policy violation
                                    </option>

                                    <option value="Expired or spoiled food supplied"
                                        {{ old('reason') == 'Expired or spoiled food supplied' ? 'selected' : '' }}>
                                        Expired or spoiled food supplied
                                    </option>

                                    <option value="Repeated verified food quality complaints"
                                        {{ old('reason') == 'Repeated verified food quality complaints' ? 'selected' : '' }}>
                                        Repeated verified food quality complaints
                                    </option>

                                    <option value="False or misleading food information"
                                        {{ old('reason') == 'False or misleading food information' ? 'selected' : '' }}>
                                        False or misleading food information
                                    </option>

                                    <option value="Food handling or storage violation"
                                        {{ old('reason') == 'Food handling or storage violation' ? 'selected' : '' }}>
                                        Food handling or storage violation
                                    </option>

                                    <option value="Other verified violation"
                                        {{ old('reason') == 'Other verified violation' ? 'selected' : '' }}>
                                        Other verified violation
                                    </option>

                                </select>

                                @error('reason')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="mb-3">

                                <label for="explanation" class="form-label fw-bold">
                                    Explanation to Donor
                                </label>

                                <textarea
                                    name="explanation"
                                    id="explanation"
                                    rows="4"
                                    minlength="10"
                                    maxlength="2000"
                                    class="form-control @error('explanation') is-invalid @enderror"
                                    placeholder="Enter the specific issue and explain why the donor is being removed."
                                    required
                                >{{ old('explanation') }}</textarea>

                                @error('explanation')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <small class="text-muted">
                                    This explanation will be included in
                                    the donor's email notification.
                                </small>

                            </div>

                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Removing the donor will deactivate their
                                account. Their existing records should
                                be preserved for reports and auditing.
                            </div>

                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-user-times me-1"></i>
                                Confirm Donor Removal
                            </button>

                        </form>

                    </div>

                </div>

            @else

    @if(($donor->status ?? '') === 'Removed')
        <div class="alert alert-danger">
            This donor has already been removed.
        </div>
    @else
        <div class="alert alert-info">
            The removal option is available only for active donors.
        </div>
    @endif

@endif

            <a href="{{ route('admin.donors') }}"
               class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>
                Back to Donors
            </a>

        </div>

    </div>

</div>

@endsection
