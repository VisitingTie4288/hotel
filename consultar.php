<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "GET") {

    $buscar = trim($_GET['buscar']);

    if (empty($buscar)) {
        echo "Ingrese un hotel o centro recreativo";
        exit();
    }

    $sql = "SELECT h.nombre AS hotel, c.nombre AS centro, c.costo, c.paquete, h.informacion_reserva
            FROM hoteles h
            INNER JOIN centros_recreativos c ON h.id = c.hotel_id
            WHERE h.nombre LIKE ? OR c.nombre LIKE ?";

    $stmt = $conexion->prepare($sql);
    $param = "%".$buscar."%";
    $stmt->bind_param("ss", $param, $param);
    $stmt->execute();
    $resultado = $stmt->get_result();

    while ($fila = $resultado->fetch_assoc()) {
        echo "<b>Hotel:</b> " . $fila['hotel'] . "<br>";
        echo "<b>Centro:</b> " . $fila['centro'] . "<br>";
        echo "<b>Costo:</b> $" . $fila['costo'] . "<br>";
        echo "<b>Paquete:</b> " . $fila['paquete'] . "<br>";
        echo "<b>Requisitos:</b> " . $fila['informacion_reserva'] . "<br><hr>";
    }

    $stmt->close();
    $conexion->close();
}
?>