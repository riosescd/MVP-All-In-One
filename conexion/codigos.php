<?php
require_once 'conexion.php';

if (isset($_POST['buscar'])) {
    $pdo = conectar();
    $doc = $_POST['doc'];
    $valores = [];

    $stmt = $pdo->prepare("SELECT Nombre FROM usuario WHERE Documento = ? LIMIT 1");
    $stmt->execute([$doc]);
    $user = $stmt->fetch();

    if ($user) {
        $valores['existe'] = "1";
        $valores['nombre'] = $user['Nombre'];
    } else {
        $valores['existe'] = "0";
        $valores['mensaje'] = "Este cliente aún no se ha registrado";
    }

    sleep(1);
    header('Content-Type: application/json');
    echo json_encode($valores);
}
