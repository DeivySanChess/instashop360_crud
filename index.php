<?php
require 'conexion.php';
$stmt = $conn->prepare("SELECT id,nombre,descripcion,precio,imagen FROM productos ORDER BY id DESC");
$stmt->execute();
$result = $stmt->get_result();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>InstaShop 360 - Productos</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="topbar">
    <img src="logo-instashop.png" class="logo" alt="Logo">
    <h2>InstaShop 360</h2>
  </header>

  <main class="container">
    <div class="actions">
      <a class="btn" href="agregar.php">+ Agregar producto</a>
    </div>

    <table class="table" width="100%">
      <thead>
        <tr>
          <th>Imagen</th><th>Nombre</th><th>Descripción</th><th>Precio</th><th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><img class="thumb" src="uploads/<?php echo htmlspecialchars($row['imagen']); ?>" alt=""></td>
          <td><?php echo htmlspecialchars($row['nombre']); ?></td>
          <td><?php echo nl2br(htmlspecialchars($row['descripcion'])); ?></td>
          <td>$<?php echo number_format($row['precio'],2,',','.'); ?></td>
          <td>
            <a href="editar.php?id=<?php echo $row['id']; ?>">Editar</a> |
            <a href="eliminar.php?id=<?php echo $row['id']; ?>" onclick="return confirm('¿Eliminar producto?')">Eliminar</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

  </main>
</body>
</html>
