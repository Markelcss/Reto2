<?php
require_once('bbdd.php');

header('Content-Type: application/json; charset=utf-8');

// Obtener el ID de categoría desde GET
$id_categoria = isset($_GET['categoria']) ? intval($_GET['categoria']) : null;

if (!$id_categoria) {
    http_response_code(400);
    echo json_encode(['error' => 'Categoría no especificada'], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $componentes = get_componentes_por_categoria($id_categoria);
    
    if ($componentes === false) {
        http_response_code(500);
        echo json_encode(['error' => 'Error al obtener componentes de la base de datos'], JSON_UNESCAPED_UNICODE);
    } else {
        // Asegurar que devolvemos un array
        $resultado = is_array($componentes) ? $componentes : [];
        echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Excepción: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
?>
