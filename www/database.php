<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Datos de la BD</title>
</head>
<body>
  <h1>Datos en la BD</h1>
  <p><a href="index.html">Volver al inicio</a></p>
  <hr>
  
  <?php
  $host = "192.168.56.55";
  $port = "5432";
  $dbname = "vagrant_db";
  $user = "invitado";
  $password = "invitado2000";

  $conn_string = "host=$host port=$port dbname=$dbname user=$user password=$password";
  
  $conn = pg_connect($conn_string);

  if (!$conn) {
      echo '<p style="color:red;"><strong>ERROR: No se pudo conectar a la base de datos.</strong></p>';
      echo '<p><strong>Mensaje de PostgreSQL:</strong> ' . pg_last_error() . '</p>';
      echo '<hr>';
      echo '<p><strong>Posibles causas:</strong></p>';
      echo '<ul>';
      echo '<li>¿La VM "db" está encendida? (Ejecuta `vagrant status`)</li>';
      echo '<li>¿El script `provision-db.sh` se ejecutó sin errores? (Ejecuta `vagrant provision db`)</li>';
      echo '<li>¿Las credenciales (invitado/invitado2000) coinciden con las de `provision-db.sh`?</li>';
      echo '<li>¿El firewall de PostgreSQL (pg_hba.conf) está bien configurado?</li>';
      echo '</ul>';
      exit;
  }

  echo '<p>Se conectó a la BD correctamente.</p>';
  echo '<hr>';

  $query = "SELECT id, nombre, meses FROM cursos ORDER BY id";
  $result = pg_query($conn, $query);

  if (!$result) {
      // En caso de que falle la consulta
      echo '<p style="color:red;"><strong>Error al ejecutar la consulta:</strong> ' . pg_last_error($conn) . '</p>';
      pg_close($conn);
      exit;
  }

  $num_rows = pg_num_rows($result);
  
  if ($num_rows > 0) {
      echo "<h2>Listado de Cursos:</h2>";
      echo '<table border="1" cellpadding="5" cellspacing="0">';
      echo '<tr>';
      echo '<th>ID</th>';
      echo '<th>Nombre</th>';
      echo '<th>Meses</th>';
      echo '</tr>';
      
      while ($row = pg_fetch_assoc($result)) {
          echo '<tr>';
          echo '<td>' . htmlspecialchars($row['id']) . '</td>';
          echo '<td>' . htmlspecialchars($row['nombre']) . '</td>';
          echo '<td>' . htmlspecialchars($row['meses']) . '</td>';
          echo '</tr>';
      }
      
      echo '</table>';
  } else {
      echo '<p>Base de datos VACIA.</p>';
  }

  pg_free_result($result);
  pg_close($conn);
  ?>
</body>
</html>