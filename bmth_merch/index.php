<?php

require __DIR__ . '/php/db.php';

// Oblečení a doplňky patří do hlavní nabídky
$dotazNaObleceniADoplnky = $pripojeni->query("SELECT * FROM products WHERE category <> 'Vinyl' ORDER BY id");
$seznamObleceniADoplnku = $dotazNaObleceniADoplnky->fetchAll();

// Vinyly mají vlastní sekci
$dotazNaVinyly = $pripojeni->query("SELECT * FROM products WHERE category = 'Vinyl' ORDER BY release_year DESC, id");
$seznamVinylu = $dotazNaVinyly->fetchAll();
?>
<!DOCTYPE html>
<html lang="cs">
<head>
  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>BMTH Fan Merch Store</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">

  <link rel="stylesheet" href="bmth.css?v=3">
</head>

<body>
  <header class="site-header">

 <div class="container header-bar">

  <div class="logo">
    <span class="logo-mark">BMTH</span>

    <span class="logo-text">Fan Merch Store</span>
  </div>

  <nav class="main-nav">

    <ul>
      <li><a href="#o-kapele">O kapele</a></li>
      <li><a href="#nabidka">Nabídka</a></li>
      <li><a href="#alba">Vinyly</a></li>
      <li><a href="#kontakt">Kontakt</a></li>
    </ul>
  </nav>
</div>

    <section class="hero container">

      <div class="hero-text">

        <p class="eyebrow">Ukázkový fanouškovský e-shop</p>

        <h1>BMTH Fan Merch Store</h1>

        <p class="lead">
          Objev výběr merche Bring Me The Horizon inspirovaný výraznými érami kapely.
          V nabídce najdeš oblečení, doplňky i vinyly, které propojují temný design,
          symboliku alb a charakteristický styl BMTH.
        </p>
       
        <div class="hero-actions">

          <a class="btn btn-primary" href="#nabidka">Prohlédnout merch</a>
          <a class="btn btn-secondary" href="#alba">Zobrazit vinyly</a>
         
        </div>
      </div>

      <div class="hero-image">

        <img src="obrázky/bmth.webp" alt="Stylizovaný vizuál inspirovaný estetikou Bring Me The Horizon">
        
      </div>
    </section>
  </header>

  <main>

    <section class="section container" id="o-kapele">
  
      <div class="section-heading">

        <p class="section-label">O kapele</p>

        <h2>Základní informace o Bring Me The Horizon</h2>
      </div>

      <div class="band-intro">
       
        <figure class="band-visual">
          <img src="obrázky/star3.webp" alt="Stylizovaný vizuál inspirovaný estetikou Bring Me The Horizon">
        </figure>

        <article class="band-copy">
      
          <p>
            Bring Me The Horizon je britská kapela pocházející ze Sheffieldu, která vznikla v roce 2004.
            Během let si vybudovala velmi výraznou identitu a stala se jednou z nejznámějších alternativních
            kapel současné hudební scény.
          </p>

          <p>
            
          </p>

          <p>
            Mezi nejvýraznější alba patří Sempiternal, That’s The Spirit, amo a série POST HUMAN.
            Každá éra kapely má vlastní estetiku, symboly a vizuální směr, který se promítá také do oficiálního
            merche a limitovaných kolekcí.
          </p>

          <p>
            Merch Bring Me The Horizon často kombinuje tmavé barvy, výraznou typografii, symbolické motivy
            a design inspirovaný konkrétními releasey. Díky tomu působí jejich kolekce jednotně a zároveň
            snadno rozpoznatelně.
          </p>
        </article>
      </div>
    </section>

    <section class="section section-alt" id="nabidka">

      <div class="container">
        <div class="section-heading">
          <p class="section-label">Nabídka</p>
          <h2>Vybrané produkty z Horizon Supply</h2>
          <p>
            V této části jsou vybrané produkty z oficiálního obchodu Horizon Supply.
            Jsou zde zastoupené mikiny, trička s dlouhým rukávem, doplňky i předměty
            spojené s albem That’s The Spirit.
          </p>
        </div>

        <div class="cards-grid">

          <?php /* Stejná šablona vytvoří kartu pro každou položku. */ ?>
          <?php foreach ($seznamObleceniADoplnku as $produkt): ?>
            <article class="card product-card">

              <?php require __DIR__ . '/php/catalog-card.php'; ?>
            </article>
          <?php endforeach; ?>

          <?php if (!$seznamObleceniADoplnku): ?>
            <p>Nabídka je zatím prázdná.</p>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <section class="section container" id="alba">
      <div class="section-heading">
        <h2>Vinyly Bring Me The Horizon</h2>
      </div>
      <div class="cards-grid">

        <?php foreach ($seznamVinylu as $produkt): ?>
          <article class="card product-card vinyl-card">
            <?php require __DIR__ . '/php/catalog-card.php'; ?>
          </article>
        <?php endforeach; ?>
        <?php if (!$seznamVinylu): ?>
          <p>V nabídce zatím nejsou žádné vinyly.</p>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <footer class="site-footer" id="kontakt">
  
    <div class="container footer-grid">

      <section>
        <h2>Kontakt</h2>
        <address>
          BMTH Fan Merch Store<br>
          Školní projekt <br>
          e-mail: info@example.com
        </address>
        
      </section>

      <section>
        <h2>Ukázkové sociální sítě</h2>
        <address>
          instagram: bmth_store<br>
          facebook: BMTH fan store<br>
          TikTok: bmth store
        </address>
        
      </section>

      <section>
        <h2>Kategorie</h2>
        <ul class="footer-list">
          <li>Oblečení a doplňky</li>
          <li>Vinyly</li>
          <li><a href="php/admin.php">Administrace</a></li>
        </ul>
      </section>
    </div>
  </footer>
</body>
</html>
