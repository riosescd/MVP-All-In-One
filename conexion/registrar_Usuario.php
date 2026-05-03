<?php
require_once 'conexion.php';

$nombre    = trim($_POST['nombre']    ?? '');
$apellido  = trim($_POST['apellido']  ?? '');
$correo    = trim($_POST['correo']    ?? '');
$telefono  = trim($_POST['telefono']  ?? '');
$documento = trim($_POST['documento'] ?? '');
$tusu      = (int)($_POST['tipusu']   ?? 0);
$password  = $_POST['password']       ?? '';

// Validación básica
if (empty($nombre) || empty($documento) || empty($correo)) {
    echo "<script>alert('Faltan campos obligatorios.');window.history.go(-1);</script>";
    exit;
}

// Hash de contraseña solo si es administrador
$hash = '';
if ($tusu === 2) {
    if (empty($password)) {
        echo "<script>alert('El administrador debe tener contraseña.');window.history.go(-1);</script>";
        exit;
    }
    $hash = password_hash($password, PASSWORD_DEFAULT);
}

$pdo = conectar();

// Verificar si ya existe
$stmt = $pdo->prepare("SELECT COUNT(*) FROM usuario WHERE Documento = ?");
$stmt->execute([$documento]);
if ($stmt->fetchColumn() > 0) {
    echo "<script>alert('Ya existe un cliente con este número de identificación.');window.history.go(-1);</script>";
    exit;
}

// Insertar
$stmt = $pdo->prepare(
    "INSERT INTO usuario (Documento, Nombre, Apellidos, Telefono, Correo, fk_Tipo_de_usuario, Contraseña)
     VALUES (?, ?, ?, ?, ?, ?, ?)"
);
$ok = $stmt->execute([$documento, $nombre, $apellido, $telefono, $correo, $tusu, $hash]);

if ($ok) {
    echo "<script>alert('Registro exitoso!');window.location.href='../html/registrar_Usuario.php';</script>";
} else {
    echo "<script>alert('Error al registrar.');window.history.go(-1);</script>";
}