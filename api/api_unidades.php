<?php
header('Content-Type: application/json');

$db = new SQLite3('../database.sqlite');

$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo === 'GET') {
    $resultado = $db->query("SELECT * FROM unidades");
    $unidades = [];
    while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
        $unidades[] = $fila;
    }
    echo json_encode($unidades);
    exit;
}

if ($metodo === 'POST') {
    $datos = json_decode(file_get_contents('php://input'), true);

    if (empty($datos['placa']) || empty($datos['marca']) || empty($datos['modelo']) || empty($datos['year'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Todos los campos de la unidad son obligatorios']);
        exit;
    }

    $stmt = $db->prepare("INSERT INTO unidades (placa, marca, modelo, year) VALUES (:placa, :marca, :modelo, :year)");
    $stmt->bindValue(':placa', $datos['placa'], SQLITE3_TEXT);
    $stmt->bindValue(':marca', $datos['marca'], SQLITE3_TEXT);
    $stmt->bindValue(':modelo', $datos['modelo'], SQLITE3_TEXT);
    $stmt->bindValue(':year', (int)$datos['year'], SQLITE3_INTEGER);
    $stmt->execute();

    echo json_encode(['mensaje' => 'Unidad guardada con éxito', 'id' => $db->lastInsertRowID()]);
    exit;
}

if ($metodo === 'PUT') {
    $datos = json_decode(file_get_contents('php://input'), true);

    if (empty($datos['id']) || empty($datos['placa']) || empty($datos['marca']) || empty($datos['modelo']) || empty($datos['year'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Todos los campos y el ID son obligatorios para editar']);
        exit;
    }

    $stmt = $db->prepare("UPDATE unidades SET placa = :placa, marca = :marca, modelo = :modelo, year = :year WHERE id = :id");
    $stmt->bindValue(':id', (int)$datos['id'], SQLITE3_INTEGER);
    $stmt->bindValue(':placa', $datos['placa'], SQLITE3_TEXT);
    $stmt->bindValue(':marca', $datos['marca'], SQLITE3_TEXT);
    $stmt->bindValue(':modelo', $datos['modelo'], SQLITE3_TEXT);
    $stmt->bindValue(':year', (int)$datos['year'], SQLITE3_INTEGER);
    $stmt->execute();

    echo json_encode(['mensaje' => 'Unidad actualizada con éxito']);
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

    $stmt = $db->prepare("DELETE FROM unidades WHERE id = :id");
    $stmt->bindValue(':id', (int)$id, SQLITE3_INTEGER);
    $stmt->execute();

    echo json_encode(['mensaje' => 'Unidad eliminada con éxito']);
    exit;
}
?>