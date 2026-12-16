<?php

// Šablona karty potřebuje produkt z hlavní stránky.
if (!isset($produkt)) {
    http_response_code(404);
    exit;
}
?>

<a class="catalog-card-link" href="php/read.php?id=<?= $produkt['id'] ?>" aria-label="Detail produktu: <?= htmlspecialchars($produkt['name']) ?>">
  <?php if ($produkt['image'] !== ''): ?>
    <figure class="card-media">
      <img src="obrázky/<?= rawurlencode($produkt['image']) ?>" alt="" loading="lazy">
    </figure>
  <?php endif; ?>

  <div class="card-body">
    <h3><?= htmlspecialchars($produkt['name']) ?></h3>
    <div class="product-meta-row">
      <p class="meta"><?= htmlspecialchars($produkt['category']) ?></p>
      <p class="price">£<?= $produkt['price'] ?></p>
    </div>
  </div>
</a>
