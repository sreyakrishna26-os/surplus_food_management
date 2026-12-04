
@extends('layouts.Buyermaster')

@section('content')

<style>

/* =================================================
   PAGE
================================================= */

.foods-page {
    background: #f7f9f8;
    min-height: 100vh;
    padding: 40px 20px 70px;
}

.foods-container {
    max-width: 1200px;
    margin: auto;
}


/* =================================================
   HERO
================================================= */

.foods-hero {
    background: linear-gradient(
        135deg,
        #eef8f2,
        #ffffff
    );
    border-radius: 18px;
    padding: 35px;
    margin-bottom: 30px;
    border: 1px solid #e3eee7;
}

.foods-hero h1 {
    margin: 0 0 10px;
    color: #244b36;
    font-size: 32px;
    font-weight: 700;
}

.foods-hero p {
    margin: 0;
    color: #68766f;
    font-size: 15px;
}


/* =================================================
   FILTER BOX
================================================= */

.filter-box {
    background: #ffffff;
    border: 1px solid #e1e8e3;
    border-radius: 14px;
    padding: 20px;
    margin-bottom: 35px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.04);
}

.filter-box form {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr auto;
    gap: 15px;
    align-items: end;
}

.filter-group {
    min-width: 0;
}

.search-group {
    min-width: 0;
}

.filter-group label {
    display: block;
    margin-bottom: 7px;
    color: #405148;
    font-size: 13px;
    font-weight: 600;
}

.filter-group select,
.filter-group input {
    width: 100%;
    height: 42px;
    box-sizing: border-box;
    border: 1px solid #d9dfdb;
    border-radius: 8px;
    padding: 10px 12px;
    font-size: 13px;
    outline: none;
    background: white;
    color: #405148;
}

.filter-group input:focus,
.filter-group select:focus {
    border-color: #2d8c5a;
}

.filter-actions {
    display: flex;
    gap: 8px;
    align-items: center;
    height: 42px;
}

.filter-button,
.clear-button {
    height: 42px;
    box-sizing: border-box;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    white-space: nowrap;
}

.filter-button {
    border: none;
    border-radius: 8px;
    background: #36a269;
    color: white;
    padding: 10px 20px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
}

.filter-button:hover {
    background: #2d8c5a;
}

.clear-button {
    padding: 10px 20px;
    border-radius: 8px;
    border: 1px solid #d9dfdb;
    background: #ffffff;
    color: #53635a;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
}

.clear-button:hover {
    background: #f4f7f5;
}


/* =================================================
   SECTION HEADER
================================================= */

.section-header {
    margin-bottom: 20px;
}

.section-title {
    margin: 0;
    color: #244b36;
    font-size: 24px;
    font-weight: 700;
}

.section-subtitle {
    margin-top: 6px;
    color: #78847e;
    font-size: 13px;
}


/* =================================================
   SUGGESTED SECTION
================================================= */

.suggested-section {
    margin-bottom: 45px;
}

.suggested-header {
    background: #eef8f2;
    border: 1px solid #dceee3;
    border-radius: 12px;
    padding: 18px 20px;
    margin-bottom: 20px;
}

.suggested-title {
    margin: 0;
    color: #245d3b;
    font-size: 22px;
    font-weight: 700;
}

.suggested-subtitle {
    margin-top: 5px;
    color: #6d7c73;
    font-size: 13px;
}


/* =================================================
   FOOD GRID
================================================= */

.food-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}


/* =================================================
   FOOD CARD
================================================= */

.food-card {
    background: #ffffff;
    border-radius: 15px;
    overflow: hidden;
    border: 1px solid #e2e8e4;
    box-shadow: 0 5px 18px rgba(0,0,0,0.05);
    transition: 0.25s ease;
}

.food-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

.food-image-wrapper {
    position: relative;
    width: 100%;
    height: 210px;
    overflow: hidden;
    background: #f0f2f1;
}

.food-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.food-content {
    padding: 18px;
}

.food-name {
    margin: 0 0 8px;
    color: #294637;
    font-size: 19px;
    font-weight: 700;
}

.food-type {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    background: #eef7f1;
    color: #2f8756;
    font-size: 11px;
    font-weight: 600;
    margin-bottom: 12px;
}

.food-info {
    display: flex;
    flex-direction: column;
    gap: 7px;
    margin-bottom: 15px;
}

.food-info-row {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    font-size: 13px;
}

.food-info-label {
    color: #7a857f;
}

.food-info-value {
    color: #405148;
    font-weight: 600;
    text-align: right;
}

.price-section {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 14px 0;
}

.original-price {
    color: #9aa39e;
    text-decoration: line-through;
    font-size: 13px;
}

.offer-price {
    color: #23834e;
    font-size: 21px;
    font-weight: 700;
}

.view-button {
    display: block;
    width: 100%;
    box-sizing: border-box;
    padding: 11px 15px;
    border-radius: 8px;
    background: #36a269;
    color: #ffffff;
    text-align: center;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: 0.2s ease;
}

.view-button:hover {
    background: #2d8c5a;
    color: white;
}


/* =================================================
   COUNTDOWN
================================================= */

.expiry-box {
    margin-top: 12px;
    padding: 9px 10px;
    background: #fff7e8;
    border: 1px solid #f1dfb9;
    border-radius: 8px;
    text-align: center;
}

.expiry-label {
    display: block;
    font-size: 10px;
    color: #967642;
    margin-bottom: 3px;
}

.countdown {
    font-size: 13px;
    color: #b2761b;
    font-weight: 700;
}


/* =================================================
   EMPTY MESSAGE
================================================= */

.empty-box {
    background: #ffffff;
    border: 1px solid #e1e8e3;
    border-radius: 12px;
    padding: 35px 20px;
    text-align: center;
    color: #7a857f;
    font-size: 14px;
}


/* =================================================
   RESPONSIVE
================================================= */

@media (max-width: 992px) {

    .filter-box form {
        grid-template-columns: repeat(2, 1fr);
    }

    .filter-actions {
        grid-column: span 2;
    }

    .food-grid {
        grid-template-columns: repeat(2, 1fr);
    }

}


@media (max-width: 650px) {

    .foods-page {
        padding: 25px 12px 50px;
    }

    .foods-hero {
        padding: 25px 20px;
    }

    .foods-hero h1 {
        font-size: 26px;
    }

    .filter-box form {
        grid-template-columns: 1fr;
    }

    .filter-actions {
        grid-column: span 1;
    }

    .filter-button,
    .clear-button {
        flex: 1;
    }

    .food-grid {
        grid-template-columns: 1fr;
    }

}

</style>


<div class="foods-page">

    <div class="foods-container">


        {{-- =================================================
             HERO
        ================================================= --}}

        <div class="foods-hero">

            <h1>Available Foods</h1>

            <p>
                Discover fresh surplus food available for purchase.
            </p>

        </div>



        {{-- =================================================
             FILTER BOX
        ================================================= --}}

        <div class="filter-box">

            <form method="GET"
                  action="{{ route('buyer.foods') }}">


                {{-- SEARCH FOOD --}}

                <div class="filter-group search-group">

                    <label for="search">
                        Search Food
                    </label>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search food..."
                    >

                </div>



                {{-- LOCATION --}}

                <div class="filter-group">

                    <label for="location_id">
                        Location
                    </label>

                    <select
                        name="location_id"
                        id="location_id"
                    >

                        <option value="">
                            All Locations
                        </option>

                        @foreach($locations as $location)

                            <option
                                value="{{ $location->location_id }}"
                                {{ request('location_id') == $location->location_id ? 'selected' : '' }}
                            >
                                {{ $location->location_name }}
                            </option>

                        @endforeach

                    </select>

                </div>



                {{-- SORT --}}

                <div class="filter-group">

                    <label for="sort">
                        Sort By
                    </label>

                    <select
                        name="sort"
                        id="sort"
                    >

                        <option
                            value=""
                            {{ !request('sort') ? 'selected' : '' }}
                        >
                            Default
                        </option>

                        <option
                            value="new"
                            {{ request('sort') == 'new' ? 'selected' : '' }}
                        >
                            Newest First
                        </option>

                        <option
                            value="old"
                            {{ request('sort') == 'old' ? 'selected' : '' }}
                        >
                            Oldest First
                        </option>

                        <option
                            value="low"
                            {{ request('sort') == 'low' ? 'selected' : '' }}
                        >
                            Price: Low to High
                        </option>

                        <option
                            value="high"
                            {{ request('sort') == 'high' ? 'selected' : '' }}
                        >
                            Price: High to Low
                        </option>

                    </select>

                </div>



                {{-- BUTTONS --}}

                <div class="filter-actions">

                    <button
                        type="submit"
                        class="filter-button"
                    >
                        Filter
                    </button>

                    <a
                        href="{{ route('buyer.foods') }}"
                        class="clear-button"
                    >
                        Clear
                    </a>

                </div>


            </form>

        </div>



        {{-- =================================================
             SUGGESTED FOR YOU
        ================================================= --}}

        @if($recommendedFoods->count() > 0)

            <div class="suggested-section">

                <div class="suggested-header">

                    <h2 class="suggested-title">
                        Suggested For You
                    </h2>

                    <div class="suggested-subtitle">
                        Recommendations based on your previous
                        searches and paid purchases.
                    </div>

                </div>


                <div class="food-grid">

                    @foreach($recommendedFoods as $food)

                        <div class="food-card">

                            <div class="food-image-wrapper">

                                @if($food->food_image)

                                    <img
                                        src="{{ asset('food_images/' . $food->food_image) }}"
                                        class="food-image"
                                        alt="{{ $food->food_name }}"
                                    >

                                @else

                                    <div style="
                                        width:100%;
                                        height:100%;
                                        display:flex;
                                        align-items:center;
                                        justify-content:center;
                                        color:#8a958e;
                                        font-size:13px;
                                    ">
                                        No Image
                                    </div>

                                @endif

                            </div>


                            <div class="food-content">

                                <h3 class="food-name">
                                    {{ $food->food_name }}
                                </h3>


                                @if($food->food_type)

                                    <span class="food-type">
                                        {{ $food->food_type }}
                                    </span>

                                @endif


                                <div class="food-info">

                                    <div class="food-info-row">

                                        <span class="food-info-label">
                                            Available Quantity
                                        </span>

                                        <span class="food-info-value">
                                            {{ $food->food_quantity }}
                                        </span>

                                    </div>


                                    <div class="food-info-row">

                                        <span class="food-info-label">
                                            Location
                                        </span>

                                        <span class="food-info-value">

                                            @if($food->donor && $food->donor->location)

                                                {{ $food->donor->location->location_name }}

                                            @else

                                                Not Available

                                            @endif

                                        </span>

                                    </div>

                                </div>


                                <div class="price-section">

                                    @if($food->food_price)

                                        <span class="original-price">
                                            ₹{{ number_format($food->food_price, 2) }}
                                        </span>

                                    @endif

                                    <span class="offer-price">
                                        ₹{{ number_format($food->food_offerprice, 2) }}
                                    </span>

                                </div>


                                <div class="expiry-box">

                                    <span class="expiry-label">
                                        Food availability expires in
                                    </span>

                                    <span
                                        class="countdown"
                                        data-expiry="{{ $food->food_regdate->copy()->addMinutes(90)->toIso8601String() }}"
                                    >
                                        Calculating...
                                    </span>

                                </div>


                                <br>


                                <a
                                    href="{{ route('buyer.food.details', $food->food_id) }}"
                                    class="view-button"
                                >
                                    View & Request
                                </a>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        @endif



        {{-- =================================================
             ALL AVAILABLE FOODS
        ================================================= --}}

        <div class="section-header">

            <h2 class="section-title">
                All Foods For You
            </h2>

            <div class="section-subtitle">
                Browse all currently available surplus food items,
                including the foods suggested for you.
            </div>

        </div>



        @php

            $availableFoods =
                $foods->where(
                    'food_quantity',
                    '>',
                    0
                );

        @endphp



        @if($availableFoods->count() > 0)

            <div class="food-grid">

                @foreach($availableFoods as $food)

                    <div class="food-card">

                        <div class="food-image-wrapper">

                            @if($food->food_image)

                                <img
                                    src="{{ asset('food_images/' . $food->food_image) }}"
                                    class="food-image"
                                    alt="{{ $food->food_name }}"
                                >

                            @else

                                <div style="
                                    width:100%;
                                    height:100%;
                                    display:flex;
                                    align-items:center;
                                    justify-content:center;
                                    color:#8a958e;
                                    font-size:13px;
                                ">
                                    No Image
                                </div>

                            @endif

                        </div>


                        <div class="food-content">

                            <h3 class="food-name">
                                {{ $food->food_name }}
                            </h3>


                            @if($food->food_type)

                                <span class="food-type">
                                    {{ $food->food_type }}
                                </span>

                            @endif


                            <div class="food-info">

                                <div class="food-info-row">

                                    <span class="food-info-label">
                                        Available Quantity
                                    </span>

                                    <span class="food-info-value">
                                        {{ $food->food_quantity }}
                                    </span>

                                </div>


                                <div class="food-info-row">

                                    <span class="food-info-label">
                                        Location
                                    </span>

                                    <span class="food-info-value">

                                        @if($food->donor && $food->donor->location)

                                            {{ $food->donor->location->location_name }}

                                        @else

                                            Not Available

                                        @endif

                                    </span>

                                </div>

                            </div>


                            <div class="price-section">

                                @if($food->food_price)

                                    <span class="original-price">
                                        ₹{{ number_format($food->food_price, 2) }}
                                    </span>

                                @endif

                                <span class="offer-price">
                                    ₹{{ number_format($food->food_offerprice, 2) }}
                                </span>

                            </div>


                            <div class="expiry-box">

                                <span class="expiry-label">
                                    Food availability expires in
                                </span>

                                <span
                                    class="countdown"
                                    data-expiry="{{ $food->food_regdate->copy()->addMinutes(90)->toIso8601String() }}"
                                >
                                    Calculating...
                                </span>

                            </div>


                            <br>


                            <a
                                href="{{ route('buyer.food.details', $food->food_id) }}"
                                class="view-button"
                            >
                                View & Request
                            </a>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty-box">

                No available food items found.

            </div>

        @endif


    </div>

</div>



{{-- =================================================
     COUNTDOWN SCRIPT
================================================= --}}

<script>

function updateCountdowns() {

    const countdowns =
        document.querySelectorAll('.countdown');

    let pageNeedsReload = false;


    countdowns.forEach(function(element) {

        const expiry =
            new Date(
                element.dataset.expiry
            ).getTime();

        const now =
            new Date().getTime();

        const difference =
            expiry - now;


        if (difference <= 0) {

            element.innerText =
                "Expired";

            pageNeedsReload = true;

            return;

        }


        const totalSeconds =
            Math.floor(
                difference / 1000
            );


        const hours =
            Math.floor(
                totalSeconds / 3600
            );


        const minutes =
            Math.floor(
                (totalSeconds % 3600) / 60
            );


        const seconds =
            totalSeconds % 60;


        element.innerText =
            String(hours).padStart(2, '0')
            + ":"
            + String(minutes).padStart(2, '0')
            + ":"
            + String(seconds).padStart(2, '0');

    });


    if (pageNeedsReload) {

        setTimeout(function() {

            window.location.reload();

        }, 1000);

    }

}


updateCountdowns();

setInterval(
    updateCountdowns,
    1000
);

</script>

@endsection
