<?php

session_start();

if (empty($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

require __DIR__ . '/db.php';

$nadpis = 'Přidat produkt';
$sql = 'INSERT INTO products (name, category, price, description, image, release_year)
        VALUES (:name, :category, :price, :description, :image, :release_year)';

require __DIR__ . '/product-form.php';
