
@extends('layouts.Adminmaster')

@section('content')

<style>
.feedback-page {
    padding: 25px;
}

.feedback-header {
    background: linear-gradient(135deg, #087f5b, #39a900);
    color: white;
    padding: 28px;
    border-radius: 18px;
    margin-bottom: 25px;
}

.feedback-header h2 {
    font-weight: 700;
    margin-bottom: 8px;
}

.filter-card {
    background: white;
    padding: 22px;
    border-radius: 15px;
    box-shadow: 0 3px 15px rgba(0,0,0,.06);
    margin-bottom: 25px;
}

.feedback-card {
    background: white;
    border-radius: 16px;
    padding: 22px;
    margin-bottom: 18px;
    border: 1px solid #e9ecef;
    box-shadow: 0 3px 12px rgba(0,0,0,.04);
}

.feedback-card:hover {
    box-shadow: 0 6px 18px rgba(0,0,0,.09);
}

.feedback-top {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}

.feedback-name {
    color: #087f5b;
    font-weight: 700;
    font-size: 17px;
}

.feedback-stars {
    color: #f5a623;
    font-size: 21px;
    letter-spacing: 2px;
}

.feedback-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 15px;
    margin-top: 20px;
}

.detail-box {
    background: #f8faf9;
    padding: 13px;
    border-radius: 10px;
}

.detail-box small {
    display: block;
    color: #777;
    margin-bottom: 5px;
}

.detail-box strong {
    color: #333;
}

.feedback-comment {
    background: #f0faf4;
    border-left: 4px solid #39a900;
    padding: 14px;
    margin-top: 18px;
    border-radius: 8px;
}

.rating-label {
    color: #555;
    font-size: 13px;
}

.empty-feedback {
    background: white;
    padding: 45px 20px;
    text-align: center;
    border-radius: 15px;
    color: #777;
}

@media(max-width:576px) {
    .feedback-page {
        padding: 12px;
    }

    .feedback-header {
        padding: 20px;
    }
}
</style>

<div class="feedback-page">

    {{-- PAGE HEADER --}}
    <div class="feedback-header">
        <h2>
            <i class="fas fa-comments"></i>
            Buyer Feedback
        </h2>

        <p class="mb-0">
            View and monitor buyer feedback for every donor.
        </p>
    </div>


    {{-- DONOR FILTER --}}
    <div class="filter-card">

        <form action="{{ route('admin.feedback') }}" method="GET">

            <div class="row align-items-end">

                <div class="col-md-6">

                    <label class="form-label fw-bold">
                        Select Donor
                    </label>

                    <select name="donor_id" class="form-select">

                        <option value="">
                            All Donors
                        </option>

                        @foreach($donors as $donor)

                            <option value="{{ $donor->donor_id }}"
                                {{ $donorId == $donor->donor_id ? 'selected' : '' }}>

                                {{ $donor->donor_name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-6 mt-3 mt-md-0">

                    <button type="submit"
                        class="btn btn-success">

                        <i class="fas fa-filter"></i>
                        Filter Feedback

                    </button>

                    <a href="{{ route('admin.feedback') }}"
                        class="btn btn-secondary">

                        <i class="fas fa-redo"></i>
                        Reset

                    </a>

                </div>

            </div>

        </form>

    </div>


    {{-- FEEDBACK COUNT --}}
    <div class="mb-3">

        <h5 class="fw-bold">
            Total Feedback:
            <span class="text-success">
                {{ $feedbacks->count() }}
            </span>
        </h5>

    </div>


    {{-- FEEDBACK LIST --}}
    @forelse($feedbacks as $feedback)

        <div class="feedback-card">

            <div class="feedback-top">

                <div>

                    <div class="feedback-name">

                        <i class="fas fa-store"></i>

                        {{ $feedback->donor_name }}

                    </div>

                    <small class="text-muted">
                        Food: {{ $feedback->food_name }}
                    </small>

                </div>

                <div class="text-end">

                    <div class="feedback-stars">

                        @for($i = 1; $i <= 5; $i++)

                            @if($i <= $feedback->rating)
                                ★
                            @else
                                ☆
                            @endif

                        @endfor

                    </div>

                    <small class="text-muted">
                        {{ $feedback->rating }}/5 Overall Rating
                    </small>

                </div>

            </div>


            {{-- BUYER AND FOOD DETAILS --}}
            <div class="feedback-details">

                <div class="detail-box">

                    <small>Buyer Name</small>

                    <strong>
                        <i class="fas fa-user text-success"></i>
                        {{ $feedback->buyer_name }}
                    </strong>

                </div>


                <div class="detail-box">

                    <small>Food Name</small>

                    <strong>
                        {{ $feedback->food_name }}
                    </strong>

                </div>


                <div class="detail-box">

                    <small>Freshness</small>

                    <strong>
                        {{ $feedback->freshness_rating ?? 'Not provided' }}
                    </strong>

                </div>


                <div class="detail-box">

                    <small>Quality</small>

                    <strong>
                        {{ $feedback->quality_rating ?? 'Not provided' }}
                    </strong>

                </div>


                <div class="detail-box">

                    <small>Packaging</small>

                    <strong>
                        {{ $feedback->packaging_rating ?? 'Not provided' }}
                    </strong>

                </div>


                <div class="detail-box">

                    <small>Feedback Date</small>

                    <strong>
                        {{ \Carbon\Carbon::parse($feedback->feedback_date)->format('d M Y, h:i A') }}
                    </strong>

                </div>

            </div>


            {{-- COMMENTS --}}
            <div class="feedback-comment">

                <strong>
                    <i class="fas fa-comment-dots text-success"></i>
                    Buyer Comments
                </strong>

                <p class="mb-0 mt-2">

                    {{ $feedback->comments ?: 'No additional comments provided.' }}

                </p>

            </div>

        </div>

    @empty

        <div class="empty-feedback">

            <i class="fas fa-comment-slash fa-3x mb-3 text-secondary"></i>

            <h5>No Feedback Found</h5>

            <p class="mb-0">
                No buyer feedback is available for the selected donor.
            </p>

        </div>

    @endforelse

</div>

@endsection
