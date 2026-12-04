
@extends('layouts.Donormaster')

@section('content')

<style>
    .feedback-page {
        padding: 30px;
        background: #f7fbf4;
        min-height: 100vh;
    }

    .feedback-heading {
        color: #245c36;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .feedback-subtitle {
        color: #6b7280;
        margin-bottom: 25px;
    }

    .feedback-card {
        background: #fff;
        border-radius: 12px;
        padding: 22px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.06);
        margin-bottom: 20px;
        border: 1px solid #e5eadf;
    }

    .feedback-food {
        color: #245c36;
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .feedback-stars {
        color: #f4b400;
        font-size: 21px;
        letter-spacing: 2px;
    }

    .feedback-label {
        font-weight: 600;
        color: #374151;
    }

    .feedback-value {
        color: #4b5563;
        margin-bottom: 12px;
    }

    .feedback-comment {
        background: #f7fbf4;
        border-radius: 8px;
        padding: 12px;
        overflow-wrap: anywhere;
    }

    .feedback-date {
        color: #6b7280;
        font-size: 13px;
    }

    .empty-feedback {
        background: #fff;
        padding: 40px 20px;
        border-radius: 12px;
        text-align: center;
        border: 1px solid #e5eadf;
    }
</style>

<div class="feedback-page">

    <h2 class="feedback-heading">Buyer Feedback</h2>

    <p class="feedback-subtitle">
        View ratings and comments submitted by buyers for your food items.
    </p>

    @if ($feedbacks->isEmpty())

        <div class="empty-feedback">
            <h5>No feedback yet</h5>
            <p class="text-muted mb-0">
                Feedback from buyers who purchased your food will appear here.
            </p>
        </div>

    @else

        <div class="mb-3">
            <strong>Total feedback received:</strong>
            {{ $feedbacks->count() }}
        </div>

        @foreach ($feedbacks as $feedback)

            <div class="feedback-card">

                <div class="d-flex justify-content-between flex-wrap gap-2">

                    <div>
                        <div class="feedback-food">
                            {{ $feedback->food_name }}
                        </div>

                        <div class="text-muted mb-2">
                            Buyer: {{ $feedback->buyer_name }}
                        </div>
                    </div>

                    <div class="feedback-date">
                        Submitted:
                        {{ $feedback->feedback_date
                            ? \Carbon\Carbon::parse($feedback->feedback_date)->format('d M Y, h:i A')
                            : 'N/A' }}
                    </div>

                </div>

                <hr>

                <div class="mb-3">
                    <div class="feedback-label">Overall Rating</div>

                    <div class="feedback-stars">
                        @for ($i = 1; $i <= 5; $i++)
                            {{ $i <= (int) $feedback->rating ? '★' : '☆' }}
                        @endfor

                        <span class="text-dark fs-6">
                            {{ $feedback->rating }}/5
                        </span>
                    </div>
                </div>

                <div class="row">

                    <div class="col-md-4">
                        <div class="feedback-label">Freshness</div>
                        <div class="feedback-value">
                            {{ $feedback->freshness_rating }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="feedback-label">Food Quality</div>
                        <div class="feedback-value">
                            {{ $feedback->quality_rating }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="feedback-label">Packaging</div>
                        <div class="feedback-value">
                            {{ $feedback->packaging_rating }}
                        </div>
                    </div>

                </div>

                <div class="feedback-label mb-2">Buyer Comments</div>

                <div class="feedback-comment">
                    {{ $feedback->comments ?: 'No comments provided.' }}
                </div>

            </div>

        @endforeach

    @endif

</div>

@endsection
