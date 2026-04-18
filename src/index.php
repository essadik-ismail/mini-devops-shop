<?php

require_once __DIR__ . '/config/database.php';

$connection = getDatabaseConnection();
$errors = [];
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $categoryId = (int) ($_POST['category_id'] ?? 0);

    if ($name === '') {
        $errors[] = 'Product name is required.';
    }

    if ($price === '' || !is_numeric($price) || (float) $price < 0) {
        $errors[] = 'Price must be a valid positive number.';
    }

    if ($categoryId <= 0) {
        $errors[] = 'Please choose a category.';
    }

    if (empty($errors)) {
        $statement = $connection->prepare(
            'INSERT INTO products (name, price, category_id) VALUES (?, ?, ?)'
        );
        $priceValue = (float) $price;
        $statement->bind_param('sdi', $name, $priceValue, $categoryId);
        $statement->execute();
        $statement->close();

        header('Location: /?success=1');
        exit;
    }
}

if (isset($_GET['success'])) {
    $successMessage = 'Product added successfully.';
}

$categoriesResult = $connection->query('SELECT id, name FROM categories ORDER BY name ASC');
$categories = $categoriesResult->fetch_all(MYSQLI_ASSOC);

$productsResult = $connection->query(
    'SELECT products.id, products.name, products.price, categories.name AS category_name
     FROM products
     INNER JOIN categories ON categories.id = products.category_id
     ORDER BY products.id DESC'
);
$products = $productsResult->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini DevOps Shop</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f4f7fb;
            --card: #ffffff;
            --text: #1c2430;
            --accent: #1f6feb;
            --border: #d8e0ea;
            --success: #0f9d58;
            --error: #d93025;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #eef4ff 0%, var(--bg) 100%);
            color: var(--text);
        }

        .container {
            max-width: 960px;
            margin: 40px auto;
            padding: 24px;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 10px 30px rgba(31, 111, 235, 0.08);
            margin-bottom: 24px;
        }

        h1, h2 {
            margin-top: 0;
        }

        form {
            display: grid;
            gap: 16px;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        }

        .full-width {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, select, button {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid var(--border);
            font-size: 16px;
        }

        button {
            background: var(--accent);
            color: #fff;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            opacity: 0.92;
        }

        .message {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 16px;
        }

        .success {
            background: rgba(15, 157, 88, 0.12);
            color: var(--success);
        }

        .error {
            background: rgba(217, 48, 37, 0.12);
            color: var(--error);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid var(--border);
            text-align: left;
        }

        th {
            background: #f8fbff;
        }

        .empty-state {
            color: #61758a;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Mini DevOps Shop</h1>
            <p>Add products, assign categories, and view everything from a PHP app running in Docker.</p>

            <?php if ($successMessage !== ''): ?>
                <div class="message success"><?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="message error">
                    <?= htmlspecialchars(implode(' ', $errors), ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/">
                <div>
                    <label for="name">Product Name</label>
                    <input id="name" name="name" type="text" placeholder="Laptop" required>
                </div>

                <div>
                    <label for="price">Price</label>
                    <input id="price" name="price" type="number" min="0" step="0.01" placeholder="799.99" required>
                </div>

                <div>
                    <label for="category_id">Category</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Choose a category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int) $category['id']; ?>">
                                <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="full-width">
                    <button type="submit">Add Product</button>
                </div>
            </form>
        </div>

        <div class="card">
            <h2>Products</h2>

            <?php if (empty($products)): ?>
                <p class="empty-state">No products found.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Category</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?= (int) $product['id']; ?></td>
                                <td><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>$<?= number_format((float) $product['price'], 2); ?></td>
                                <td><?= htmlspecialchars($product['category_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
