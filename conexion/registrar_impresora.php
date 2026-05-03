<?php
require_once 'conexion.php';

$tipmaquina  = trim($_POST['tipmaquina']  ?? '');
$marca       = trim($_POST['marca']       ?? '');
$serial      = trim($_POST['serial']      ?? '');
$fecha       = $_POST['fecha']            ?? '';
$descripcion = trim($_POST['descripcion'] ?? '');

if (empty($tipmaquina) || empty($marca) || empty($serial)) {
    echo "<script>alert('Faltan campos obligatorios.');window.history.go(-1);</script>";
    exit;
}

$pdo = conectar();

// Verificar serial duplicado
$stmt = $pdo->prepare("SELECT COUNT(*) FROM dispositivo WHERE N_serial = ?");
$stmt->execute([$serial]);
if ($stmt->fetchColumn() > 0) {
    echo "<script>alert('Ya existe una máquina con este número de serial.');window.history.go(-1);</script>";
    exit;
}

// Insertar
$stmt = $pdo->prepare(
    "INSERT INTO dispositivo (Tipo_maquina, Marca, N_serial, fecha_insercion, Descripcion)
     VALUES (?, ?, ?, ?, ?)"
);
$ok = $stmt->execute([$tipmaquina, $marca, $serial, $fecha, $descripcion]);

if ($ok) {
    echo "<script>alert('Registro de equipo exitoso!');window.location.href='../html/Registrar_impresora.php';</script>";
} else {
    echo "<script>alert('Error al registrar el dispositivo.');window.history.go(-1);</script>";
}