<?php
// Připojení databázi 
$adresaDatabaze = 'mysql:host=127.0.0.1;port=3307;dbname=bmth_merch_;charset=utf8mb4';

try {
    $pripojeni = new PDO($adresaDatabaze, 'root', 'root');
    $pripojeni->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $chyba) {
    exit('Připojení k databázi se nezdařilo.');
}

// Tuto funkci používáme ve třech souborech:
// read.php = zobrazení detailu produktu
// update.php = předvyplnění formuláře při úpravě produktu
// delete.php = zobrazení produktu, který chceme smazat
function nactiProduktPodleId($pripojeni)
{
    $idProduktu = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if ($idProduktu > 0) {

        $dotaz = $pripojeni->prepare('SELECT * FROM products WHERE id = :id');
        $dotaz->execute(['id' => $idProduktu]);
        $produkt = $dotaz->fetch();

        if ($produkt) {
            return $produkt;
        }
    }

    http_response_code(404);
    exit('Produkt nebyl nalezen.');
}