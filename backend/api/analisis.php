<?php
// Endpoints de análisis: devuelve resultados JSON para el frontend o consola
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=utf-8');

include_once __DIR__ . '/../conexion.php';

// 1) Libro más prestado (por número de prestamos)
$sql = "SELECT l.id, l.titulo, COUNT(p.id) AS cnt FROM prestamos p JOIN libros l ON p.id_libro = l.id GROUP BY l.id ORDER BY cnt DESC LIMIT 1";
$res = $conn->query($sql);
$most = $res->fetch_assoc();

// 2) Promedio días de préstamo por género
$sql2 = "SELECT l.genero, AVG(DATEDIFF(IFNULL(p.fecha_devolucion, CURDATE()), p.fecha_prestamo)) AS avg_days FROM prestamos p JOIN libros l ON p.id_libro = l.id GROUP BY l.genero";
$res2 = $conn->query($sql2);
$avg = array();
while ($r = $res2->fetch_assoc()) { $avg[] = $r; }

// 3) Cantidad de libros prestados de un autor específico (autor pasado por GET ?autor=Nombre)
$autor = isset($_GET['autor']) ? $conn->real_escape_string($_GET['autor']) : null;
$book_count = null;
if ($autor) {
    $sql3 = "SELECT COUNT(DISTINCT l.id) AS count_books FROM prestamos p JOIN libros l ON p.id_libro = l.id WHERE l.autor = '$autor'";
    $res3 = $conn->query($sql3);
    $book_count = $res3->fetch_assoc();
}

echo json_encode([
    'libro_mas_prestado' => $most,
    'promedio_por_genero' => $avg,
    'libros_prestados_por_autor' => $book_count
]);
?>
