@extends('layouts.Buyermaster')

@section('content')

<style>
   
/* ==========================================
   SURPLUS+ PREMIUM FEEDBACK PAGE
========================================== */

.feedback-page {
    background: linear-gradient(135deg, #f3f8f3 0%, #f8faf8 55%, #edf6ef 100%);
    min-height: 650px;
    padding: 48px 18px 65px;
}

/* Main card */

.feedback-card {
    max-width: 850px;
    margin: 0 auto;
    background: #ffffff;
    border: 1px solid #e5ece6;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 12px 35px rgba(31, 70, 42, 0.09);
    transition: box-shadow 0.25s ease;
}

/* Header */

.feedback-header {
    position: relative;
    background: linear-gradient(120deg, #168443 0%, #24a456 65%, #2bb568 100%);
    color: #ffffff;
    padding: 27px 32px;
    border-bottom: none;
    overflow: hidden;
}

.feedback-header::after {
    content: "\f005";
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
    position: absolute;
    right: 34px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 65px;
    color: rgba(255, 255, 255, 0.10);
    pointer-events: none;
}

.feedback-header h4 {
    position: relative;
    z-index: 1;
    font-size: 23px;
    font-weight: 700;
    margin: 0;
    letter-spacing: 0.1px;
}

/* Content spacing */

.feedback-body {
    padding: 32px;
}

/* Food information */

.food-info-card {
    position: relative;
    background: linear-gradient(120deg, #f0faf2, #f8fcf8);
    border: 1px solid #d9eddd;
    border-left: 4px solid #27a653;
    border-radius: 12px;
    padding: 23px 24px;
    margin-bottom: 28px;
}

.food-info-title {
    color: #1c3d27;
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 15px;
}

.food-info-details {
    display: flex;
    flex-wrap: wrap;
    gap: 12px 30px;
}

.food-info-details p {
    margin: 0;
    color: #68776b;
    font-size: 14px;
    line-height: 1.7;
}

.food-info-details p i {
    color: #269650;
}

.food-info-details strong {
    color: #344b3a;
    font-weight: 600;
}

/* Rating section */

.feedback-rating-section {
    background: #ffffff;
    border: 1px solid #e2eae3;
    border-radius: 13px;
    padding: 24px;
    margin-bottom: 22px;
    box-shadow: 0 3px 12px rgba(35, 70, 44, 0.025);
}

.feedback-section-title {
    font-size: 18px;
    font-weight: 700;
    color: #24392a;
    margin-bottom: 23px;
    padding-bottom: 15px;
    border-bottom: 1px solid #edf1ed;
}

.rating-group {
    background: #fbfdfb;
    border: 1px solid #edf2ed;
    border-radius: 10px;
    padding: 16px 18px;
    margin-bottom: 13px;
    transition: border-color 0.2s ease, background 0.2s ease;
}

.rating-group:hover {
    background: #f7fbf7;
    border-color: #d9eadc;
}

.rating-group:last-child {
    margin-bottom: 0;
}

.rating-label {
    display: block;
    color: #2c3d30;
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 11px;
}

.required-star {
    color: #dc3545;
}

.rating-help {
    display: block;
    color: #7c897f;
    font-size: 12px;
    margin-top: 8px;
}

/* Interactive stars */

.star-rating {
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.star-option {
    position: relative;
    display: inline-flex;
    cursor: pointer;
    margin: 0;
    line-height: 1;
}

.star-option input {
    position: absolute;
    width: 1px;
    height: 1px;
    opacity: 0;
    pointer-events: none;
}

.star-option .star-icon {
    display: inline-block;
    color: #d9dfda;
    font-size: 31px;
    line-height: 1.2;
    transition: color 0.18s ease, transform 0.18s ease;
    cursor: pointer;
}

.star-option:hover .star-icon {
    transform: scale(1.12);
    color: #f8bd48;
}

.star-option.is-active .star-icon {
    color: #f5ad28;
}

.star-option input:focus-visible + .star-icon {
    outline: 2px solid #159447;
    outline-offset: 4px;
    border-radius: 4px;
}

.rating-description {
    color: #647469;
    font-size: 13px;
    font-weight: 500;
    margin-left: 9px;
}

/* Comments */

.feedback-comments-section {
    margin-top: 27px;
    margin-bottom: 29px;
}

.feedback-comments-section .rating-label {
    margin-bottom: 12px;
}

.feedback-page .form-control {
    background: #ffffff;
    border: 1px solid #dce6de;
    border-radius: 10px;
    padding: 14px 16px;
    font-size: 14px;
    color: #344239;
    box-shadow: 0 2px 6px rgba(25, 55, 30, 0.02);
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.feedback-page .form-control:focus {
    border-color: #35a45a;
    box-shadow: 0 0 0 3px rgba(38, 166, 91, 0.11);
}

.feedback-page textarea.form-control {
    min-height: 130px;
    resize: vertical;
    line-height: 1.7;
}

.feedback-page .form-control::placeholder {
    color: #9ba69d;
}

/* Buttons */

.feedback-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    padding-top: 6px;
}

.feedback-page .btn {
    border-radius: 9px;
    padding: 12px 22px;
    font-size: 14px;
    font-weight: 600;
    transition: background 0.2s ease, box-shadow 0.2s ease,
                transform 0.2s ease;
}

.feedback-page .btn-back {
    background: #ffffff;
    border: 1px solid #d5dfd7;
    color: #526057;
}

.feedback-page .btn-back:hover {
    background: #f2f7f3;
    border-color: #b8cdbd;
    color: #25432e;
}

.feedback-page .btn-submit {
    background: linear-gradient(120deg, #188843, #24a456);
    border: 1px solid #218f49;
    color: #ffffff;
    min-width: 195px;
    box-shadow: 0 4px 10px rgba(28, 139, 68, 0.17);
}

.feedback-page .btn-submit:hover {
    background: linear-gradient(120deg, #126f35, #198844);
    border-color: #16793b;
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(28, 139, 68, 0.23);
}

/* Alerts */

.feedback-page .alert {
    border-radius: 10px;
    font-size: 14px;
    margin-bottom: 22px;
}

.feedback-page .alert ul {
    padding-left: 20px;
}

/* Responsive design */

@media (max-width: 576px) {
    .feedback-page {
        padding: 25px 10px 35px;
    }

    .feedback-card {
        border-radius: 13px;
    }

    .feedback-header {
        padding: 22px 20px;
    }

    .feedback-header h4 {
        font-size: 20px;
    }

    .feedback-header::after {
        right: 20px;
        font-size: 48px;
    }

    .feedback-body {
        padding: 20px 15px;
    }

    .food-info-card {
        padding: 18px 16px;
    }

    .food-info-title {
        font-size: 20px;
    }

    .food-info-details {
        flex-direction: column;
        gap: 9px;
    }

    .feedback-rating-section {
        padding: 17px 12px;
    }

    .feedback-section-title {
        font-size: 16px;
    }

    .rating-group {
        padding: 15px 12px;
    }

    .star-rating {
        gap: 6px;
    }

    .star-option .star-icon {
        font-size: 28px;
    }

    .rating-description {
        margin-left: 3px;
        font-size: 12px;
    }

    .feedback-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .feedback-actions .btn {
        width: 100%;
    }
}

</style>

<div class="feedback-page">

    <div class="feedback-card">

        {{-- HEADER --}}
        <div class="feedback-header">
            <h4>
                <i class="fas fa-star me-2"></i>
                Food Feedback
            </h4>
        </div>

        <div class="feedback-body">

            {{-- ERROR MESSAGES --}}
            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Please correct the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- FOOD INFORMATION --}}
            <div class="food-info-card">

                <div class="food-info-title">
                    <i class="fas fa-utensils me-2"
                       style="color: #159447;"></i>
                    {{ $purchaseRequest->food->food_name ?? 'Food item' }}
                </div>

                <div class="food-info-details">

                    <p>
                        <i class="fas fa-receipt me-2"></i>
                        Purchase Request ID:
                        <strong>{{ $purchaseRequest->request_id }}</strong>
                    </p>

                    <p>
                        <i class="fas fa-box me-2"></i>
                        Quantity purchased:
                        <strong>{{ $purchaseRequest->request_quantity }}</strong>
                    </p>

                </div>

            </div>

            {{-- FEEDBACK FORM --}}
            <form
                action="{{ route('buyer.feedback.store', $purchaseRequest->request_id) }}"
                method="POST"
            >
                @csrf

                {{-- RATINGS --}}
                <div class="feedback-rating-section">

                    <h5 class="feedback-section-title">
                        <i class="fas fa-star me-2"
                           style="color: #f5a623;"></i>
                        Rate Your Experience
                    </h5>

                    {{-- OVERALL RATING --}}
                    <div class="rating-group">

                        <label class="rating-label">
                            Overall Food Rating
                            <span class="required-star">*</span>
                        </label>

                        <div class="star-rating"
                             role="radiogroup"
                             aria-label="Overall Food Rating">

                            @for($i = 1; $i <= 5; $i++)
                                <label class="star-option">
                                    <input
                                        type="radio"
                                        name="rating"
                                        value="{{ $i }}"
                                        {{ (string) old('rating') === (string) $i ? 'checked' : '' }}
                                        required
                                        aria-label="{{ $i }} {{ $i === 1 ? 'star' : 'stars' }}"
                                    >
                                    <span class="star-icon"
                                          aria-hidden="true">&#9733;</span>
                                </label>
                            @endfor

                            <span class="rating-description"
                                  id="rating-description">
                                Select your rating
                            </span>

                        </div>

                        <small class="rating-help">
                            1 star = Poor, 5 stars = Excellent
                        </small>

                    </div>

                    <hr style="border-color: #e8eee9; margin: 22px 0;">

                    {{-- FRESHNESS --}}
                    <div class="rating-group">

                        <label class="rating-label">
                            Freshness
                            <span class="required-star">*</span>
                        </label>

                        <div class="star-rating"
                             role="radiogroup"
                             aria-label="Freshness">

                            @foreach([
                                1 => 'Poor',
                                2 => 'Average',
                                3 => 'Good',
                                4 => 'Excellent'
                            ] as $value => $option)

                                <label class="star-option">
                                    <input
                                        type="radio"
                                        name="freshness_rating"
                                        value="{{ $option }}"
                                        {{ old('freshness_rating') === $option ? 'checked' : '' }}
                                        required
                                        aria-label="{{ $option }}"
                                    >
                                    <span class="star-icon"
                                          aria-hidden="true">&#9733;</span>
                                </label>

                            @endforeach

                            <span class="rating-description"
                                  id="freshness_rating-description">
                                Select freshness
                            </span>

                        </div>

                    </div>

                    {{-- FOOD QUALITY --}}
                    <div class="rating-group">

                        <label class="rating-label">
                            Food Quality
                            <span class="required-star">*</span>
                        </label>

                        <div class="star-rating"
                             role="radiogroup"
                             aria-label="Food Quality">

                            @foreach([
                                1 => 'Poor',
                                2 => 'Average',
                                3 => 'Good',
                                4 => 'Excellent'
                            ] as $value => $option)

                                <label class="star-option">
                                    <input
                                        type="radio"
                                        name="quality_rating"
                                        value="{{ $option }}"
                                        {{ old('quality_rating') === $option ? 'checked' : '' }}
                                        required
                                        aria-label="{{ $option }}"
                                    >
                                    <span class="star-icon"
                                          aria-hidden="true">&#9733;</span>
                                </label>

                            @endforeach

                            <span class="rating-description"
                                  id="quality_rating-description">
                                Select quality
                            </span>

                        </div>

                    </div>

                    {{-- PACKAGING --}}
                    <div class="rating-group">

                        <label class="rating-label">
                            Packaging
                            <span class="required-star">*</span>
                        </label>

                        <div class="star-rating"
                             role="radiogroup"
                             aria-label="Packaging">

                            @foreach([
                                1 => 'Poor',
                                2 => 'Average',
                                3 => 'Good',
                                4 => 'Excellent'
                            ] as $value => $option)

                                <label class="star-option">
                                    <input
                                        type="radio"
                                        name="packaging_rating"
                                        value="{{ $option }}"
                                        {{ old('packaging_rating') === $option ? 'checked' : '' }}
                                        required
                                        aria-label="{{ $option }}"
                                    >
                                    <span class="star-icon"
                                          aria-hidden="true">&#9733;</span>
                                </label>

                            @endforeach

                            <span class="rating-description"
                                  id="packaging_rating-description">
                                Select packaging quality
                            </span>

                        </div>

                    </div>

                </div>

                {{-- COMMENTS --}}
                <div class="feedback-comments-section">

                    <label for="comments" class="rating-label">
                        <i class="far fa-comment-dots me-2"
                           style="color: #159447;"></i>
                        Comments (Optional)
                    </label>

                    <textarea
                        name="comments"
                        id="comments"
                        rows="4"
                        maxlength="1000"
                        class="form-control"
                        placeholder="Share your experience with this food..."
                    >{{ old('comments') }}</textarea>

                </div>

                {{-- ACTION BUTTONS --}}
                <div class="feedback-actions">

                    <a
                        href="{{ url()->previous() }}"
                        class="btn btn-back"
                    >
                        <i class="fas fa-arrow-left me-2"></i>
                        Back
                    </a>

                    <button type="submit" class="btn btn-submit">
                        <i class="fas fa-paper-plane me-2"></i>
                        Submit Feedback
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

{{-- STAR RATING INTERACTION --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const ratingLabels = {
        'rating': {
            1: 'Poor',
            2: 'Fair',
            3: 'Good',
            4: 'Very Good',
            5: 'Excellent'
        },
        'freshness_rating': {
            'Poor': 'Poor',
            'Average': 'Average',
            'Good': 'Good',
            'Excellent': 'Excellent'
        },
        'quality_rating': {
            'Poor': 'Poor',
            'Average': 'Average',
            'Good': 'Good',
            'Excellent': 'Excellent'
        },
        'packaging_rating': {
            'Poor': 'Poor',
            'Average': 'Average',
            'Good': 'Good',
            'Excellent': 'Excellent'
        }
    };

    const descriptions = {
        'rating': 'rating-description',
        'freshness_rating': 'freshness_rating-description',
        'quality_rating': 'quality_rating-description',
        'packaging_rating': 'packaging_rating-description'
    };

    function updateStars(group) {

        const inputs = group.querySelectorAll('input[type="radio"]');
        const selected = group.querySelector('input[type="radio"]:checked');
        const description = document.getElementById(
            descriptions[inputs[0].name]
        );

        const selectedIndex = selected
            ? Array.from(inputs).indexOf(selected)
            : -1;

        inputs.forEach(function (input, index) {

            const label = input.closest('.star-option');

            label.classList.toggle(
                'is-active',
                selectedIndex !== -1 && index <= selectedIndex
            );

        });

        if (description) {

            if (selected) {
                description.textContent =
                    ratingLabels[selected.name][selected.value];
            } else {
                const placeholders = {
                    'rating': 'Select your rating',
                    'freshness_rating': 'Select freshness',
                    'quality_rating': 'Select quality',
                    'packaging_rating': 'Select packaging quality'
                };

                description.textContent = placeholders[inputs[0].name];
            }

        }
    }

    document.querySelectorAll('.star-rating').forEach(function (group) {

        group.querySelectorAll('input[type="radio"]').forEach(
            function (input) {
                input.addEventListener('change', function () {
                    updateStars(group);
                });
            }
        );

        updateStars(group);

    });

});
</script>

@endsection