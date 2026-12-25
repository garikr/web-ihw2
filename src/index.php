<?php
include "functions.php";

$login = requireLogin();
$name = "";
$price = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $price = $_POST["price"];
    $error = checkExpense($name, $price);

    if ($error === "") {
        addExpense($login, $name, $price);
        header("Location: index.php");
        exit;
    }
}

$expenses = array_reverse(getExpenses($login)); // нові зверху
$month = array_filter($expenses, fn($e) => substr($e["date"], 3) === date("m.Y"));
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Калькулятор витрат</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Калькулятор витрат</h1>
        <nav>
            <span><?= $login ?></span>
            <a href="logout.php">Вийти</a>
        </nav>
    </header>

    <main>
        <section class="totals">
            <div class="card">
                <span>Усього витрачено</span>
                <strong><?= money(total($expenses)) ?></strong>
            </div>
            <div class="card">
                <span>За цей місяць</span>
                <strong><?= money(total($month)) ?></strong>
            </div>
        </section>

        <section class="card">
            <h2>Нова витрата</h2>
            <?php if ($error !== ""): ?>
                <p class="error"><?= $error ?></p>
            <?php endif; ?>
            <form method="post" action="index.php" class="row">
                <div>
                    <label for="name">Назва позиції</label>
                    <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" maxlength="100" required>
                </div>
                <div>
                    <label for="price">Вартість, грн</label>
                    <input type="number" id="price" name="price" value="<?= htmlspecialchars($price) ?>" min="0.01" max="1000000" step="0.01" required>
                </div>
                <button type="submit">Додати</button>
            </form>
        </section>

        <section class="card">
            <h2>Мої витрати (<?= count($expenses) ?>)</h2>
            <?php if (count($expenses) === 0): ?>
                <p>Витрат поки немає.</p>
            <?php else: ?>
                <table>
                    <tr>
                        <th>Дата</th>
                        <th>Назва</th>
                        <th>Категорія</th>
                        <th class="price">Вартість</th>
                        <th></th>
                    </tr>
                    <?php foreach ($expenses as $expense): ?>
                        <tr>
                            <td class="date"><?= $expense["date"] ?></td>
                            <td class="name"><?= htmlspecialchars($expense["name"]) ?></td>
                            <td class="price"><?= money($expense["price"]) ?></td>
                            <td><?= $expense["type"]?></td>
                            <td>
                                <form method="post" action="delete.php" class="actions" onsubmit="return confirm('Видалити витрату?')">
                                    <a href="edit.php?id=<?= $expense["id"] ?>" class="button">Змінити</a>
                                    <input type="hidden" name="id" value="<?= $expense["id"] ?>">
                                    <button type="submit" class="delete">Видалити</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <p>ІДЗ 2. PHP, Калькулятор витрат</p>
    </footer>
</body>
</html>
