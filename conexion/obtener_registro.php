<?php
header("Access-Control-Allow-Origin: *");
header('Content-Type: application/json');

require_once 'conexion.php';

$pdo  = conectar();
$stmt = $pdo->prepare("SELECT titulo, descripcion, img FROM producto");
$stmt->execute();
$registros = $stmt->fetchAll();

if (count($registros) > 0) {
    echo json_encode($registros);
} else {
    echo json_encode([]);
}
