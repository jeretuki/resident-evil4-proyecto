<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Resident Evil 4 Remake - Proyecto Web</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

  <header>
    <h1>Resident Evil 4 Remake</h1>
    <nav>
      <ul>
        <li><a href="#inicio">Inicio</a></li>
        <li><a href="#personajes">Personajes</a></li>
        <li><a href="#dlc">DLC</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <!-- Seccion 1 -->
    <section id="inicio" class="seccion">
      <h2>Inicio</h2>
      <p>
        <strong>Resident Evil 4 Remake</strong> es la nueva versión del clásico de 2005.
        Seis años después de la catástrofe biológica en Raccoon City, el agente Leon S. Kennedy, uno de los
        supervivientes del desastre, ha sido enviado a rescatar a la hija del presidente, a quien han secuestrado.
        Siguiendo su rastro, llega a una apartada población europea, donde sus habitantes sufren un mal terrible. Así
        comienza esta historia de un arriesgado rescate y terror escalofriante donde se cruzan la vida y la muerte, y el
        miedo y la catarsis.
      </p>

      <!-- Trailer del juego -->
      <div class="video-container">
        <iframe src="https://www.youtube.com/embed/pQsyi4j1RqM" title="Tráiler oficial Resident Evil 4 Remake"
          frameborder="0"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
          allowfullscreen>
        </iframe>
      </div>

      <!-- Link del juego en steam -->
      <p class="steam-link">
        🎮 Comprar en Steam:
        <a href="https://store.steampowered.com/app/2050650/Resident_Evil_4/?l=spanish" target="_blank">
          Resident Evil 4 Remake en Steam
        </a>
      </p>
    </section>

    <!-- Seccion 2 -->
    <section id="personajes" class="seccion">
      <h2>Personajes</h2>
      <div class="contenedor">
        <article class="caja">
          <h3>Leon S. Kennedy</h3>
          <p>Agente especial enviado a Europa. Su misión es rescatar a Ashley Graham.</p>
        </article>
        <article class="caja">
          <h3>Ashley Graham</h3>
          <p>Hija del presidente. Fue secuestrada por J. Krauser</p>
        </article>
        <article class="caja">
          <h3>Ada Wong</h3>
          <p>Una espía misteriosa con sus propios objetivos dentro de la misión.</p>
        </article>
      </div>
    </section>

    <!-- Seccion 3 -->
    <section id="dlc" class="seccion">
      <h2>DLC: Separate Ways</h2>
      <p>
        <strong>Separate Ways</strong> es el contenido adicional de Resident Evil 4 Remake. Es una apasionante aventura
        de survival-horror protagonizada por <em>Ada Wong</em>. Descubre la historia desde otra perspectiva a través de
        sus ojos, donde su misión y su destino se entrecruzarán una vez más con los de Leon Kennedy.
      </p>

      <p>
        Este contenido adicional incluye nuevas zonas, mecánicas exclusivas como el gancho de agarre,
        y escenas que revelan más sobre la conexión entre Ada y Albert Wesker.
      </p>

      <!-- Video del DLC -->
      <div class="video-container">
        <iframe width="560" height="315" src="https://www.youtube.com/embed/CqFGDbKSUso?si=r7FeKDM8y1Cydkyf"
          title="YouTube video player" frameborder="0"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
          referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
      </div>

      <!-- Link del DLC en steam -->
      <p class="steam-link">
        🎮 Comprar en Steam:
        <a href="https://store.steampowered.com/app/2109300/Resident_Evil_4_Caminos_distintos/" target="_blank">
          Separate Ways en Steam
        </a>
      </p>
    </section>


    <!-- Seccion 4: Contacto -->
    <section id="contacto" class="seccion">
  <h2>Contacto</h2>
  <form action="procesar.php" method="get">
    <input type="text" name="nombre" placeholder="Tu nombre" required>
    <input type="email" name="email" placeholder="Tu email" required>
    <input type="text" name="mensaje" placeholder="Tu mensaje" required>
    <button type="submit">Enviar</button>
  </form>
    </section>


  </main>

  <footer>
    <p> &copy; jeretuki</p>
  </footer>

</body>

</html>