<?php

session_start();

if (empty($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

require __DIR__ . '/db.php';

$produkt = nactiProduktPodleId($pripojeni);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Smažeme jen produkt s vybraným ID.
    $sqlSmazaniProduktu = 'DELETE FROM products WHERE id = :id';
    $dotazProSmazani = $pripojeni->prepare($sqlSmazaniProduktu);
    $dotazProSmazani->execute(['id' => $produkt['id']]);
    header('Location: admin.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="cs">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Smazat produkt | BMTH Fan Merch Store</title>
  <link rel="stylesheet" href="../bmth.css?v=3">
</head>
<body>
  <main class="container section admin">
    <p><a href="../index.php#nabidka">← Zpět do nabídky</a></p>
    <h1>Smazat produkt</h1>

<p>Opravdu chceš smazat <strong><?= htmlspecialchars($produkt['name']) ?></strong>?</p>

<form method="post">
  <button class="btn btn-primary" type="submit">Ano, smazat</button>
  <a href="admin.php">Zrušit</a>
</form>
  </main>
</body>
</html>
