<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Informacion de PHP</title>
</head>
<body>
  <h1>Informacion de PHP</h1>
  <p><a href="index.html">Volver al inicio</a></p>
  <hr>
  <?php
    echo "<h2>Hola desde PHP</h2>";
    echo "<p>Version de PHP: " . phpversion() . "</p>";
   
    echo "<hr>";
    phpinfo();
  ?>
</body>
</html>