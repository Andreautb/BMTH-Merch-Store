<?php


session_start();

$hash = '$2a$12$r1ctbduDwhyFWwhXmA4vZ.KQRv9XU6XG1gDVrdiJ.jvgPSbzl4g.a';

// Odhlášení správce
if (isset($_POST['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}

// Kontrola hesla
if (isset($_POST['password'])) {
    $heslo = $_POST['password'];

    if (is_string($heslo) && password_verify($heslo, $hash)) {
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
    }
}

// Přesměrování přihlášeného správce
if (!empty($_SESSION['admin'])) {
    header('Location: admin.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="cs">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Přihlášení do administrace</title>
  <link rel="stylesheet" href="../bmth.css">
</head>

<body>
  <main class="container section admin">

    <p><a href="../index.php#nabidka">← Zpět do nabídky</a></p>

    <h1>Přihlášení do administrace</h1>

    <!-- Hláška při nesprávném hesle -->
    <?php if (isset($_POST['password'])): ?>
      <p class="admin-error" role="alert">Nesprávné heslo.</p>
    <?php endif; ?>

    <!-- Přihlašovací formulář -->
    <form class="admin-form" method="post">

      <label for="password">Heslo správce</label>

      <input type="password" id="password" name="password" required>

      <button class="btn btn-primary" type="submit">
        Přihlásit se
      </button>

    </form>

  </main>
</body>
</html>