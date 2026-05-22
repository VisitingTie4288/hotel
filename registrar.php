<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST['nombre']);
    $interes1 = trim($_POST['interes1']);
    $interes2 = trim($_POST['interes2']);
    $interes3 = trim($_POST['interes3']);

    // Validación
    if (empty($nombre)) {
        echo "El nombre es obligatorio";
        exit();
    }

    if (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/", $nombre)) {
        echo "Nombre inválido";
        exit();
    }

    $stmt = $conexion->prepare("INSERT INTO cliente (nombre, interes1, interes2, interes3) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $interes1, $interes2, $interes3);

    if ($stmt->execute()) {
        echo "Registro exitoso";
    } else {
        echo "Error al registrar";
    }

    $stmt->close();
    $conexion->close();
}
?>