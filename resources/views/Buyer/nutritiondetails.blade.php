
@extends('layouts.Buyermaster')

@section('content')

<style>
    .nutrition-page {
        min-height: 100vh;
        padding: 45px 20px 70px;
        background: #f5f8f3;
    }

    .nutrition-container {
        max-width: 850px;
        margin: auto;
    }

    .nutrition-back {
        display: inline-block;
        color: #555;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 22px;
    }

    .nutrition-back:hover {
        color: #39a900;
    }

    .nutrition-card {
        background: white;
        border: 1px solid #e4ebdf;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 6px 25px rgba(0,0,0,.06);
    }

    .nutrition-header {
        background: #eaf5e4;
        padding: 30px;
        text-align: center;
    }

    .nutrition-header h1 {
        color: #285d20;
        font-size: 28px;
        font-weight: 750;
        margin: 0 0 8px;
    }

    .nutrition-header p {
        color: #71816a;
        font-size: 13px;
        margin: 0;
    }

    .nutrition-food {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 25px 30px;
        border-bottom: 1px solid #e9eee6;
    }

    .nutrition-food img {
        width: 105px;
        height: 100px;
        object-fit: cover;
        border-radius: 10px;
    }

    .nutrition-food h2 {
        color: #333;
        font-size: 21px;
        font-weight: 700;
        margin: 0 0 7px;
    }

    .nutrition-food p {
        color: #888;
        font-size: 13px;
        margin: 0;
    }

    .match-information {
        padding: 15px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        background: #fbfdf9;
        border-bottom: 1px solid #e9eee6;
    }

    .match-badge {
        background: #e2f4d9;
        color: #318500;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .confidence {
        color: #777;
        font-size: 12px;
    }

    .nutrition-body {
        padding: 30px;
    }

    .nutrition-body h3 {
        color: #333;
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .nutrition-description {
        color: #999;
        font-size: 12px;
        margin-bottom: 25px;
    }

    .energy-box {
        background: #f1f8ed;
        border: 1px solid #dcebd4;
        border-radius: 12px;
        padding: 22px;
        text-align: center;
        margin-bottom: 25px;
    }

    .energy-box span {
        display: block;
        color: #71816a;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .energy-box strong {
        color: #318500;
        font-size: 36px;
        font-weight: 750;
    }

    .energy-box small {
        color: #777;
        font-size: 13px;
    }

    .nutrition-table {
        width: 100%;
        border-collapse: collapse;
    }

    .nutrition-table th {
        text-align: left;
        padding: 14px 12px;
        background: #f6f9f4;
        color: #555;
        font-size: 12px;
    }

    .nutrition-table td {
        padding: 16px 12px;
        border-bottom: 1px solid #edf0eb;
        font-size: 13px;
        color: #555;
    }

    .nutrition-table td:last-child {
        text-align: right;
        color: #318500;
        font-weight: 700;
    }

    .nutrition-table tr:last-child td {
        border-bottom: none;
    }

    .serving-information {
        margin-top: 25px;
        background: #fafcf8;
        border: 1px solid #e8eee3;
        padding: 16px;
        border-radius: 9px;
        font-size: 12px;
        color: #777;
        line-height: 1.8;
    }

    .nutrition-note {
        margin-top: 20px;
        color: #999;
        font-size: 11px;
        line-height: 1.6;
    }

    .unavailable-box {
        margin: 30px;
        padding: 25px;
        text-align: center;
        background: #f8faf6;
        border: 1px solid #e5ebdf;
        border-radius: 10px;
    }

    .unavailable-box h3 {
        color: #555;
        font-size: 17px;
    }

    .unavailable-box p {
        color: #888;
        font-size: 13px;
        line-height: 1.7;
    }

    .back-food-btn {
        display: inline-block;
        margin-top: 25px;
        padding: 12px 22px;
        background: #39a900;
        color: white;
        text-decoration: none;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 700;
    }

    .back-food-btn:hover {
        background: #2e8500;
        color: white;
    }

    @media(max-width: 600px) {
        .nutrition-page {
            padding: 25px 12px 45px;
        }

        .nutrition-header,
        .nutrition-body {
            padding: 22px 16px;
        }

        .nutrition-food {
            padding: 20px 16px;
        }

        .nutrition-food img {
            width: 80px;
            height: 80px;
        }

        .nutrition-food h2 {
            font-size: 17px;
        }

        .nutrition-header h1 {
            font-size: 23px;
        }

        .match-information {
            padding: 14px 16px;
        }

        .nutrition-table td,
        .nutrition-table th {
            padding: 13px 8px;
            font-size: 11px;
        }
    }
</style>

<div class="nutrition-page">

    <div class="nutrition-container">

        <a href="{{ route('buyer.foods') }}" class="nutrition-back">
            ← Back to Available Foods
        </a>

        <div class="nutrition-card">

            {{-- PAGE HEADER --}}

            <div class="nutrition-header">
                <h1>Nutrition Facts</h1>
                <p>Understand the nutritional value of your selected food</p>
            </div>

            {{-- FOOD INFORMATION --}}

            <div class="nutrition-food">

                @if($food->food_image)
                    <img
                        src="{{ asset('food_images/' . $food->food_image) }}"
                        alt="{{ $food->food_name }}"
                    >
                @endif

                <div>
                    <h2>{{ $food->food_name }}</h2>

                    <p>
                        Food Type: {{ $food->food_type }}
                    </p>

                    <p style="margin-top:6px;">
                        Donor: {{ $food->donor->donor_name ?? 'N/A' }}
                    </p>
                </div>

            </div>

            @if($nutrition)

                {{-- MATCH INFORMATION --}}

                <div class="match-information">

                    <span class="match-badge">
                        {{ ucfirst($nutritionMapping->match_type) }} Match
                    </span>

                    <span class="confidence">
                        Confidence:
                        {{ number_format($nutritionMapping->match_confidence, 2) }}%
                    </span>

                </div>

                <div class="nutrition-body">

                    <h3>Nutrition Information</h3>

                    <p class="nutrition-description">
                        Nutritional values retrieved from the Surplus+ nutrition database.
                    </p>

                    {{-- ENERGY --}}

                    <div class="energy-box">

                        <span>Energy / Calories</span>

                        <strong>
                            {{ $nutrition->unit_serving_energy_kcal ?? $nutrition->energy_kcal ?? 'N/A' }}
                        </strong>

                        <small>kcal</small>

                    </div>

                    {{-- NUTRITION TABLE --}}

                    <table class="nutrition-table">

                        <thead>
                            <tr>
                                <th>Nutrient</th>
                                <th>Amount</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>Protein</td>
                                <td>
                                    {{ $nutrition->unit_serving_protein_g ?? $nutrition->protein_g ?? 'N/A' }}
                                    {{ $nutrition->unit_serving_protein_g !== null ? 'g' : ($nutrition->protein_g !== null ? 'g' : '') }}
                                </td>
                            </tr>

                            <tr>
                                <td>Carbohydrates</td>
                                <td>
                                    {{ $nutrition->unit_serving_carb_g ?? $nutrition->carb_g ?? 'N/A' }}
                                    {{ $nutrition->unit_serving_carb_g !== null || $nutrition->carb_g !== null ? 'g' : '' }}
                                </td>
                            </tr>

                            <tr>
                                <td>Total Fat</td>
                                <td>
                                    {{ $nutrition->unit_serving_fat_g ?? $nutrition->fat_g ?? 'N/A' }}
                                    {{ $nutrition->unit_serving_fat_g !== null || $nutrition->fat_g !== null ? 'g' : '' }}
                                </td>
                            </tr>

                            <tr>
                                <td>Dietary Fibre</td>
                                <td>
                                    {{ $nutrition->unit_serving_fibre_g ?? $nutrition->fibre_g ?? 'N/A' }}
                                    {{ $nutrition->unit_serving_fibre_g !== null || $nutrition->fibre_g !== null ? 'g' : '' }}
                                </td>
                            </tr>

                            <tr>
                                <td>Free Sugar</td>
                                <td>
                                    {{ $nutrition->freesugar_g ?? 'N/A' }}
                                    {{ $nutrition->freesugar_g !== null ? 'g' : '' }}
                                </td>
                            </tr>

                            <tr>
                                <td>Sodium</td>
                                <td>
                                    {{ $nutrition->sodium_mg ?? 'N/A' }}
                                    {{ $nutrition->sodium_mg !== null ? 'mg' : '' }}
                                </td>
                            </tr>

                        </tbody>

                    </table>

                    {{-- SERVING INFORMATION --}}

                    <div class="serving-information">

                        <strong>Food matched:</strong>
                        {{ $nutrition->food_name }}

                        @if($nutrition->servings_unit)
                            <br>

                            <strong>Serving unit:</strong>
                            {{ $nutrition->servings_unit }}
                        @endif

                    </div>

                    <p class="nutrition-note">
                        Values are displayed according to the available
                        nutrition database records. Serving size and
                        nutrient values should be interpreted according
                        to the source database's measurement basis.
                        Actual nutritional values may vary depending on
                        preparation and ingredients.
                    </p>

                </div>

            @else

                {{-- NUTRITION UNAVAILABLE --}}

                <div class="unavailable-box">

                    <h3>Nutrition Information Unavailable</h3>

                    <p>
                        We could not find a reliable nutrition record
                        for {{ $food->food_name }}.

                        Nutritional values are not displayed to avoid
                        providing incorrect information.
                    </p>

                </div>

            @endif

        </div>

        <div style="text-align:center;">

            <a href="{{ route('buyer.foods') }}" class="back-food-btn">
                Back to Available Foods
            </a>

        </div>

    </div>

</div>

@endsection
