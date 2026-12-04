@extends('layouts.Donormaster')

@section('content')

<style>
    .food-register-wrapper {
        padding: 40px 20px;
        background: #f5f7f6;
        min-height: calc(100vh - 80px);
    }

    .food-register-card {
        max-width: 1000px;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
    }

    .food-register-header {
        background: linear-gradient(135deg, #198754, #28a745);
        color: #ffffff;
        padding: 28px 35px;
    }

    .food-register-header h3 {
        margin: 0;
        font-weight: 700;
        font-size: 26px;
    }

    .food-register-header p {
        margin: 6px 0 0;
        opacity: 0.9;
        font-size: 14px;
    }

    .food-register-body {
        padding: 35px;
    }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        color: #198754;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e9ecef;
    }

    .form-label {
        font-weight: 600;
        color: #343a40;
        margin-bottom: 7px;
    }

    .form-control,
    .form-select {
        border: 1px solid #dfe3e6;
        border-radius: 9px;
        padding: 11px 13px;
        min-height: 46px;
        transition: 0.2s ease;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #198754;
        box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.12);
    }

    .required-star {
        color: #dc3545;
    }

    .image-upload-box {
        border: 2px dashed #cfd8d3;
        border-radius: 12px;
        padding: 22px;
        text-align: center;
        background: #fafcfb;
        transition: 0.2s ease;
    }

    .image-upload-box:hover {
        border-color: #198754;
        background: #f4faf6;
    }

    .image-upload-box i {
        font-size: 35px;
        color: #198754;
        margin-bottom: 8px;
    }

    .image-preview {
        display: none;
        margin-top: 15px;
        max-width: 180px;
        max-height: 130px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid #dee2e6;
    }

    .alert {
        border-radius: 10px;
        border: none;
    }

    .action-area {
        margin-top: 30px;
        padding-top: 25px;
        border-top: 1px solid #e9ecef;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-custom {
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 600;
    }

    .info-box {
        background: #f0f9f4;
        border-left: 4px solid #198754;
        border-radius: 8px;
        padding: 13px 16px;
        margin-bottom: 25px;
        color: #495057;
        font-size: 14px;
    }

    @media (max-width: 768px) {
        .food-register-wrapper {
            padding: 20px 10px;
        }

        .food-register-body {
            padding: 22px;
        }

        .food-register-header {
            padding: 22px;
        }

        .action-area .btn {
            width: 100%;
        }
    }

    
/* Food Safety Declaration */
.safety-policy {
    margin-top: 35px;
    color: #18345c;
}

.safety-policy-banner {
    display: flex;
    align-items: center;
    gap: 22px;
    padding: 22px 28px;
    background: #eaf8f0;
    border: 1px solid #9de2c0;
    border-radius: 10px;
    margin-bottom: 22px;
}

.safety-policy-banner .shield {
    color: #20965a;
    font-size: 58px;
    flex-shrink: 0;
}

.safety-policy-banner h3 {
    color: #073d2b;
    font-size: 27px;
    font-weight: 750;
    margin-bottom: 8px;
}

.safety-policy-banner p {
    color: #587789;
    margin: 0;
    line-height: 1.6;
}

.safety-policy-grid {
    display: grid;
    grid-template-columns: minmax(0, 2.15fr) minmax(270px, 0.85fr);
    gap: 16px;
}

.safety-terms-card,
.safety-measures-card {
    border: 1px solid #d9e5f1;
    border-radius: 10px;
    padding: 28px 30px;
    background: #fff;
    min-width: 0;
}

.safety-terms-card h4 {
    color: #12335f;
    font-size: 23px;
    font-weight: 750;
    margin-bottom: 8px;
}

.safety-intro {
    color: #536e94;
    line-height: 1.6;
    margin-bottom: 25px;
}

.safety-term {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    margin-bottom: 15px;
    line-height: 1.55;
}

.safety-term-number {
    min-width: 20px;
    font-weight: 700;
}

.safety-term strong {
    display: block;
    color: #18345c;
    margin-bottom: 2px;
}

.safety-term p {
    color: #4d668a;
    margin: 0;
}

.safety-measures-card {
    background: #f5fbf8;
    border-color: #d6eee4;
    padding: 23px 18px;
}

.safety-measures-heading {
    display: flex;
    align-items: center;
    gap: 13px;
    margin-bottom: 8px;
}

.safety-measures-heading i {
    color: #20965a;
    font-size: 37px;
}

.safety-measures-heading h4 {
    font-size: 21px;
    color: #073d2b;
    font-weight: 750;
    margin: 0;
}

.safety-measures-intro {
    color: #587392;
    line-height: 1.55;
    margin-bottom: 22px;
}

.safety-measure {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    margin-bottom: 22px;
}

.safety-measure-icon {
    width: 48px;
    height: 48px;
    flex: 0 0 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
}

.safety-measure strong {
    display: block;
    color: #17345d;
    margin: 4px 0;
}

.safety-measure p {
    color: #587392;
    margin: 0;
    line-height: 1.5;
    font-size: 14px;
}

.safety-health-notice {
    background: #e3f2ff;
    border-radius: 9px;
    padding: 15px;
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.safety-health-notice > i {
    color: #2585f4;
    font-size: 25px;
    margin-top: 2px;
}

.safety-health-notice strong {
    color: #0750b9;
    display: block;
    margin-bottom: 5px;
}

.safety-health-notice p {
    color: #4e6d95;
    font-size: 14px;
    line-height: 1.55;
    margin: 0;
}

.safety-consent {
    border-top: 1px solid #d9e5ef;
    margin-top: 15px;
    padding-top: 15px;
}

.safety-consent .form-check-input {
    width: 25px;
    height: 25px;
    margin-top: 2px;
    border: 2px solid #8ba0bd;
    cursor: pointer;
}

.safety-consent .form-check-label {
    padding-left: 8px;
    color: #18345c;
    font-weight: 600;
    line-height: 1.5;
    cursor: pointer;
}

.safety-consent-note {
    margin: 8px 0 0 33px;
    color: #587392;
    font-size: 14px;
}

.safety-submit-button {
    background: #209e61;
    color: white;
    border: none;
    border-radius: 7px;
    padding: 12px 22px;
    font-weight: 700;
    margin-top: 16px;
    min-width: 315px;
}

.safety-submit-button:hover:not(:disabled) {
    background: #16834e;
    color: white;
}

.safety-submit-button:disabled {
    opacity: 0.55;
    cursor: not-allowed;
}

@media (max-width: 900px) {
    .safety-policy-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 576px) {
    .safety-policy-banner {
        padding: 18px;
        gap: 12px;
    }

    .safety-policy-banner .shield {
        font-size: 40px;
    }

    .safety-policy-banner h3 {
        font-size: 21px;
    }

    .safety-terms-card,
    .safety-measures-card {
        padding: 20px 16px;
    }

    .safety-terms-card h4 {
        font-size: 20px;
    }

    .safety-submit-button {
        min-width: 0;
        width: 100%;
    }
}

</style>


<div class="food-register-wrapper">

    <div class="food-register-card">

        {{-- Header --}}
        <div class="food-register-header">
            <h3>
                <i class="fas fa-utensils me-2"></i>
                Food Registration
            </h3>

            <p>
                Register your available food and make it visible to buyers.
            </p>
        </div>


        <div class="food-register-body">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                </div>
            @endif


            {{-- Error Message --}}
            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                </div>
            @endif


            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Please correct the following errors:
                    </strong>

                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            {{-- Information --}}
            <div class="info-box">
                <i class="fas fa-info-circle me-2"></i>
                After registration, your food will be available to buyers.
            </div>


            <form action="{{ route('food_insert') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf


                {{-- Basic Information --}}
                <div class="section-title">
                    <i class="fas fa-info-circle me-2"></i>
                    Food Information
                </div>


                <div class="row g-4">

                    {{-- Food Name --}}
                    <div class="col-md-6">
                        <label class="form-label">
                            Food Name
                            <span class="required-star">*</span>
                        </label>

                        <input type="text"
                               name="food_name"
                               class="form-control"
                               value="{{ old('food_name') }}"
                               placeholder="Enter food name"
                               required>
                    </div>


                    {{-- Food Type --}}
                    <div class="col-md-6">
                        <label class="form-label">
                            Food Type
                            <span class="required-star">*</span>
                        </label>

                        <select name="food_type"
                                class="form-select"
                                required>

                            <option value="">
                                -- Select Food Type --
                            </option>

                            <option value="Veg"
                                {{ old('food_type') == 'Veg' ? 'selected' : '' }}>
                                Vegetarian
                            </option>

                            <option value="Non-Veg"
                                {{ old('food_type') == 'Non-Veg' ? 'selected' : '' }}>
                                Non-Vegetarian
                            </option>

                        </select>
                    </div>


                   


                    {{-- Quantity --}}
                    <div class="col-md-6">
                        <label class="form-label">
                            Quantity
                            <span class="required-star">*</span>
                        </label>

                        <input type="number"
                               name="food_quantity"
                               class="form-control"
                               value="{{ old('food_quantity') }}"
                               min="1"
                               placeholder="Enter quantity"
                               required>
                    </div>

                </div>


                {{-- Pricing --}}
                <div class="section-title mt-5">
                    <i class="fas fa-tag me-2"></i>
                    Pricing
                </div>


                <div class="row g-4">

                    {{-- Price --}}
                    <div class="col-md-6">

                        <label class="form-label">
                            Price
                            <span class="required-star">*</span>
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                ₹
                            </span>

                            <input type="number"
                                   name="food_price"
                                   class="form-control"
                                   value="{{ old('food_price') }}"
                                   min="0"
                                   step="0.01"
                                   placeholder="Enter price"
                                   required>

                        </div>

                    </div>


                    {{-- Offer Price --}}
                    <div class="col-md-6">

                        <label class="form-label">
                            Offer Price
                            <span class="required-star">*</span>
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                ₹
                            </span>

                            <input type="number"
                                   name="food_offerprice"
                                   class="form-control"
                                   value="{{ old('food_offerprice') }}"
                                   min="0"
                                   step="0.01"
                                   placeholder="Enter offer price"
                                   required>

                        </div>

                    </div>

                </div>


                {{-- Image and Expiry --}}
                <div class="section-title mt-5">
                    <i class="fas fa-image me-2"></i>
                    Food Details
                </div>


                <div class="row g-4">

                    {{-- Food Image --}}
                    <div class="col-md-6">

                        <label class="form-label">
                            Food Image
                            <span class="required-star">*</span>
                        </label>

                        <div class="image-upload-box">

                            <i class="fas fa-cloud-upload-alt d-block"></i>

                            <p class="mb-2">
                                Upload a clear image of the food
                            </p>

                            <input type="file"
                                   name="food_image"
                                   id="food_image"
                                   class="form-control"
                                   accept="image/*"
                                   required>

                            <img id="imagePreview"
                                 class="image-preview"
                                 alt="Food Preview">

                        </div>

                    </div>


                    {{-- Expiry Date --}}
                    <div class="col-md-6">

                        <label class="form-label">
                            Food Expiry Date
                            <span class="required-star">*</span>
                        </label>

                        <input type="date"
                               name="food_expiry_date"
                               class="form-control"
                               min="{{ date('Y-m-d') }}"
                               value="{{ old('food_expiry_date') }}"
                               required>

                        <small class="text-muted d-block mt-2">
                            <i class="fas fa-calendar-alt me-1"></i>
                            Select the date until which the food is available.
                        </small>

                    </div>

                </div>

                

{{-- Food Safety Declaration --}}
<div class="safety-policy">

    <div class="safety-policy-banner">
        <i class="fas fa-shield-alt shield"></i>

        <div>
            <h3>Food Safety &amp; Security Policy Declaration</h3>
            <p>
                Your safety and the well-being of our buyers are our top priority.
                Please read and agree to the terms below before registering any food item.
            </p>
        </div>
    </div>

    <div class="safety-policy-grid">

        {{-- Terms and Conditions --}}
        <div class="safety-terms-card">

            <h4>Terms and Conditions for Registering Food</h4>

            <p class="safety-intro">
                By registering food on this platform, you confirm that you have read,
                understood and agree to the following:
            </p>

            <div class="safety-term">
                <span class="safety-term-number">1.</span>
                <div>
                    <strong>Food Quality and Freshness</strong>
                    <p>I confirm that the food I am registering is safe for consumption, fresh, and fit for human consumption.</p>
                </div>
            </div>

            <div class="safety-term">
                <span class="safety-term-number">2.</span>
                <div>
                    <strong>Proper Storage and Handling</strong>
                    <p>I have stored and handled the food in a hygienic manner, following proper food safety practices.</p>
                </div>
            </div>

            <div class="safety-term">
                <span class="safety-term-number">3.</span>
                <div>
                    <strong>Accurate Information</strong>
                    <p>I will provide correct and complete details about the food item, including type, quantity, expiry date, and other relevant information.</p>
                </div>
            </div>

            <div class="safety-term">
                <span class="safety-term-number">4.</span>
                <div>
                    <strong>No Harmful or Expired Food</strong>
                    <p>I will not register any food that is expired, spoiled, contaminated, or unfit for consumption.</p>
                </div>
            </div>

            <div class="safety-term">
                <span class="safety-term-number">5.</span>
                <div>
                    <strong>Responsibility for Health Issues</strong>
                    <p>I understand that if a buyer faces any health issue after consuming the food, I must cooperate with the platform's investigation and applicable safety procedures. The platform may investigate complaints and take appropriate action.</p>
                </div>
            </div>

            <div class="safety-term">
                <span class="safety-term-number">6.</span>
                <div>
                    <strong>Compliance with Food Safety Laws</strong>
                    <p>I will follow all applicable food safety and hygiene regulations, including local health guidelines.</p>
                </div>
            </div>

            <div class="safety-term">
                <span class="safety-term-number">7.</span>
                <div>
                    <strong>Right to Take Action</strong>
                    <p>I understand that if any food item is found to be unsafe, the platform reserves the right to remove the listing, suspend my account, and take necessary action.</p>
                </div>
            </div>

            <div class="safety-term">
                <span class="safety-term-number">8.</span>
                <div>
                    <strong>Agreement</strong>
                    <p>I agree to abide by these terms and the platform’s food safety policy.</p>
                </div>
            </div>

            {{-- Mandatory Agreement --}}
            <div class="safety-consent">
                <div class="form-check">
                    <input
                        type="checkbox"
                        name="food_safety_agreement"
                        id="food_safety_agreement"
                        value="1"
                        class="form-check-input @error('food_safety_agreement') is-invalid @enderror"
                        {{ old('food_safety_agreement') == '1' ? 'checked' : '' }}
                        required
                    >

                    <label class="form-check-label" for="food_safety_agreement">
                        I have read, understood and agree to the above terms and conditions.
                    </label>

                    @error('food_safety_agreement')
                        <div class="invalid-feedback d-block">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <p class="safety-consent-note">
                    You must tick this box to register your food item.
                </p>
            </div>

            {{-- Submit Existing Food Registration Form --}}
            <button type="submit"
                    class="btn safety-submit-button"
                    id="foodSafetySubmit"
                    disabled>
                <i class="fas fa-check-circle me-2"></i>
                Continue to Register Food
            </button>

        </div>

        {{-- Safety Measures Sidebar --}}
        <aside class="safety-measures-card">

            <div class="safety-measures-heading">
                <i class="fas fa-shield-alt"></i>
                <h4>Our Safety Measures</h4>
            </div>

            <p class="safety-measures-intro">
                We take the following steps to help ensure the food listed on our platform is safe and fresh:
            </p>

            <div class="safety-measure">
                <div class="safety-measure-icon" style="background:#d3f2e2;color:#17804b;">
                    <i class="fas fa-search"></i>
                </div>
                <div>
                    <strong>Donor Verification</strong>
                    <p>Donors are verified according to the platform's registration and approval process.</p>
                </div>
            </div>

            <div class="safety-measure">
                <div class="safety-measure-icon" style="background:#d9efff;color:#1479dc;">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div>
                    <strong>Food Details &amp; Expiry Check</strong>
                    <p>We collect food details and expiry information. Expired listings are subject to removal by the system.</p>
                </div>
            </div>

            <div class="safety-measure">
                <div class="safety-measure-icon" style="background:#eee0ff;color:#8652c7;">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div>
                    <strong>Hygiene Guidelines</strong>
                    <p>We encourage donors to follow proper food handling and storage practices.</p>
                </div>
            </div>

            <div class="safety-measure">
                <div class="safety-measure-icon" style="background:#ffedcb;color:#c77b00;">
                    <i class="fas fa-envelope"></i>
                </div>
                <div>
                    <strong>Buyer Awareness</strong>
                    <p>Buyers are informed about food details, expiry time and safety guidelines before purchase.</p>
                </div>
            </div>

            <div class="safety-health-notice">
                <i class="fas fa-info-circle"></i>
                <div>
                    <strong>In Case of Health Issues</strong>
                    <p>If a buyer faces any health issue after consuming food from this platform, please contact the platform team immediately. We will investigate the matter and take necessary action, including removing the listing and suspending the concerned account when appropriate.</p>
                </div>
            </div>

        </aside>

    </div>
</div>

{{-- Existing navigation buttons --}}
<div class="action-area">

    <a href="{{ route('food_view') }}"
       class="btn btn-info text-white btn-custom">
        <i class="fas fa-list me-2"></i>
        View My Foods
    </a>

    <a href="{{ route('Donorhome') }}"
       class="btn btn-secondary btn-custom">
        <i class="fas fa-arrow-left me-2"></i>
        Cancel
    </a>

</div>


{{-- Image Preview Script --}}
<script>

    document.getElementById('food_image').addEventListener('change', function(event) {

        const file = event.target.files[0];
        const preview = document.getElementById('imagePreview');

        if (file) {

            const reader = new FileReader();

            reader.onload = function(e) {

                preview.src = e.target.result;
                preview.style.display = 'block';

            };

            reader.readAsDataURL(file);

        } else {

            preview.src = '';
            preview.style.display = 'none';

        }

    });

    
const safetyCheckbox = document.getElementById('food_safety_agreement');
const safetySubmit = document.getElementById('foodSafetySubmit');

function updateSafetySubmitButton() {
    safetySubmit.disabled = !safetyCheckbox.checked;
}

safetyCheckbox.addEventListener('change', updateSafetySubmitButton);

updateSafetySubmitButton();


</script>

@endsection