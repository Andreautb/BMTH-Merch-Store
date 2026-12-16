<?php

require __DIR__ . '/db.php';

$produkt = nactiProduktPodleId($pripojeni);

if ($produkt['category'] === 'Vinyl') {
    $sekce = 'alba';
    $tridaObrazku = 'vinyl-card';
} else {
    $sekce = 'nabidka';
    $tridaObrazku = '';
}

?>

<!DOCTYPE html>
<html lang="cs">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($produkt['name']) ?></title>
  <link rel="stylesheet" href="../bmth.css">
</head>

<body>
  <main class="container section product-detail">

    <p><a href="../index.php#<?= $sekce ?>">← Zpět do nabídky</a></p>

    <article class="product-detail-layout product-card">

      <!-- Zobrazení obrázku produktu -->
      <?php if ($produkt['image'] !== ''): ?>
        <figure class="<?= $tridaObrazku ?>">
          <img src="../obrázky/<?= rawurlencode($produkt['image']) ?>"
               alt="<?= htmlspecialchars($produkt['name']) ?>">
        </figure>
      <?php endif; ?>

      <div class="card-body">

        <h1><?= htmlspecialchars($produkt['name']) ?></h1>

        <div class="product-meta-row">
          <p class="meta"><?= htmlspecialchars($produkt['category']) ?></p>
          <p class="price">£<?= $produkt['price'] ?></p>
        </div>

        <!-- Rok vydání se zobrazí pouze u vinylů -->
        <?php if ($produkt['category'] === 'Vinyl'): ?>
          <p>Rok vydání: <?= $produkt['release_year'] ?></p>
        <?php endif; ?>

        <p><?= htmlspecialchars($produkt['description']) ?></p>

      </div>
    </article>
  </main>
</body>
</html>