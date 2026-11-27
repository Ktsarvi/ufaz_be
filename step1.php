<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 1 - Credit Repayment Schedule</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }
        table {
            border-collapse: collapse;
            width: 500px;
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

    <h2>Loan Repayment Schedule (Step 1)</h2>

    <?php
    // --- Initial Data ---
    // Example 1 values:
    // $amount = 4000;
    // $deposit = 1000;
    // $months = 3;

    // Example 2 values:
    $amount = 8699.95;
    $deposit = 1249.90;
    $months = 15;

    // --- Calculated Values ---
    $balance = $amount - $deposit;
    $monthly = round($balance / $months, 2);
    ?>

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
            // Loop to generate each repayment row
            for ($i = 0; $i < $months; $i++) {
                // Generate date incremented by $i months using strtotime
                $date = date('d/m/Y', strtotime("+$i month"));

                // Deduct monthly payment from the remaining balance
                $balance -= $monthly;

                // Avoid small floating-point discrepancies on the last installment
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

</body>
</html>
