<?php
require_once 'conexion.php';

$documento        = $_POST['identificar']      ?? '';
$fechaingreso     = $_POST['fechai']           ?? '';
$nombre           = $_POST['nombre']           ?? '';
$descripcioni     = $_POST['descripcioni']     ?? '';
$serial           = $_POST['serial']           ?? '';
$fechaactualizacion = $_POST['fechaactualizacion'] ?? '';
$descripciona     = $_POST['descripciona']     ?? '';

$pdo = conectar();

// Verificar si el dispositivo existe
$stmt = $pdo->prepare("SELECT COUNT(*) FROM dispositivo WHERE N_serial = ?");
$stmt->execute([$serial]);

if ($stmt->fetchColumn() == 0) {
    echo "<script>alert('Este dispositivo no existe!');window.location.href='../html/Formulario_orden_de_servicio.php';</script>";
    exit;
}

// Insertar orden de servicio
$stmt = $pdo->prepare(
    "INSERT INTO orden_servicio (fk_Usuario_Documento_cliente, fecha_insercion, Nombre, Estado_Inicial, Dispositivo_Serial, fecha_actualizacion, Estado_Final)
     VALUES (?, ?, ?, ?, ?, ?, ?)"
);
$ok = $stmt->execute([$documento, $fechaingreso, $nombre, $descripcioni, $serial, $fechaactualizacion, $descripciona]);

if ($ok) {
    echo "<script>alert('Orden de servicio generada!');window.location.href='../html/Formulario_orden_de_servicio.php';</script>";
} else {
    echo "<script>alert('Error al registrar la orden.');window.history.go(-1);</script>";
}