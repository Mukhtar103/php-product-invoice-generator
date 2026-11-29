
<?php


define("TAX_RATE", 0.05);
define("DISCOUNT_RATE", 0.10);
define("DISCOUNT_THRESHOLD", 20000);

// Product Array
$products = [
    [
        "name" => "Laptop",
        "category" => "Computers",
        "price" => 35000,
        "quantity" => 1
    ],
    [
        "name" => "Keyboard",
        "category" => "Accessories",
        "price" => 1500,
        "quantity" => 2
    ],
    [
        "name" => "Mouse",
        "category" => "Accessories",
        "price" => 800,
        "quantity" => 2
    ],
    [
        "name" => "Monitor",
        "category" => "Displays",
        "price" => 8500,
        "quantity" => 1
    ],
    [
        "name" => "Headphones",
        "category" => "Audio",
        "price" => 2000,
        "quantity" => 1
    ]
];


function calculateLineTotal($price, $quantity)
{
    return $price * $quantity;
}

function calculateSubtotal($products)
{
    $subtotal = 0;

    foreach ($products as $product) {
        $subtotal += calculateLineTotal(
            $product["price"],
            $product["quantity"]
        );
    }

    return $subtotal;
}

function calculateDiscount($subtotal)
{
    if ($subtotal >= DISCOUNT_THRESHOLD) {
        return $subtotal * DISCOUNT_RATE;
    }

    return 0;
}

function calculateTax($amount)
{
    return $amount * TAX_RATE;
}

function calculatePayable($subtotal, $discount, $tax)
{
    return $subtotal - $discount + $tax;
}

function formatMoney($amount)
{
    return number_format($amount, 2) . " AFN";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    foreach ($products as $index => $product) {

        $input = $_POST["quantity"][$index]
            ?? $product["quantity"];

        $quantity = filter_var(
            $input,
            FILTER_VALIDATE_INT,
            [
                "options" => [
                    "min_range" => 0,
                    "max_range" => 100
                ]
            ]
        );

        if ($quantity !== false) {
            $products[$index]["quantity"] = $quantity;
        }
    }
}


$subtotal = calculateSubtotal($products);

$discount = calculateDiscount($subtotal);

$taxableAmount = $subtotal - $discount;

$tax = calculateTax($taxableAmount);

$finalTotal = calculatePayable(
    $subtotal,
    $discount,
    $tax
);


$totalItems = 0;

foreach ($products as $product) {
    $totalItems += $product["quantity"];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>InvoicePro | Product Invoice Generator</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <main class="container">

        <header class="page-header">

            <div class="brand">
                <div class="logo">IP</div>

                <div>
                    <h1>InvoicePro</h1>
                    <p>Product Invoice Generator</p>
                </div>
            </div>

            <div class="course-label">
                Web Development II
            </div>

        </header>

        <section class="invoice">

            <div class="invoice-header">

                <div>
                    <span class="eyebrow">
                        SALES DOCUMENT
                    </span>

                    <h2>Invoice</h2>

                    <p>Product purchase summary</p>
                </div>

                <div class="invoice-info">

                    <strong>INV-0001</strong>

                    <p>
                        Date:
                        <?= date("d M Y") ?>
                    </p>

                    <span class="status">
                        Generated
                    </span>

                </div>

            </div>

            <div class="customer-section">

                <div>
                    <span class="eyebrow">
                        BILLED TO
                    </span>

                    <h3>Walk-in Customer</h3>

                    <p>Kabul, Afghanistan</p>
                </div>

                <div>
                    <span class="eyebrow">
                        PREPARED BY
                    </span>

                    <h3>InvoicePro Store</h3>

                    <p>PHP Mini Project</p>
                </div>

            </div>

            <div class="stats">

                <div class="stat-card">

                    <span>Product Types</span>

                    <strong>
                        <?= count($products) ?>
                    </strong>

                </div>

                <div class="stat-card">

                    <span>Total Items</span>

                    <strong>
                        <?= $totalItems ?>
                    </strong>

                </div>

                <div class="stat-card">

                    <span>Discount Rate</span>

                    <strong>
                        <?= $discount > 0
                            ? DISCOUNT_RATE * 100
                            : 0 ?>%
                    </strong>

                </div>

            </div>

            <form method="POST">

                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>
                                <th>No.</th>
                                <th>Product</th>
                                <th>Unit Price</th>
                                <th>Quantity</th>
                                <th>Line Total</th>
                            </tr>

                        </thead>

                        <tbody>

                        <?php foreach ($products as $index => $product): ?>

                            <tr>

                                <td>
                                    <?= $index + 1 ?>
                                </td>

                                <td>

                                    <strong>
                                        <?= htmlspecialchars($product["name"]) ?>
                                    </strong>

                                    <span class="category">
                                        <?= htmlspecialchars($product["category"]) ?>
                                    </span>

                                </td>

                                <td>
                                    <?= formatMoney($product["price"]) ?>
                                </td>

                                <td>

                                    <input
                                        type="number"
                                        name="quantity[<?= $index ?>]"
                                        value="<?= $product["quantity"] ?>"
                                        min="0"
                                        max="100"
                                        required
                                    >

                                </td>

                                <td class="line-total">

                                    <?= formatMoney(
                                        calculateLineTotal(
                                            $product["price"],
                                            $product["quantity"]
                                        )
                                    ) ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

                <div class="invoice-bottom">

                    <div class="notes">

                        <h3>Invoice Notes</h3>

                        <p>
                            Orders of 20,000 AFN or more
                            receive a 10% discount.
                        </p>

                        <p>
                            A 5% tax is applied after
                            the discount.
                        </p>

                        <?php if ($discount > 0): ?>

                            <div class="discount-message">
                                Discount successfully applied.
                            </div>

                        <?php else: ?>

                            <div class="normal-message">
                                No discount applied.
                            </div>

                        <?php endif; ?>

                    </div>

                    <div class="summary">

                        <div class="summary-row">

                            <span>Subtotal</span>

                            <strong>
                                <?= formatMoney($subtotal) ?>
                            </strong>

                        </div>

                        <div class="summary-row">

                            <span>Discount</span>

                            <strong class="discount">

                                -<?= formatMoney($discount) ?>

                            </strong>

                        </div>

                        <div class="summary-row">

                            <span>
                                Tax (<?= TAX_RATE * 100 ?>%)
                            </span>

                            <strong>
                                <?= formatMoney($tax) ?>
                            </strong>

                        </div>

                        <div class="grand-total">

                            <span>TOTAL PAYABLE</span>

                            <h2>
                                <?= formatMoney($finalTotal) ?>
                            </h2>

                        </div>

                    </div>

                </div>

                <div class="actions">

                    <a href="index.php"
                       class="btn btn-secondary">

                        Reset Invoice

                    </a>

                    <button type="submit"
                            class="btn btn-primary">

                        Update Invoice

                    </button>

                    <button type="button"
                            class="btn btn-dark"
                            onclick="window.print()">

                        Print Invoice

                    </button>

                </div>

            </form>

            <footer class="invoice-footer">

                <p>Thank you for your purchase.</p>

                <p>
                    Generated by InvoicePro
                    | PHP Mini Project
                </p>

            </footer>

        </section>

        <footer class="page-footer">

            <p>
                Kabul University |
                Faculty of Computer Science
            </p>

            <p>
                Web Development II - Lecture 02
            </p>

        </footer>

    </main>

</body>

</html>
