<?php
include "functions.php";

$login = requireLogin();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $expenses = getExpenses($login);
    unset($expenses[$_POST["id"]]);
    saveExpenses($login, $expenses);
}
header("Location: index.php");
