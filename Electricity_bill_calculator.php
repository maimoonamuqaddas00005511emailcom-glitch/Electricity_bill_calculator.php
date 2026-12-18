<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Handling In PHP</title>

    <style>
        body {
            background-color: #697b6f;
            padding: 30px;
            font-family: Arial, sans-serif;
        }

        .container {
            width: 450px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px #f2e1e1;
        }

        h2 {
            text-align: center;
            color: #12355b;
        }

        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background-color: #12355b;
            color: white;
            border: none;
            cursor: pointer;
        }

        .result {
            background: white;
            padding: 15px;
            margin-top: 20px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Electricity Bill Form</h2>

    <form method="post" action="">

        <label>Customer Name</label>
        <input type="text" name="customer_name" required>

        <label>Customer ID</label>
        <input type="text" name="customer_id" required>

        <label>Unit Consumed</label>
        <input type="number" name="unit_consumed" required>

        <button type="submit" name="Submit">Submit</button>

    </form>

    <?php

    if (isset($_POST['Submit'])) {

        $customer_name = $_POST['customer_name'];
        $customer_id = $_POST['customer_id'];
        $unit = $_POST['unit_consumed'];

        // Bill Calculation
        if ($unit <= 100) {
            $first = $unit * 10;
            $next = 0;
            $above = 0;
        } elseif ($unit <= 200) {
            $first = 100 * 10;
            $next = ($unit - 100) * 15;
            $above = 0;
        } else {
            $first = 100 * 10;
            $next = 100 * 15;
            $above = ($unit - 200) * 20;
        }

        $unit_charges = $first + $next + $above;
        $meter_rent = 150;
        $tax = $unit_charges * 5 / 100;
        $total = $unit_charges + $meter_rent + $tax;

        if ($unit > 200) {
            $status = "High Consumption";
        } else {
            $status = "Normal Consumption";
        }

        echo "<div class='result'>";

        echo "<h2>ELECTRICITY BILL RECEIPT</h2>";

        echo "Customer Name: $customer_name<br>";
        echo "Customer ID: $customer_id<br>";
        echo "Unit Consumed: $unit<br><br>";

        echo "First 100 Units: Rs. $first<br>";
        echo "Next 100 Units: Rs. $next<br>";
        echo "Above 200 Units: Rs. $above<br><br>";

        echo "Unit Charges: Rs. $unit_charges<br>";
        echo "Meter Rent: Rs. $meter_rent<br>";
        echo "Tax (5%): Rs. $tax<br><br>";

        echo "<b>Total Electricity Bill: Rs. " . number_format($total, 2) . "</b><br>";
        echo "Status: $status<br>";

        echo "</div>";
    }

    ?>

</div>

</body>
</html>