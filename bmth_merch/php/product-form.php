<?php

if (!isset($sql, $nadpis)) {
    http_response_code(404);
    exit;
}

$kategorieProduktu = ['Oblečení', 'Doplňky', 'Vinyl'];
$chyba = '';

// Do výběru patří jen obrázky ze složky projektu
$obrazky = [];
foreach (glob(__DIR__ . '/../obrázky/*.*') ?: [] as $cesta) {
    $pripona = strtolower(pathinfo($cesta, PATHINFO_EXTENSION));
    if (in_array($pripona, ['jpg', 'jpeg', 'png', 'webp'], true)) {
        $obrazky[] = basename($cesta);
    }
}

// Při úpravě vezmeme původní hodnoty, nový formulář začíná prázdný
$produkt = $udajeProduktu ?? [
    'name' => '',
    'category' => 'Oblečení',
    'price' => '',
    'release_year' => '',
    'description' => '',
    'image' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Z formuláře přečteme pouze údaje, které se ukládají do databáze
    $produkt = [];
    foreach (['name', 'category', 'price', 'release_year', 'description', 'image'] as $pole) {
        $produkt[$pole] = trim((string) filter_input(INPUT_POST, $pole));
    }

    $nazev = $produkt['name'];
    $popis = $produkt['description'];
    $cena = $produkt['price'];
    $kategorie = $produkt['category'];
    $obrazek = $produkt['image'];

    // U oblečení a doplňků se rok neukládá.
    if ($kategorie !== 'Vinyl') {
        $produkt['release_year'] = null;
    }

    // Kontrola údajů před uložením.
    if ($nazev === '' || iconv_strlen($nazev, 'UTF-8') > 100) {
        $chyba = 'Vyplň název do 100 znaků.';
    } elseif ($popis === '' || iconv_strlen($popis, 'UTF-8') > 500) {
        $chyba = 'Vyplň popis do 500 znaků.';
    } elseif (!ctype_digit($cena) || strlen($cena) > 4) {
        $chyba = 'Zadej cenu v celých librách od 0 do 9999.';
    } elseif (!in_array($kategorie, $kategorieProduktu, true)) {
        $chyba = 'Vyber kategorii z nabídky.';
    } elseif ($obrazek !== '' && !in_array($obrazek, $obrazky, true)) {
        $chyba = 'Vyber obrázek z nabídky.';
    } elseif ($kategorie === 'Vinyl') {
        $rok = filter_var($produkt['release_year'], FILTER_VALIDATE_INT);
        if ($rok < 1900 || $rok > 2100) {
            $chyba = 'U vinylu vyplň rok vydání od 1900 do 2100.';
        }
    }

    // create.php dodá INSERT, update.php dodá UPDATE a ID produktu.
    if ($chyba === '') {
        if (isset($idProduktu)) {
            $produkt['id'] = $idProduktu;
        }

        $dotaz = $pripojeni->prepare($sql);
        $dotaz->execute($produkt);
        header('Location: admin.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $nadpis ?> | BMTH Fan Merch Store</title>
  <link rel="stylesheet" href="../bmth.css?v=3">
</head>
<body>
  <main class="container section admin">
    <p><a href="../index.php#nabidka">← Zpět do nabídky</a></p>
    <h1><?= $nadpis ?></h1>

    <?php if ($chyba !== ''): ?>
      <p class="admin-error" role="alert"><?= $chyba ?></p>
    <?php endif; ?>

    <!-- Společný formulář pro přidání a úpravu produktu. -->
    <form class="admin-form" method="post">

      <label for="name">Název</label>
      <input id="name" name="name" maxlength="100" value="<?= htmlspecialchars($produkt['name']) ?>" required>

      <label for="category">Kategorie</label>
      <select id="category" name="category">
        <?php foreach ($kategorieProduktu as $kategorie): ?>
          <option value="<?= $kategorie ?>"
                  <?php if ($produkt['category'] === $kategorie) echo 'selected'; ?>>
            <?= $kategorie ?>
          </option>
        <?php endforeach; ?>
      </select>

      <label for="price">Cena v celých librách (£)</label>

      <input type="number" id="price" name="price" min="0" max="9999" value="<?= htmlspecialchars($produkt['price']) ?>" required>

      <label for="release_year">Rok vydání (povinný u vinylu)</label>
      <input type="number" id="release_year" name="release_year" min="1900" max="2100"
             value="<?= htmlspecialchars((string) $produkt['release_year']) ?>">

      <label for="description">Popis</label>

      <textarea id="description" name="description" rows="3" maxlength="500" required><?= htmlspecialchars($produkt['description']) ?></textarea>

      <label for="image">Obrázek</label>

      <select id="image" name="image">
        <option value="">Bez obrázku</option>
        <?php foreach ($obrazky as $obrazek): ?>
          <option value="<?= htmlspecialchars($obrazek) ?>"
                  <?php if ($produkt['image'] === $obrazek) echo 'selected'; ?>>
            <?= htmlspecialchars($obrazek) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <button class="btn btn-primary" type="submit">Uložit produkt</button>
      <a href="admin.php">Zrušit</a>
    </form>
  </main>
</body>
</html>
