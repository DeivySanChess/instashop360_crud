<?php
require 'conexion.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio = floatval($_POST['precio']);

    // Manejo de imagen
    if (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "La imagen es obligatoria.";
    } else {
        $f = $_FILES['imagen'];
        // validaciones básicas
        $allowed = ['image/jpeg','image/png','image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $f['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowed)) {
            $errors[] = "Formato de imagen no permitido. Usa JPG/PNG/WEBP.";
        } elseif ($f['size'] > 2 * 1024 * 1024) {
            $errors[] = "La imagen excede 2MB.";
        } else {
            $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
            $imagenNombre = uniqid('prod_', true) . "." . $ext;
            if (!move_uploaded_file($f['tmp_name'], __DIR__ . "/uploads/" . $imagenNombre)) {
                $errors[] = "Error subiendo la imagen.";
            }
        }
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO productos (nombre, descripcion, precio, imagen) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssds", $nombre, $descripcion, $precio, $imagenNombre);
        $stmt->execute();
        header("Location: index.php");
        exit;
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8"><title>Agregar producto</title><link rel="stylesheet" href="style.css"></head>
<body>
  <main class="container">
    <div class="form-card">
      <h3>Agregar producto</h3>
      <?php if(!empty($errors)): ?>
        <div style="color:red"><?php echo implode('<br>', $errors); ?></div>
      <?php endif; ?>
      <form method="post" enctype="multipart/form-data">
        <label>Nombre<input type="text" name="nombre" required></label>
        <label>Descripción<textarea name="descripcion" rows="4" required></textarea></label>
        <label>Precio<input type="number" name="precio" step="0.01" required></label>
        <label>Imagen<input type="file" name="imagen" accept="image/*" required></label>
        <div style="margin-top:10px">
          <button class="btn" type="submit">Guardar</button>
          <a href="index.php" style="margin-left:10px">Cancelar</a>
        </div>
      </form>
    </div>
  </main>
</body>
</html>
