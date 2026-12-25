<?php
include "functions.php";

$login = requireLogin();
$expenses = getExpenses($login);
$id = $_GET["id"] ?? "";
$error = "";

// шукаємо витрату серед витрат цього користувача
if (!isset($expenses[$id])) {
    header("Location: index.php");
    exit;
}
$name = $expenses[$id]["name"];
$price = $expenses[$id]["price"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $price = $_POST["price"];
    $error = checkExpense($name, $price);

    if ($error === "") {
        $expenses[$id]["name"] = $name;
        $expenses[$id]["price"] = (float) $price;
        saveExpenses($login, $expenses);
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Зміна витрати</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Калькулятор витрат</h1>
        <nav>
            <a href="index.php">До списку</a>
        </nav>
    </header>

    <main class="card auth">
        <h2>Зміна витрати</h2>
        <?php if ($error !== ""): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>
        <form method="post" action="edit.php?id=<?= $id ?>">
            <label for="name">Назва позиції</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" maxlength="100" required>
            <label for="price">Вартість, грн</label>
            <input type="number" id="price" name="price" value="<?= htmlspecialchars($price) ?>" min="0.01" max="1000000" step="0.01" required>
            <button type="submit">Зберегти</button>
        </form>
    </main>

    <footer>
        <p>ІДЗ 2. PHP, Калькулятор витрат</p>
    </footer>
</body>
</html>
