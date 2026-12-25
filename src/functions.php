<?php
session_name("expenses"); // окрема сесія, щоб не заважати іншим сайтам на localhost
session_start();
date_default_timezone_set("Europe/Kyiv");

// список користувачів: логін => хеш пароля
function getUsers() {
    $users = [];
    if (file_exists("data/users.txt")) {
        foreach (file("data/users.txt", FILE_IGNORE_NEW_LINES) as $line) {
            [$login, $hash] = explode(":", $line);
            $users[$login] = $hash;
        }
    }

    return $users;
}

// додавання користувача в кінець файлу
function addUser($login, $password) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    file_put_contents("data/users.txt", "$login:$hash\n", FILE_APPEND | LOCK_EX);
}

// вхід: запам'ятовуємо логін у сесії
function logIn($login) {
    session_regenerate_id(true);
    $_SESSION["login"] = $login;
    header("Location: index.php");
    exit;
}

// без входу перенаправляємо на сторінку входу
function requireLogin() {
    if (!isset($_SESSION["login"])) {
        header("Location: login.php");
        exit;
    }

    return $_SESSION["login"];
}

// витрати користувача: id => витрата
function getExpenses($login) {
    $expenses = [];
    if (file_exists("data/expenses_$login.txt")) {
        foreach (file("data/expenses_$login.txt") as $line) {
            $expense = json_decode($line, true);
            $expenses[$expense["id"]] = $expense;
        }
    }

    return $expenses;
}

// одна витрата - один рядок файлу
function expenseToLine($expense) {
    return json_encode($expense, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) . "\n";
}

// додавання витрати в кінець файлу
function addExpense($login, $name, $price, ) {
    $expense = ["id" => uniqid(), "date" => date("d.m.Y"), "type" => "Категорія", "name" => $name, "price" => (float) $price];
    file_put_contents("data/expenses_$login.txt", expenseToLine($expense), FILE_APPEND | LOCK_EX);
}

// перезапис файлу після зміни або видалення витрати
function saveExpenses($login, $expenses) {
    $lines = array_map("expenseToLine", $expenses);
    file_put_contents("data/expenses_$login.txt", $lines, LOCK_EX);
}

// перевірка форми, повертає текст помилки або порожній рядок
function checkExpense($name, $price) {
    if ($name === "") {
        return "Введіть назву позиції.";
    }
    if (!is_numeric($price) || $price < 0.01 || $price > 1000000) {
        return "Вартість має бути числом від 0,01 до 1 000 000.";
    }

    return "";
}

// сума витрат
function total($expenses) {
    return array_sum(array_column($expenses, "price"));
}

// сума у вигляді 1 250,50 грн
function money($sum) {
    return number_format($sum, 2, ",", " ") . " грн";
}
