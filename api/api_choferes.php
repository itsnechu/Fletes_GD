<?php
header('Content-Type: application/json');

$db = new SQLite3('../database.sqlite');

$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo === 'GET') {
    $resultado = $db->query("SELECT * FROM choferes");
    $choferes = [];
    while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
        $choferes[] = $fila;
    }
    echo json_encode($choferes);
    exit;
}

if ($metodo === 'POST') {
    $datos = json_decode(file_get_contents('php://input'), true);

    if (empty($datos['nombre']) || empty($datos['licencia'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Nombre y licencia son obligatorios']);
        exit;
    }

    $stmt = $db->prepare("INSERT INTO choferes (nombre, licencia) VALUES (:nombre, :licencia)");
    $stmt->bindValue(':nombre', $datos['nombre'], SQLITE3_TEXT);
    $stmt->bindValue(':licencia', $datos['licencia'], SQLITE3_TEXT);
    $stmt->execute();

    echo json_encode(['mensaje' => 'Chofer guardado con éxito', 'id' => $db->lastInsertRowID()]);
    exit;
}

if ($metodo === 'PUT') {
    $datos = json_decode(file_get_contents('php://input'), true);

    if (empty($datos['id']) || empty($datos['nombre']) || empty($datos['licencia'])) {
        http_response_code(400);
        echo json_encode(['error' => 'ID, nombre y licencia son obligatorios para editar']);
        exit;
    }

    $stmt = $db->prepare("UPDATE choferes SET nombre = :nombre, licencia = :licencia WHERE id = :id");
    $stmt->bindValue(':id', (int)$datos['id'], SQLITE3_INTEGER);
    $stmt->bindValue(':nombre', $datos['nombre'], SQLITE3_TEXT);
    $stmt->bindValue(':licencia', $datos['licencia'], SQLITE3_TEXT);
    $stmt->execute();

    echo json_encode(['mensaje' => 'Chofer actualizado con éxito']);
    exit;
}

if ($metodo === 'DELETE') {
    $datos = json_decode(file_get_contents('php://input'), true);
    $id = $_GET['id'] ?? $datos['id'] ?? null;

    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['error' => 'El ID es obligatorio para eliminar']);
        exit;
    }

    $stmt = $db->prepare("DELETE FROM choferes WHERE id = :id");
    $stmt->bindValue(':id', (int)$id, SQLITE3_INTEGER);
    $stmt->execute();

    echo json_encode(['mensaje' => 'Chofer eliminado con éxito']);
    exit;
}
?>