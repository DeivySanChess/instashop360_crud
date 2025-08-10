<?php
// conexion.php
$host = "localhost";
$user = "root";      // ajusta según tu instalación
$pass = "";          // ajusta según tu instalación
$db   = "instashop360";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8mb4");
?>
