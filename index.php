<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pelis, teatro y conciertos</title>
    <link rel="stylesheet" href="./style/main.css" />
  </head>

  <body>
    <!-- HEADER -->
    <?php include_once("./components/header.php"); ?>

    <!-- HERO -->
    <section id="hero" class="hero">
      <div class="hero-content">
        <h2>Practica 3</h2>
        <p>Películas, conciertos, teatro, novelas y videojuegos</p>
      </div>
    </section>

    <!-- SECCIONES -->
    <main class="grid">
      <a href="./pages/peliculas.php" class="card">
        <h3>Películas</h3>
      </a>

      <a href="./pages/conciertos.php" class="card">
        <h3>Conciertos</h3>
      </a>

      <a href="./pages/teatro.php" class="card">
        <h3>Teatro</h3>
      </a>

      <a href="./pages/novelas.php" class="card">
        <h3>Novelas</h3>
      </a>

      <a href="./pages/videojuegos.php" class="card">
        <h3>Videojuegos</h3>
      </a>
    </main>

    <!-- FOOTER -->
    <?php include_once("./components/footer.php"); ?>
  </body>
</html>
