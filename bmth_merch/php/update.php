<?php

session_start();

// Do správy produktů smí jen přihlášený správce.
if (empty($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

require __DIR__ . '/db.php';

$udajeProduktu = nactiProduktPodleId($pripojeni);
// ID si uložíme, protože $udajeProduktu se při odeslání formuláře přepíše.
$idProduktu = $udajeProduktu['id'];
$nadpis = 'Upravit produkt';
// UPDATE upraví jen produkt s vybraným ID.
$sql = 'UPDATE products SET name = :name, category = :category, price = :price,
        description = :description, image = :image, release_year = :release_year
        WHERE id = :id';

// Obě stránky používají stejný formulář.
require __DIR__ . '/product-form.php';
