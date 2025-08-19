<?php
// pay.php
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay with M-Pesa</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background: #f2f2f2;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .payment-box {
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        width: 100%;
        max-width: 400px;
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #006400;
    }

    label {
        font-weight: bold;
        display: block;
        margin-top: 10px;
        margin-bottom: 5px;
    }

    input {
        width: 100%;
        padding: 12px;
        border-radius: 6px;
        border: 1px solid #ccc;
        margin-bottom: 15px;
        font-size: 16px;
    }

    button {
        width: 100%;
        padding: 12px;
        background: #28a745;
        color: white;
        border: none;
        font-size: 18px;
        border-radius: 6px;
        cursor: pointer;
    }

    button:hover {
        background: #218838;
    }

    .note {
        font-size: 14px;
        color: #555;
        text-align: center;
        margin-top: 10px;
    }
    </style>
</head>

<body>
    <div class="payment-box">
        <h2>M-Pesa Payment</h2>
        <form method="POST" action="stk_push.php">
            <label for="phone">Phone Number (e.g. 254712345678)</label>
            <input type="text" id="phone" name="phone" required placeholder="2547XXXXXXXX">

            <label for="amount">Amount (KES)</label>
            <input type="number" id="amount" name="amount" required placeholder="Enter amount">

            <button type="submit">Pay Now</button>
        </form>
        <div class="note">
            After clicking <b>Pay Now</b>, you will receive an M-Pesa prompt on your phone.
        </div>
    </div>
</body>

</html>