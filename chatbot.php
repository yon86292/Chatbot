<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Chatbot</title>
  <link rel="stylesheet" href="chatbot.css">
  <script src="chatbot.js" defer></script>
</head>
<body>
  <div class="navbar">
    <div class="nav-container">
      <img src="image0.png" alt="Logo" class="nav-logo">
      <ul class="nav-list">
        <li><a href="paginacecytem.php">Inicio</a></li>
        <li><a href="contacto.php">Contáctanos</a></li>
        <li><a href="direccio.php">Dirección</a></li>
        <li><a href="maestros.php">Maestros</a></li>
        <li><a href="orientacion.php">Orientación</a></li>
        <li><a href="iniciar_sesion.html">Iniciar sesión</a></li>
      </ul>
    </div>
  </div>

  <div class="contenido">
    <h1>Asistente Virtual</h1>
    <div class="chat">
      <article id="chat-log">
        <p>¿Cómo te puedo ayudar?<br>(Si deseas saber acerca de algo, pregunta "guía" y tu asistente te responderá)</p>
      </article>

      <footer>
        <form method="post" class="input" onsubmit="preguntar(); return false;">
          <input type="text" id="chat-input" name="pregunta" placeholder="Escribe tu mensaje..." autocomplete="off">
          <button type="submit">
            <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
              <path d="M4,60 Q8,52 12,60 Q16,52 20,60 Q24,52 28,60 Q32,52 36,60 Q40,52 44,60 Q48,52 52,60 Q56,52 60,60 V24 A28,28 0 0 0 4,24 Z" fill="#ff0000" stroke="#b00000" stroke-width="1"/>
              <circle cx="20" cy="24" r="8" fill="#ffffff"/>
              <circle cx="44" cy="24" r="8" fill="#ffffff"/>
              <circle cx="22" cy="26" r="4" fill="#0000ff"/>
              <circle cx="46" cy="26" r="4" fill="#0000ff"/>
            </svg>
          </button>
        </form>
      </footer>
    </div>
  </div>
</body>
</html>
