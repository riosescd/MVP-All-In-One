<?php
session_start();

require_once 'conexion.php';

$usuario  = $_POST['usuario']  ?? '';
$password = $_POST['password'] ?? '';

if (empty($usuario) || empty($password)) {
    echo "<script>alert('Completa todos los campos.');window.history.go(-1);</script>";
    exit;
}

$pdo  = conectar();
$stmt = $pdo->prepare("SELECT * FROM usuario WHERE Documento = ? LIMIT 1");
$stmt->execute([$usuario]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['Contraseña'])) {
    $_SESSION['usuario'] = $user['Documento'];
    $_SESSION['nombre']  = $user['Nombre'];
    header('Location: ../html/Catalogo_inicio_sesion.php');
    exit;
} else {
    echo "<script>alert('Los datos no coinciden.');window.history.go(-1);</script>";
}