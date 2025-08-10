<?php
require 'conexion.php';
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: index.php'); exit; }

$stmt = $conn->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) { header('Location: index.php'); exit; }
$prod = $res->fetch_assoc();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio = floatval($_POST['precio']);
    $imagenNombre = $prod['imagen'];

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $f = $_FILES['imagen'];
        $allowed = ['image/jpeg','image/png','image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $f['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowed)) {
            $errors[] = "Formato de imagen no permitido.";
        } elseif ($f['size'] > 2 * 1024 * 1024) {
            $errors[] = "La imagen excede 2MB.";
        } else {
            $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
            $imagenNombre = uniqid('prod_', true) . "." . $ext;
            if (!move_uploaded_file($f['tmp_name'], __DIR__ . "/uploads/" . $imagenNombre)) {
                $errors[] = "Error subiendo la imagen.";
            } else {
                // eliminar antigua
                if (!empty($prod['imagen']) && file_exists(__DIR__ . "/uploads/" . $prod['imagen'])) {
                    @unlink(__DIR__ . "/uploads/" . $prod['imagen']);
                }
            }
        }
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=?, imagen=? WHERE id=?");
        $stmt->bind_param("ssdsi", $nombre, $descripcion, $precio, $imagenNombre, $id);
        $stmt->execute();
        header("Location: index.php");
        exit;
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Editar</title><link rel="stylesheet" href="style.css"></head>
<body>
  <main class="container">
    <div class="form-card">
      <h3>Editar producto</h3>
      <?php if(!empty($errors)): ?><div style="color:red"><?php echo implode('<br>', $errors); ?></div><?php endif; ?>
      <form method="post" enctype="multipart/form-data">
        <label>Nombre<input type="text" name="nombre" value="<?php echo htmlspecialchars($prod['nombre']); ?>" required></label>
        <label>Descripción<textarea name="descripcion" rows="4" required><?php echo htmlspecialchars($prod['descripcion']); ?></textarea></label>
        <label>Precio<input type="number" name="precio" step="0.01" value="<?php echo $prod['precio']; ?>" required></label>
        <label>Imagen actual<br><img src="uploads/<?php echo htmlspecialchars($prod['imagen']); ?>" class="thumb" alt=""></label>
        <label>Cambiar imagen<input type="file" name="imagen" accept="image/*"></label>
        <div style="margin-top:10px">
          <button class="btn" type="submit">Actualizar</button>
          <a href="index.php" style="margin-left:10px">Cancelar</a>
        </div>
      </form>
    </div>
  </main>
</body>
</html>
