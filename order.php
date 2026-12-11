<?php
session_start();

require_once __DIR__ . "/config/database.php";

$errors = [];
$success = "";

$name = $_SESSION["user_name"] ?? "";
$email = $_SESSION["user_email"] ?? "";
$address = "";

$stmt = $pdo->query(
    "SELECT id, name, price, stock
     FROM products
     WHERE stock > 0
     ORDER BY name"
);

$products = $stmt->fetchAll();

if (empty($_SESSION["order_csrf"])) {
    $_SESSION["order_csrf"] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["customer_name"] ?? "");
    $email = trim($_POST["customer_email"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $cartJson = $_POST["cart"] ?? "";

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["order_csrf"], $_POST["csrf_token"])
    ) {
        $errors[] = "Invalid request. Please refresh the page.";
    }

    if ($name === "" || strlen($name) > 100) {
        $errors[] = "Please enter a valid name.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email.";
    }

    if ($address === "" || strlen($address) > 1000) {
        $errors[] = "Please enter a valid address.";
    }

    $cart = json_decode($cartJson, true);

    if (!is_array($cart) || empty($cart) || count($cart) > 50) {
        $errors[] = "Please add products to your order.";
    }

    $items = [];
    $total = 0;

    if (empty($errors)) {

        try {

            // Validate product IDs and quantities using database values
            foreach ($cart as $entry) {

                $productId = filter_var(
                    $entry["id"] ?? null,
                    FILTER_VALIDATE_INT
                );

                $quantity = filter_var(
                    $entry["quantity"] ?? null,
                    FILTER_VALIDATE_INT
                );

                if (
                    !$productId || $productId < 1 ||
                    !$quantity || $quantity < 1 || $quantity > 100
                ) {
                    throw new Exception("Invalid product or quantity.");
                }

                $stmt = $pdo->prepare(
                    "SELECT id, name, price, stock
                     FROM products
                     WHERE id = :id"
                );

                $stmt->execute([":id" => $productId]);
                $product = $stmt->fetch();

                if (!$product) {
                    throw new Exception("A selected product does not exist.");
                }

                if ($quantity > $product["stock"]) {
                    throw new Exception(
                        "Not enough stock for " . $product["name"]
                    );
                }

                $itemTotal = (float)$product["price"] * $quantity;
                $total += $itemTotal;

                $items[] = [
                    "id" => $product["id"],
                    "name" => $product["name"],
                    "price" => $product["price"],
                    "quantity" => $quantity,
                    "item_total" => $itemTotal
                ];
            }

            if ($total <= 0 || $total > 1000000) {
                throw new Exception("Invalid order total.");
            }

            $pdo->beginTransaction();

            $userId = $_SESSION["user_id"] ?? null;

            // Create order
            $stmt = $pdo->prepare(
                "INSERT INTO orders
                 (user_id, customer_name, customer_email,
                  address, total_amount)
                 VALUES
                 (:user_id, :name, :email, :address, :total)"
            );

            $stmt->execute([
                ":user_id" => $userId,
                ":name" => $name,
                ":email" => $email,
                ":address" => $address,
                ":total" => $total
            ]);

            $orderId = $pdo->lastInsertId();

            // Save order items and update stock
            foreach ($items as $item) {

                $stmt = $pdo->prepare(
                    "INSERT INTO order_items
                     (order_id, product_id, product_name,
                      quantity, unit_price, item_total)
                     VALUES
                     (:order_id, :product_id, :product_name,
                      :quantity, :unit_price, :item_total)"
                );

                $stmt->execute([
                    ":order_id" => $orderId,
                    ":product_id" => $item["id"],
                    ":product_name" => $item["name"],
                    ":quantity" => $item["quantity"],
                    ":unit_price" => $item["price"],
                    ":item_total" => $item["item_total"]
                ]);

                $stmt = $pdo->prepare(
                    "UPDATE products
                     SET stock = stock - :quantity
                     WHERE id = :id AND stock >= :quantity"
                );

                $stmt->execute([
                    ":quantity" => $item["quantity"],
                    ":id" => $item["id"]
                ]);

                if ($stmt->rowCount() !== 1) {
                    throw new Exception(
                        "Stock changed. Please try again."
                    );
                }
            }

            $pdo->commit();

            header("Location: order.php?success=" . (int)$orderId);
            exit;

        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($e->getMessage());
            $errors[] = $e instanceof Exception
                ? $e->getMessage()
                : "Unable to save your order. Please try again.";
        }
    }
}

// Reload products after a request
$stmt = $pdo->query(
    "SELECT id, name, price, stock
     FROM products
     WHERE stock > 0
     ORDER BY name"
);

$products = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Blossom - Place Your Order</title>
    <link rel="stylesheet" href="style.css">
</head>

<body id="order-page">

<header class="header">
    <h1 id="logo">Blossom</h1>

    <nav class="navbar">
        <a class="nav-link" href="Index.html">Home</a>
        <a class="nav-link" href="flowers.php">Flowers</a>
        <a class="nav-link" href="account.php">Account</a>
        <a class="nav-link" href="order.php">Order</a>
        <a class="nav-link" href="about.html">About</a>
    </nav>
</header>

<section id="order-section" class="section">

    <h2 class="section-title">Place Your Order</h2>

    <?php if (isset($_GET["success"])): ?>

        <h3 class="success">
            Your order was saved successfully!
        </h3>

        <p>
            Order Number:
            <?= (int)$_GET["success"] ?>
        </p>

        <a href="flowers.php">Continue Shopping</a>

    <?php else: ?>

        <?php foreach ($errors as $error): ?>
            <p class="error">
                <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
            </p>
        <?php endforeach; ?>

        <form id="order-form" class="form-box"
              method="POST" action="order.php">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION["order_csrf"]) ?>">

            <input type="hidden" name="cart" id="cart-data">

            <label class="form-label" for="customer-name">Name:</label>
            <br>

            <input class="input-field" type="text"
                   id="customer-name" name="customer_name"
                   maxlength="100"
                   value="<?= htmlspecialchars($name) ?>" required>

            <br><br>

            <label class="form-label" for="customer-email">Email:</label>
            <br>

            <input class="input-field" type="email"
                   id="customer-email" name="customer_email"
                   value="<?= htmlspecialchars($email) ?>" required>

            <br><br>

            <label class="form-label" for="flower">Select Flower:</label>
            <br>

            <select class="input-field" id="flower">

                <?php foreach ($products as $product): ?>

                    <option
                        value="<?= (int)$product["id"] ?>"
                        data-price="<?= htmlspecialchars($product["price"]) ?>"
                        data-stock="<?= (int)$product["stock"] ?>">

                        <?= htmlspecialchars($product["name"]) ?>
                        - <?= number_format((float)$product["price"], 2) ?> SAR
                        (Stock: <?= (int)$product["stock"] ?>)

                    </option>

                <?php endforeach; ?>

            </select>

            <br><br>

            <label class="form-label" for="quantity">Quantity:</label>
            <br>

            <input class="input-field" type="number"
                   id="quantity" min="1" max="100"
                   step="1" value="1">

            <br>

            <span class="error" id="quantity-error"></span>

            <p id="price-details"></p>

            <input class="button" type="button"
                   id="add-button" value="Add to Order">

            <h3>Your Order</h3>

            <div id="order-items"></div>

            <span class="error" id="items-error"></span>

            <p id="order-total">Order Total: 0 SAR</p>

            <label class="form-label" for="address">Address:</label>
            <br>

            <textarea class="input-field"
                      id="address" name="address"
                      required><?= htmlspecialchars($address) ?></textarea>

            <br><br>

            <input class="button" type="submit"
                   value="Submit Order">

        </form>

    <?php endif; ?>

</section>

<footer class="footer">
    <p>Contact:
        <a class="footer-link" href="mailto:blossom@gmail.com">
            blossom@gmail.com
        </a>
    </p>
    <p>© 2026 Blossom Flower Shop</p>
</footer>

<script>

const products = <?= json_encode(
    array_map(function ($p) {
        return [
            "id" => (int)$p["id"],
            "name" => $p["name"],
            "price" => (float)$p["price"],
            "stock" => (int)$p["stock"]
        ];
    }, $products),
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
) ?>;

const flower = document.getElementById("flower");
const quantity = document.getElementById("quantity");
const addButton = document.getElementById("add-button");
const orderForm = document.getElementById("order-form");

const orderItems = document.getElementById("order-items");
const orderTotal = document.getElementById("order-total");
const priceDetails = document.getElementById("price-details");
const cartData = document.getElementById("cart-data");

const quantityError = document.getElementById("quantity-error");
const itemsError = document.getElementById("items-error");

let cart = [];

function getSelectedProduct() {
    return products.find(p => p.id === Number(flower.value));
}

function updateCart() {

    orderItems.innerHTML = "";

    let total = 0;

    cart.forEach((item, index) => {

        const row = document.createElement("p");

        const text = document.createElement("span");

        text.textContent =
            item.name + " × " + item.quantity +
            " = " + (item.price * item.quantity).toFixed(2) + " SAR ";

        const remove = document.createElement("button");

        remove.type = "button";
        remove.textContent = "Remove";

        remove.addEventListener("click", function () {
            cart.splice(index, 1);
            updateCart();
        });

        row.appendChild(text);
        row.appendChild(remove);

        orderItems.appendChild(row);

        total += item.price * item.quantity;

    });

    orderTotal.textContent = "Order Total: " + total.toFixed(2) + " SAR";

    cartData.value = JSON.stringify(
        cart.map(item => ({
            id: item.id,
            quantity: item.quantity
        }))
    );
}

function showPrice() {

    const product = getSelectedProduct();
    const amount = Number(quantity.value);

    if (!product) {
        priceDetails.textContent = "No products available.";
        return;
    }

    if (!Number.isInteger(amount) || amount < 1 || amount > 100) {
        quantityError.textContent =
            "Please enter a whole number from 1 to 100.";
        priceDetails.textContent = "";
        return;
    }

    quantityError.textContent = "";

    priceDetails.textContent =
        "Price: " + product.price + " SAR × " +
        amount + " = " + (product.price * amount) + " SAR";
}

flower.addEventListener("change", showPrice);
quantity.addEventListener("input", showPrice);

addButton.addEventListener("click", function () {

    const product = getSelectedProduct();
    const amount = Number(quantity.value);

    if (!product || !Number.isInteger(amount) || amount < 1 || amount > 100) {
        showPrice();
        return;
    }

    const existing = cart.find(item => item.id === product.id);

    const currentQuantity = existing ? existing.quantity : 0;

    if (currentQuantity + amount > product.stock) {
        quantityError.textContent = "Not enough stock available.";
        return;
    }

    if (existing) {
        existing.quantity += amount;
    } else {
        cart.push({
            id: product.id,
            name: product.name,
            price: product.price,
            quantity: amount
        });
    }

    quantityError.textContent = "";
    itemsError.textContent = "";

    updateCart();
});

orderForm.addEventListener("submit", function (event) {

    updateCart();

    if (cart.length === 0) {
        event.preventDefault();
        itemsError.textContent =
            "Please add at least one product to your order.";
    }

});

showPrice();
updateCart();

</script>

</body>
</html>