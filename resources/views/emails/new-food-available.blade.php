
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <title>New Food Available - Surplus+</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f4f6f8;
            font-family: Arial, Helvetica, sans-serif;
        }

        .container {
            width: 100%;
            padding: 30px 0;
        }

        .email-box {
            max-width: 600px;
            margin: auto;
            background: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .header {
            background-color: #198754;
            color: white;
            padding: 25px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 26px;
        }

        .content {
            padding: 30px;
            color: #333333;
        }

        .content h2 {
            margin-top: 0;
            color: #198754;
        }

        .food-details {
            margin-top: 20px;
            border: 1px solid #dddddd;
            border-radius: 8px;
            overflow: hidden;
        }

        .food-details table {
            width: 100%;
            border-collapse: collapse;
        }

        .food-details td {
            padding: 12px 15px;
            border-bottom: 1px solid #eeeeee;
        }

        .food-details tr:last-child td {
            border-bottom: none;
        }

        .food-details td:first-child {
            font-weight: bold;
            width: 40%;
        }

        .button {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 25px;
            background-color: #198754;
            color: white !important;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #777777;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="email-box">

        <!-- Header -->
        <div class="header">
            <h1>Surplus+</h1>
        </div>

        <!-- Content -->
        <div class="content">

            <h2>🍱 New Food Available!</h2>

            <p>
                A new surplus food item has been added to Surplus+.
            </p>

            <p>
                Check the details below and purchase it before the 90-minute
                availability period ends.
            </p>

            <!-- Food Details -->
            <div class="food-details">

                <table>

                    <tr>
                        <td>Food Name</td>
                        <td>{{ $food->food_name }}</td>
                    </tr>

                    <tr>
                        <td>Food Type</td>
                        <td>{{ $food->food_type }}</td>
                    </tr>

                    <tr>
                        <td>Available Quantity</td>
                        <td>{{ $food->food_quantity }}</td>
                    </tr>

                    <tr>
                        <td>Price</td>
                        <td>
                            ₹{{ number_format($food->food_offerprice ?? $food->food_price, 2) }}
                        </td>
                    </tr>

                    <tr>
                        <td>Donor</td>
                        <td>
                            {{ $food->donor ? $food->donor->donor_name : 'Surplus+ Donor' }}
                        </td>
                    </tr>

                    <!-- Actual registration date and time -->
                    <tr>
                        <td>Registered At</td>
                        <td>
                            {{ $food->food_regdate?->format('d M Y, h:i A') }}
                        </td>
                    </tr>

                    <!-- Exactly 90 minutes after registration -->
                    <tr>
                        <td>Available Until</td>
                        <td>
                            {{ $food->food_regdate?->copy()->addMinutes(90)->format('d M Y, h:i A') }}
                        </td>
                    </tr>

                </table>

            </div>

            <!-- Button -->
            <div style="text-align: center;">

                <a href="{{ url('/buyer/foods') }}" class="button">
                    View Available Foods
                </a>

            </div>

            <p style="margin-top: 30px;">
                Don't miss this opportunity to purchase surplus food before
                the 90-minute availability period ends!
            </p>

            <p>
                Thank you for being part of <strong>Surplus+</strong>.
            </p>

        </div>

        <!-- Footer -->
        <div class="footer">

            <p>
                This is an automated email from Surplus+.
            </p>

            <p>
                Please do not reply to this email.
            </p>

        </div>

    </div>

</div>

</body>
</html>
