<?php
require_once 'conexion.php';

$titulo      = trim($_POST['titulo']      ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');

if (empty($titulo) || empty($_FILES['imagen']['tmp_name'])) {
    echo "<script>alert('Faltan datos o imagen.');window.history.go(-1);</script>";
    exit;
}

// Guardar imagen en disco en lugar de en la BD
$extension      = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
$permitidas     = ['jpg', 'jpeg', 'png', 'webp'];

if (!in_array($extension, $permitidas)) {
    echo "<script>alert('Formato de imagen no permitido.');window.history.go(-1);</script>";
    exit;
}

$nombreArchivo  = uniqid('img_') . '.' . $extension;
$rutaDestino    = '../imagenes/productos/' . $nombreArchivo;

// Crear carpeta si no existe
if (!is_dir('../imagenes/productos/')) {
    mkdir('../imagenes/productos/', 0755, true);
}

if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino)) {
    echo "<script>alert('Error al subir la imagen.');window.history.go(-1);</script>";
    exit;
}

// Guardar solo la ruta en la BD
$pdo  = conectar();
$stmt = $pdo->prepare("INSERT INTO producto (titulo, descripcion, img) VALUES (?, ?, ?)");
$ok   = $stmt->execute([$titulo, $descripcion, $nombreArchivo]);

if ($ok) {
    echo "<script>alert('Se agregó con éxito!');window.location.href='../html/Agrega_impresora.php';</script>";
} else {
    echo "<script>alert('Error al guardar en la base de datos.');window.history.go(-1);</script>";
}