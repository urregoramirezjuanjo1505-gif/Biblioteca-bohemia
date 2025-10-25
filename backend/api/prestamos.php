<?php
// API de préstamos - endpoints básicos
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

include_once __DIR__ . '/../conexion.php';

$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'OPTIONS') { http_response_code(200); exit; }

// GET -> lista prestamos
if ($method === 'GET') {
    $result = $conn->query('SELECT p.*, l.titulo, l.autor, l.genero FROM prestamos p LEFT JOIN libros l ON p.id_libro = l.id');
    $rows = array();
    while ($r = $result->fetch_assoc()) { $rows[] = $r; }
    echo json_encode($rows);
    exit;
}

$body = json_decode(file_get_contents('php://input'), true);

if ($method === 'POST') {
    $id_usuario = intval($body['id_usuario'] ?? 0);
    $id_libro = intval($body['id_libro'] ?? 0);
    $fecha_prestamo = $conn->real_escape_string($body['fecha_prestamo'] ?? date('Y-m-d'));
    $fecha_devolucion = $conn->real_escape_string($body['fecha_devolucion'] ?? null);

    $stmt = $conn->prepare('INSERT INTO prestamos (id_usuario, id_libro, fecha_prestamo, fecha_devolucion) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('iiss', $id_usuario, $id_libro, $fecha_prestamo, $fecha_devolucion);
    $ok = $stmt->execute();
    if ($ok) echo json_encode(['message'=>'Prestamo registrado','id'=>$stmt->insert_id]);
    else { http_response_code(500); echo json_encode(['error'=>'Error al registrar prestamo']); }
    exit;
}

http_response_code(405);
echo json_encode(['error'=>'Método no permitido']);
?>
