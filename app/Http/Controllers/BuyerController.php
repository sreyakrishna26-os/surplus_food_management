<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Services\AI\GroqService;
use App\Models\tbl_buyer;
use App\Models\tbl_location;
use App\Models\tbl_login;
use App\Models\tbl_food;
use App\Models\Category;
use App\Models\tbl_purchaserequest;
use App\Models\tbl_payment;
use App\Models\tbl_foodnutrition;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class BuyerController extends Controller
{
     public function Buyerhome()
    {
        return view('Buyer.Buyerhome');
    }
    public function buyerregister()
{
    $locations = tbl_location::all();

    return view('guest.buyerregister', compact('locations'));
}   
    public function buyer_insert(Request $request)
{
    $request->validate([
        'buyer_name' => 'required|string|max:255',
        'buyer_email' => 'required|email|unique:tbl_buyers,buyer_email',
        'buyer_type' => 'required|in:Family,Organization,Hostel,Others',
        'buyer_phone' => [
    'required',
    'regex:/^[0-9]{10}$/',
],
        'buyer_address' => 'required',
        'location_id' => 'required|exists:tbl_locations,location_id',
        'registration_date' => 'required|date',
        'username' => 'required|string|unique:tbl_logins,username',
        'password' => 'required|min:6',
    ], [
    'buyer_phone.regex' => 'Phone number must contain exactly 10 digits.',
]);

    // 1. Create login account first
    $login = tbl_login::create([
        'username' => $request->username,
        'password' => Hash::make($request->password),
        'role' => 'Buyer',
        'status' => 'Active',
    ]);

    // 2. Create buyer and connect login_id
    tbl_buyer::create([
        'buyer_name' => $request->buyer_name,
        'buyer_email' => $request->buyer_email,
        'buyer_type' => $request->buyer_type,
        'buyer_phone' => $request->buyer_phone,
        'buyer_address' => $request->buyer_address,
        'location_id' => $request->location_id,
        'registration_date' => $request->registration_date,
        'login_id' => $login->login_id,
    ]);

    return redirect()
        ->route('buyerregister')
        ->with('success', 'Buyer registered successfully.');
}

// =====================================================
    // VIEW LOGGED-IN BUYER'S OWN PROFILE
    // =====================================================

    public function myProfile()
    {
        // Get currently logged-in user's login_id
        $login_id = Auth::id();

        // Find ONLY the buyer connected to this login_id
        $buyer = tbl_buyer::with('location', 'login')
            ->where('login_id', $login_id)
            ->firstOrFail();

        return view('Buyer.myprofile', compact('buyer'));
    }

     // =====================================================
    // EDIT LOGGED-IN BUYER'S OWN PROFILE
    // =====================================================

    public function myProfileEdit()
    {
        $login_id = Auth::id();

        // Find ONLY logged-in buyer
        $buyer = tbl_buyer::with('login')
            ->where('login_id', $login_id)
            ->firstOrFail();

        // Get locations for dropdown
        $locations = tbl_location::all();

        return view(
            'Buyer.myprofile_edit',
            compact('buyer', 'locations')
        );
    }

      // =====================================================
    // UPDATE LOGGED-IN BUYER'S OWN PROFILE
    // =====================================================

    public function myProfileUpdate(Request $request)
    {
        $login_id = Auth::id();

        // Find ONLY logged-in buyer
        $buyer = tbl_buyer::where('login_id', $login_id)
            ->firstOrFail();

        $request->validate([
            'buyer_name' => 'required|string|max:255',

            'buyer_email' => 'required|email|unique:tbl_buyers,buyer_email,' .
                $buyer->buyer_id . ',buyer_id',

            'buyer_type' => 'required|in:Family,Organization,Hostel,Others',

            'buyer_phone' => 'required',

            'buyer_address' => 'required',

            'location_id' => 'required|exists:tbl_locations,location_id',

            'username' => 'required|string|unique:tbl_logins,username,' .
                $login_id . ',login_id',

            'password' => 'nullable|min:6',
        ]);
        // Update buyer table
        $buyer->update([
            'buyer_name' => $request->buyer_name,
            'buyer_email' => $request->buyer_email,
            'buyer_type' => $request->buyer_type,
            'buyer_phone' => $request->buyer_phone,
            'buyer_address' => $request->buyer_address,
            'location_id' => $request->location_id,
        ]);


        // Update login table
        $login = tbl_login::where('login_id', $login_id)
            ->first();

        if ($login) {

            $login->username = $request->username;

            // Change password only if user entered a new password
            if ($request->filled('password')) {
                $login->password = Hash::make($request->password);
            }

            $login->save();
        }
         return redirect()
            ->route('buyer_profile')
            ->with('success', 'Profile updated successfully.');
    }
// =====================================================
    // DELETE LOGGED-IN BUYER'S OWN ACCOUNT
    // =====================================================

    public function myProfileDelete()
    {
        $login_id = Auth::id();

        // Find only logged-in buyer
        $buyer = tbl_buyer::where('login_id', $login_id)
            ->first();

        if ($buyer) {
            $buyer->delete();
        }

        // Delete corresponding login
        tbl_login::where('login_id', $login_id)
            ->delete();

        // Logout
        Auth::logout();

        return redirect('/')
            ->with('success', 'Your account has been deleted successfully.');
    }

  
public function viewFoods(Request $request, GroqService $groqService)
{
    // 1. Get the currently logged-in buyer
    $buyer = tbl_buyer::where('login_id', Auth::id())->first();

    // 2. Save the buyer's search history
    if ($buyer && $request->filled('search')) {
        $searchKeyword = trim($request->search);

        if ($searchKeyword !== '') {
            \App\Models\SearchHistory::create([
                'buyer_id' => $buyer->buyer_id,
                'search_keyword' => $searchKeyword,
                'search_date' => now(),
            ]);
        }
    }

    // 3. Base query: only active foods within the 90-minute limit
    $availableQuery = tbl_food::with(['donor.location'])
        ->where('status', 'Active')
        ->where('food_regdate', '>=', now()->subMinutes(90));

    // Get available foods for recommendations independently
    // of the current search, location filter and sorting.
    $availableFoods = (clone $availableQuery)
        ->where('food_quantity', '>', 0)
        ->orderBy('food_regdate', 'desc')
        ->get();

    // 4. Get foods for the normal Available Foods section
    $query = clone $availableQuery;

    if ($request->filled('search')) {
        $search = trim($request->search);

        $query->where('food_name', 'like', '%' . $search . '%');
    }

    if ($request->filled('location_id')) {
        $query->whereHas('donor', function ($q) use ($request) {
            $q->where('location_id', $request->location_id);
        });
    }

    if ($request->sort == 'new') {
        $query->orderBy('food_regdate', 'desc');
    } elseif ($request->sort == 'old') {
        $query->orderBy('food_regdate', 'asc');
    } elseif ($request->sort == 'low') {
        $query->orderBy('food_offerprice', 'asc');
    } elseif ($request->sort == 'high') {
        $query->orderBy('food_offerprice', 'desc');
    } else {
        $query->orderBy('food_regdate', 'desc');
    }

    $foods = $query->get();

    $locations = tbl_location::all();
    $categories = collect();
    $recommendedFoods = collect();

    // 5. Recommendations require a logged-in buyer
    // and at least one currently available food item.
    if ($buyer && $availableFoods->isNotEmpty()) {

        // Get this buyer's paid purchase history only
        $purchaseHistory = tbl_purchaserequest::with('food')
            ->where('buyer_id', $buyer->buyer_id)
            ->whereHas('payment', function ($q) {
                $q->where('payment_status', 'Paid');
            })
            ->orderBy('request_date', 'desc')
            ->get();

        // Get this buyer's own search history
        $searchHistory = \App\Models\SearchHistory::where(
            'buyer_id',
            $buyer->buyer_id
        )
            ->orderBy('search_date', 'desc')
            ->limit(20)
            ->get();

        // Do not recommend anything when both histories are empty
        if ($searchHistory->isNotEmpty() ||
            $purchaseHistory->isNotEmpty()) {

            /*
             * 6. Prepare a database-based fallback first.
             * It matches current foods with this buyer's searches
             * and previously purchased foods.
             */

            $scoreFood = function ($food) use (
                $searchHistory,
                $purchaseHistory
            ) {
                $foodName = mb_strtolower(
                    (string) $food->food_name
                );

                $foodType = mb_strtolower(
                    (string) $food->food_type
                );

                $foodText = $foodName . ' ' . $foodType;
                $score = 0;

                // Match previous search keywords
                foreach ($searchHistory as $search) {
                    $keyword = mb_strtolower(
                        trim((string) $search->search_keyword)
                    );

                    if ($keyword === '') {
                        continue;
                    }

                    if (str_contains($foodText, $keyword)) {
                        $score += 5;
                    } else {
                        $tokens = preg_split(
                            '/[^\p{L}\p{N}]+/u',
                            $keyword,
                            -1,
                            PREG_SPLIT_NO_EMPTY
                        );

                        foreach ($tokens as $token) {
                            if (mb_strlen($token) >= 2 &&
                                str_contains($foodText, $token)) {
                                $score += 2;
                            }
                        }
                    }
                }

                // Match previously purchased foods
                foreach ($purchaseHistory as $purchase) {
                    $purchasedFood = $purchase->food;

                    if (!$purchasedFood) {
                        continue;
                    }

                    $purchasedName = mb_strtolower(
                        (string) $purchasedFood->food_name
                    );

                    $purchasedType = mb_strtolower(
                        (string) $purchasedFood->food_type
                    );

                    // Prefer the same food name
                    if ($purchasedName !== '' &&
                        $foodName === $purchasedName) {
                        $score += 5;
                    }

                    // Also consider the previously purchased food type
                    if ($purchasedType !== '' &&
                        $foodType === $purchasedType) {
                        $score += 3;
                    }

                    // Match meaningful words from the purchased food
                    $tokens = preg_split(
                        '/[^\p{L}\p{N}]+/u',
                        $purchasedName . ' ' . $purchasedType,
                        -1,
                        PREG_SPLIT_NO_EMPTY
                    );

                    foreach ($tokens as $token) {
                        if (mb_strlen($token) >= 3 &&
                            str_contains($foodText, $token)) {
                            $score += 1;
                        }
                    }
                }

                return $score;
            };

            $recommendedFoods = $availableFoods
                ->map(function ($food) use ($scoreFood) {
                    return [
                        'food' => $food,
                        'score' => $scoreFood($food),
                    ];
                })
                ->filter(function ($item) {
                    return $item['score'] > 0;
                })
                ->sortByDesc('score')
                ->take(4)
                ->pluck('food')
                ->values();

            /*
             * 7. Ask Groq to improve the recommendations.
             * If Groq fails, the database fallback is retained.
             */

            $foodDetails = $availableFoods
                ->map(function ($food) {
                    return [
                        'food_id' => $food->food_id,
                        'food_name' => $food->food_name,
                        'food_type' => $food->food_type,
                    ];
                })
                ->values()
                ->toJson();

            $searchDetails = $searchHistory
                ->map(function ($search) {
                    return [
                        'keyword' => $search->search_keyword,
                    ];
                })
                ->values()
                ->toJson();

            $historyDetails = $purchaseHistory
                ->map(function ($purchase) {
                    return [
                        'food_name' => optional(
                            $purchase->food
                        )->food_name,
                        'food_type' => optional(
                            $purchase->food
                        )->food_type,
                    ];
                })
                ->values()
                ->toJson();

            $prompt = "
You recommend surplus food to one specific buyer.

AVAILABLE FOODS:
$foodDetails

THIS BUYER'S SEARCH HISTORY:
$searchDetails

THIS BUYER'S PAID PURCHASE HISTORY:
$historyDetails

Recommend up to 4 food items using only this buyer's history.
Return only IDs from the available foods list, separated by commas.
Never invent IDs. Do not recommend foods unrelated to this
buyer's searches or paid purchases. If there is no relevant match,
return NONE. Do not include explanations.
";

            $aiResponse = $groqService->generateRecommendation($prompt);

            if (is_string($aiResponse) &&
                trim($aiResponse) !== '') {

                // Extract numeric IDs, then validate against real foods
                preg_match_all('/\d+/', $aiResponse, $matches);

                $availableIds = $availableFoods->pluck('food_id');

                $recommendedIds = collect($matches[0] ?? [])
                    ->map(function ($id) {
                        return (int) $id;
                    })
                    ->filter(function ($id) use ($availableIds) {
                        return $id > 0 &&
                            $availableIds->contains($id);
                    })
                    ->unique()
                    ->take(4)
                    ->values();

                // Replace fallback only if Groq gives valid food IDs
                if ($recommendedIds->isNotEmpty()) {
                    $foodLookup = $availableFoods->keyBy('food_id');

                    $aiRecommendedFoods = $recommendedIds
                        ->map(function ($id) use ($foodLookup) {
                            return $foodLookup->get($id);
                        })
                        ->filter()
                        ->values();

                    if ($aiRecommendedFoods->isNotEmpty()) {
                        $recommendedFoods = $aiRecommendedFoods;
                    }
                }
            }
        }
    }

    return view(
        'Buyer.viewfoods',
        compact(
            'foods',
            'recommendedFoods',
            'locations',
            'categories'
        )
    );
}

public function foodDetails($food_id)
{
    $food = tbl_food::with([
        'donor.location',
    ])->where('food_id', $food_id)
      ->where('status', 'Active')
      ->firstOrFail();

    /*
    |--------------------------------------------------------------------------
    | Get Food Nutrition Information
    |--------------------------------------------------------------------------
    */

    $nutritionMapping = tbl_foodnutrition::with('nutrition')
        ->where('food_id', $food->food_id)
        ->first();

    return view(
        'Buyer.fooddetails',
        compact('food', 'nutritionMapping')
    );
}


// =====================================================
// VIEW FOOD NUTRITION DETAILS
// =====================================================

public function nutritionDetails($food_id)
{
    // Get the selected active food
    $food = tbl_food::with('donor.location')
        ->where('food_id', $food_id)
        ->where('status', 'Active')
        ->firstOrFail();

    // Retrieve the nutrition mapping
    $nutritionMapping = tbl_foodnutrition::with('nutrition')
        ->where('food_id', $food->food_id)
        ->first();

    // Accept only exact and similar matches
    $nutrition = null;

    if (
        $nutritionMapping &&
        in_array($nutritionMapping->match_type, ['exact', 'similar']) &&
        $nutritionMapping->nutrition
    ) {
        $nutrition = $nutritionMapping->nutrition;
    }

    return view(
        'Buyer.nutritiondetails',
        compact('food', 'nutritionMapping', 'nutrition')
    );
}

public function requestFood(Request $request, $food_id)
{
    // Check whether the food exists and is active
    $food = tbl_food::where('food_id', $food_id)
        ->where('status', 'Active')
        ->first();

    if (!$food) {
        return redirect()
            ->route('buyer.foods')
            ->with('error', 'This food is no longer available.');
    }

    // Validate requested quantity
    $request->validate([
        'request_quantity' => [
            'required',
            'integer',
            'min:1',
            'max:' . $food->food_quantity
        ],
    ]);

    // Check logged-in buyer
    $login_id = Auth::id();

    if (!$login_id) {
        return redirect()
            ->route('login')
            ->with('error', 'Please login as a buyer first.');
    }

    // Find buyer connected to the logged-in account
    $buyer = tbl_buyer::where('login_id', $login_id)->first();

    if (!$buyer) {
        return redirect()
            ->route('Buyerhome')
            ->with('error', 'Buyer profile not found. Please register as a buyer first.');
    }

    // Requested quantity
    $quantity = (int) $request->request_quantity;

    // Calculate total amount
    $total_amount = $food->food_offerprice * $quantity;

    // Create purchase request
    tbl_purchaserequest::create([
        'buyer_id' => $buyer->buyer_id,
        'food_id' => $food->food_id,
        'request_quantity' => $quantity,
        'request_date' => now(),
        'status' => 'Pending',
        'total_amount' => $total_amount,
    ]);

    // Redirect to My Food Requests
    return redirect()
        ->route('buyer.my.requests')
        ->with('success', 'Food request sent successfully to the donor.');
}

public function myFoodRequests()
{
    $login_id = Auth::id();

    $buyer = tbl_buyer::where('login_id', $login_id)
        ->firstOrFail();

    $requests = tbl_purchaserequest::with([
        'food',
        'payment'
    ])
    ->where('buyer_id', $buyer->buyer_id)
    ->orderBy('request_date', 'desc')
    ->get();

    return view(
        'Buyer.myfoodrequests',
        compact('requests')
    );
}

public function paymentPage($request_id)
{
    $login_id = Auth::id();

    $buyer = tbl_buyer::where('login_id', $login_id)
        ->firstOrFail();

    $purchaseRequest = tbl_purchaserequest::with([
        'food',
        'payment'
    ])
    ->where('request_id', $request_id)
    ->where('buyer_id', $buyer->buyer_id)
    ->firstOrFail();

    // Payment is allowed only after donor accepts
    if ($purchaseRequest->status != 'Accepted') {
        return redirect()
            ->route('buyer.my.requests')
            ->with('error', 'Payment is available only after the donor accepts your request.');
    }

    // If already paid, don't allow payment again
    if ($purchaseRequest->payment &&
        $purchaseRequest->payment->payment_status == 'Paid') {

        return redirect()
            ->route('buyer.my.requests')
            ->with('error', 'This request has already been paid.');
    }

    return view(
        'Buyer.payment',
        compact('purchaseRequest')
    );
}


public function makePayment(Request $request, $request_id)
{
    $login_id = Auth::id();

    $buyer = tbl_buyer::where('login_id', $login_id)->firstOrFail();

    return DB::transaction(function () use ($request_id, $buyer) {

        $purchaseRequest = tbl_purchaserequest::where(
            'request_id',
            $request_id
        )->lockForUpdate()->firstOrFail();

        // Ensure the request belongs to the logged-in buyer.
        abort_unless(
            $purchaseRequest->buyer_id == $buyer->buyer_id,
            403
        );

        // Payment is allowed only after donor acceptance.
        if ($purchaseRequest->status != 'Accepted') {
            return redirect()
                ->route('buyer.my.requests')
                ->with('error', 'Payment is available only after the donor accepts your request.');
        }

        // Prevent a second successful payment for the same request.
        $alreadyPaid = tbl_payment::where(
            'request_id',
            $purchaseRequest->request_id
        )->where('payment_status', 'Paid')->exists();

        if ($alreadyPaid) {
            return redirect()
                ->route('buyer.my.requests')
                ->with('error', 'This request has already been paid.');
        }

        // Calculate the split on the server.
        $totalAmount = round((float) $purchaseRequest->total_amount, 2);
        $commissionRate = 5.00;

        $adminCommission = round(
            $totalAmount * $commissionRate / 100,
            2
        );

        $donorAmount = round(
            $totalAmount - $adminCommission,
            2
        );

        // Reuse an existing pending payment if available.
        $payment = tbl_payment::where(
            'request_id',
            $purchaseRequest->request_id
        )->where('payment_status', 'Pending')
         ->lockForUpdate()
         ->first();

        if (!$payment) {
            $payment = new tbl_payment();
            $payment->request_id = $purchaseRequest->request_id;
        }

        $payment->total_amount = $totalAmount;
        $payment->commission_rate = $commissionRate;
        $payment->admin_commission = $adminCommission;
        $payment->donor_amount = $donorAmount;
        $payment->payment_date = now()->toDateString();
        $payment->payment_status = 'Paid';
        $payment->save();

        // Preserve the existing purchase status flow.
        $purchaseRequest->status = 'Paid';
        $purchaseRequest->save();

        return redirect()
            ->route('buyer.my.requests')
            ->with('success', 'Payment successful. Admin commission: ₹'
                . number_format($adminCommission, 2)
                . ', Donor share: ₹'
                . number_format($donorAmount, 2) . '.');
    });
}

public function paymentReceipt($payment_id)
{
    $payment = tbl_payment::with([
        'purchaseRequest.buyer',
        'purchaseRequest.food.donor'
    ])->findOrFail($payment_id);

    return view('Buyer.paymentreceipt', compact('payment'));
}

public function downloadReceipt($payment_id)
{
    $payment = tbl_payment::with([
        'purchaseRequest.buyer',
        'purchaseRequest.food.donor'
    ])->findOrFail($payment_id);

    $pdf = Pdf::loadView('Buyer.paymentreceipt', compact('payment'));

    return $pdf->download(
        'Payment_Receipt_' . $payment->payment_id . '.pdf'
    );
}
}