<?php
require_once('bbdd.php');

echo "Test de get_componentes_por_categoria\n";
echo "====================================\n\n";

try {
    echo "Intentando obtener componentes de categoría 1...\n";
    $componentes = get_componentes_por_categoria(1);
    echo "Resultado:\n";
    var_dump($componentes);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
