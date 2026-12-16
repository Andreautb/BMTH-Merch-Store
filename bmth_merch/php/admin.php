<?php

session_start();

// Pokud správce není přihlášený, přesměruj ho na přihlášení
if (empty($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

require __DIR__ . '/db.php';

// Vyhledání produktů podle části názvu
$hledanyNazev = filter_input(INPUT_GET, 'q') ?? '';
$sql = "SELECT * FROM products WHERE name LIKE ? ORDER BY id";
$dotaz = $pripojeni->prepare($sql);
$dotaz->execute(['%' . $hledanyNazev . '%']);
$nalezeneProdukty = $dotaz->fetchAll();
?>

<!DOCTYPE html>
<html lang="cs">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Administrace | BMTH Fan Merch Store</title>
  <link rel="stylesheet" href="../bmth.css?v=3">
</head>
<body>
  <main class="container section admin">
    <p><a href="../index.php#nabidka">← Zpět do nabídky</a></p>
    <h1>Administrace</h1>
    <div class="admin-toolbar">


      <a class="btn btn-primary" href="create.php">+ Přidat produkt</a>
      <form action="login.php" method="post">
        <button class="btn btn-secondary" name="logout" value="1">Odhlásit se</button>
      </form>
    </div>

    <section class="admin-inventory" aria-labelledby="inventory-title">
      <h2 id="inventory-title">Produkty v nabídce</h2>

      <form method="get" class="inventory-search">
        <label for="product-search">Hledat podle názvu</label>
        <div class="inventory-search-controls">
          <!-- value ponechá v políčku hledaný text i po odeslání. -->
          <input type="search" name="q" id="product-search"
                 value="<?= htmlspecialchars($hledanyNazev) ?>"
                 placeholder="Např. spirit nebo suicide">
          <button class="btn btn-primary" type="submit">Hledat</button>
          <!-- Vymazat se ukáže jen po zadání textu. -->
          <?php if ($hledanyNazev !== ''): ?>
            <a class="btn btn-secondary" href="admin.php">Vymazat</a>
          <?php endif; ?>
        </div>
      </form>

      <!-- count spočítá výsledky, včetně případu, kdy je jich nula. -->
      <p id="search-summary">Počet zobrazených produktů: <?= count($nalezeneProdukty) ?></p>

      <ul class="admin-products inventory-list">
        <?php foreach ($nalezeneProdukty as $produkt): ?>
          <li>
            <!-- htmlspecialchars upraví speciální znaky pro výpis do HTML. -->
            <div class="inventory-item">
              <strong><?= htmlspecialchars($produkt['name']) ?></strong>
              <div class="inventory-meta"><?= htmlspecialchars($produkt['category']) ?> · £<?= $produkt['price'] ?></div>
            </div>
            <!-- ID v odkazu určí, který produkt se upraví nebo smaže. -->
            <div class="inventory-actions">
              <a class="inventory-action" href="update.php?id=<?= $produkt['id'] ?>">Upravit</a>
              <a class="inventory-action inventory-delete" href="delete.php?id=<?= $produkt['id'] ?>">Smazat</a>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>
  </main>
</body>
</html>