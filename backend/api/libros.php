<?php
// API simple de libros (CRUD) - método procedimental simple
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

include_once __DIR__ . '/../conexion.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// obtener id en ruta /libros.php?id=1 o /libros.php
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

if ($method === 'GET') {
    if ($id) {
        $stmt = $conn->prepare('SELECT * FROM libros WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        echo json_encode($row);
    } else {
        $result = $conn->query('SELECT * FROM libros');
        $rows = array();
        while ($r = $result->fetch_assoc()) { $rows[] = $r; }
        echo json_encode($rows);
    }
    exit;
}

// leer body JSON
$body = json_decode(file_get_contents('php://input'), true);

if ($method === 'POST') {
    $titulo = $conn->real_escape_string($body['titulo'] ?? '');
    $autor = $conn->real_escape_string($body['autor'] ?? '');
    $genero = $conn->real_escape_string($body['genero'] ?? '');
    $anio = intval($body['anio'] ?? 0);

    $stmt = $conn->prepare('INSERT INTO libros (titulo, autor, genero, anio) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('sssi', $titulo, $autor, $genero, $anio);
    $ok = $stmt->execute();
    if ($ok) {
        echo json_encode(['message' => 'Libro creado', 'id' => $stmt->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error al crear libro']);
    }
    exit;
}

if ($method === 'PUT' && $id) {
    $titulo = $conn->real_escape_string($body['titulo'] ?? '');
    $autor = $conn->real_escape_string($body['autor'] ?? '');
    $genero = $conn->real_escape_string($body['genero'] ?? '');
    $anio = intval($body['anio'] ?? 0);

    $stmt = $conn->prepare('UPDATE libros SET titulo=?, autor=?, genero=?, anio=? WHERE id=?');
    $stmt->bind_param('sssii', $titulo, $autor, $genero, $anio, $id);
    $ok = $stmt->execute();
    if ($ok) {
        echo json_encode(['message' => 'Libro actualizado']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error al actualizar libro']);
    }
    exit;
}

if ($method === 'DELETE' && $id) {
    $stmt = $conn->prepare('DELETE FROM libros WHERE id = ?');
    $stmt->bind_param('i', $id);
    $ok = $stmt->execute();
    if ($ok) {
        echo json_encode(['message' => 'Libro eliminado']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error al eliminar libro']);
    }
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Método no permitido']);
?>
