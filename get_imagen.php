<?php
require_once('bbdd.php');

// Obtener el ID del componente desde la URL
$id_componente = isset($_GET['id']) ? intval($_GET['id']) : null;

if (!$id_componente) {
    http_response_code(400);
    header('Content-Type: image/png');
    die();
}

try {
    $conn = db_connect();
    
    $codigoSentencia = "SELECT imagen FROM COMPONENTES WHERE id_componente = :id_componente";
    $sentencia = oci_parse($conn, $codigoSentencia);
    
    if (!$sentencia) {
        throw new Exception("Error al preparar la sentencia");
    }
    
    oci_bind_by_name($sentencia, ':id_componente', $id_componente);
    oci_execute($sentencia);
    
    $row = oci_fetch_assoc($sentencia);
    
    if (!$row || !$row['IMAGEN']) {
        http_response_code(404);
        header('Content-Type: image/png');
        oci_free_statement($sentencia);
        oci_close($conn);
        die();
    }
    
    $imagen = $row['IMAGEN'];
    
    // Si es un objeto LOB, leer el contenido
    if (is_object($imagen)) {
        $imagen_data = $imagen->read($imagen->size());
    } else {
        $imagen_data = $imagen;
    }
    
    oci_free_statement($sentencia);
    oci_close($conn);
    
    // Enviar headers
    header('Content-Type: image/png');
    header('Content-Length: ' . strlen($imagen_data));
    header('Cache-Control: public, max-age=3600');
    header('Pragma: public');
    
    // Enviar la imagen
    echo $imagen_data;
    exit;
    
} catch (Exception $e) {
    http_response_code(500);
    header('Content-Type: image/png');
    die();
}
?>
