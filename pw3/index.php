<?php

function escape($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function postValue(string $field): string
{
    $value = $_POST[$field] ?? '';
    return is_string($value) ? $value : '';
}

$errors = [];

try {
    require __DIR__ . '/connection.inc.php';

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        $productName = postValue('productName');
        $quantityInput = postValue('quantity');
        $unitPriceInput = postValue('unitPrice');

        $quantity = filter_var($quantityInput, FILTER_VALIDATE_FLOAT);
        $unitPrice = filter_var($unitPriceInput, FILTER_VALIDATE_FLOAT);

        if (trim($productName) === '' || !preg_match('/\A.{1,255}\z/us', $productName)) {
            $errors[] = 'Enter a product name of 1 to 255 characters.';
        }
        if ($quantity === false || $quantity < 0 || $quantity > 2147483647 || floor($quantity) !== $quantity) {
            $errors[] = 'Enter a whole-number quantity from 0 to 2147483647.';
        }
        if ($unitPrice === false || !is_finite($unitPrice) || $unitPrice < 0) {
            $errors[] = 'Enter a valid unit price of 0 or more.';
        }

        if ($errors === []) {
            $quantity = (int) $quantity;

            /** @var mysqli_stmt $statement */
            $statement = $mysqliObject->prepare(
                'INSERT INTO products (productName, quantity, unitPrice) VALUES (?, ?, ?)'
            );
            $statement->bind_param('sid', $productName, $quantity, $unitPrice);
            $statement->execute();
            $statement->close();

            header('Location: index.php', true, 303);
            exit;
        }

        http_response_code(422);
    }

    /** @var mysqli_result $products */
    $products = $mysqliObject->query('SELECT * FROM products ORDER BY productId');
    $productCount = $products->num_rows;
} catch (RuntimeException $error) {
    error_log('PW3 Products: ' . ($error->getPrevious() ?? $error)->getMessage());
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('The products page could not be loaded. Check the PHP error log.');
}

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PW3 Products</title>
    <style>
        body { margin: 0; color: #172536; font: 1rem/1.5 system-ui, sans-serif; }
        main { max-width: 48rem; margin: auto; padding: 1.5rem; }
        .errors { color: #9c2020; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.5rem; border: 1px solid #cbd5e1; text-align: left; }
        td { overflow-wrap: anywhere; }
    </style>
</head>
<body>
<main>
    <h1>PW3 Products</h1>
    <?php if ($errors !== []): ?>
        <ul class="errors" role="alert">
            <?php foreach ($errors as $error): ?>
                <li><?= escape($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <p><a href="index.html">Add a product</a></p>

    <h2>Stored products (<?= escape($productCount) ?>)</h2>
    <?php if ($productCount === 0): ?>
        <p>No products yet.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Product name</th>
                    <th scope="col">Quantity</th>
                    <th scope="col">Unit price</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($product = $products->fetch_assoc()): ?>
                    <tr>
                        <td><?= escape($product['productId']) ?></td>
                        <td><?= escape($product['productName']) ?></td>
                        <td><?= escape($product['quantity']) ?></td>
                        <td><?= escape($product['unitPrice']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>
</body>
</html>
<?php
$products->free();
$mysqliObject->close();
