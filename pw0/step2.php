<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 2 - Credit Repayment Schedule Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }
        .form-container {
            margin-bottom: 30px;
            padding: 20px;
            width: 450px;
            background-color: #f9f9f9;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: inline-block;
            width: 220px;
            font-weight: bold;
        }
        input[type="number"], input[type="text"] {
            width: 180px;
            padding: 6px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            padding: 8px 18px;
            cursor: pointer;
            font-weight: bold;
        }
        table {
            border-collapse: collapse;
            width: 500px;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid black;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h2>Credit / Loan Repayment Schedule</h2>

    <?php
    // Default initial values requested for testing
    $amount = isset($_POST['amount']) ? (float)$_POST['amount'] : 8699.95;
    $deposit = isset($_POST['deposit']) ? (float)$_POST['deposit'] : 1249.90;
    $months = isset($_POST['months']) ? (int)$_POST['months'] : 15;
    ?>

    <!-- Step 2: Web Form to enter initial values -->
    <div class="form-container">
        <form method="POST" action="">
            <div class="form-group">
                <label for="amount">Amount:</label>
                <input type="number" step="0.01" id="amount" name="amount" value="<?= htmlspecialchars($amount) ?>" required>
            </div>

            <div class="form-group">
                <label for="deposit">Initial deposit:</label>
                <input type="number" step="0.01" id="deposit" name="deposit" value="<?= htmlspecialchars($deposit) ?>" required>
            </div>

            <div class="form-group">
                <label for="months">Number of monthly payments:</label>
                <input type="number" step="1" min="1" id="months" name="months" value="<?= htmlspecialchars($months) ?>" required>
            </div>

            <input type="submit" name="calculate" value="Generate Schedule">
        </form>
    </div>

    <?php
    // Process form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_POST['calculate'])) {
        // Calculate balance and monthly payment
        $balance = $amount - $deposit;

        if ($months > 0 && $balance > 0) {
            $monthly = round($balance / $months, 2);
    ?>
            <h3>Repayment Schedule Table</h3>
            <p><strong>Total to reimburse:</strong> <?= number_format($balance, 2) ?> | <strong>Monthly payment:</strong> <?= number_format($monthly, 2) ?></p>

            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Monthly</th>
                        <th>Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // For loop to generate each table row
                    for ($i = 0; $i < $months; $i++) {
                        // Increments month using strtotime
                        $date = date('d/m/Y', strtotime("+$i month"));

                        // Deduct monthly payment
                        $balance -= $monthly;

                        // Ensure last balance accurately resolves to 0.00
                        if ($i == $months - 1 || abs($balance) < 0.01) {
                            $balance = 0.00;
                        }
                    ?>
                        <tr>
                            <td><?= $date ?></td>
                            <td><?= number_format($monthly, 2) ?></td>
                            <td><?= number_format($balance, 2) ?></td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
    <?php
        } elseif ($balance <= 0) {
            echo "<p style='color: green;'><strong>No loan balance to reimburse (Deposit is equal to or greater than the total amount).</strong></p>";
        } else {
            echo "<p style='color: red;'><strong>Please enter a valid number of months.</strong></p>";
        }
    }
    ?>

</body>
</html>
