<?php
session_start();
require_once('bbdd.php');

$productos = [];
$error_catalogo = null;
try {
  $productos = get_componentes_activos();
} catch (Exception $e) {
  $error_catalogo = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo - Almitech</title>
    <link rel="shortcut icon" href="Imagenes/logo.png">
    <link rel="stylesheet" href="Css/Style.css">
    <link rel="stylesheet" href="Css/Catalogo.css">
    <script src="Js/idioma.js"></script>
</head>
<body>
<header>
  <div class="Arriba">
    <div class="Contacto">
      <span><i class="Telefono"></i> +34 900 123 456</span>
      <span><i class="email"></i> info@almitech.es</span>
    </div>
    <div class="slogan"><span class="es">Tu socio tecnológico de confianza</span><span class="en" style="display:none;">Your trusted technology partner</span></div>
    <div class="selector-idioma">
      <ul class="idioma-lista">
        <li class="idioma-item">
          <span class="idioma-actual">🌐 es Español </span>
          <ul class="idioma-submenu">
            <li><a href="#" class="idioma-opcion" data-lang="es" id="esp">🇪🇸 Español</a></li>
            <li><a href="#" class="idioma-opcion" data-lang="en" id="eng">🇬🇧 English</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>

  <nav class="HeaderBajo">
  <div class="logo">
      <img src="Imagenes/logo.png" alt="Icono"> 
      <strong>AlmiTech</strong>
    </div>
    <div class="menu">
      <a href="Index.php"><span class="es">Inicio</span><span class="en" style="display:none;">Home</span></a>
      <a href="Catalogo.php"><span class="es">Catálogo</span><span class="en" style="display:none;">Catalog</span></a>
      <a href="Contacto.php"><span class="es">Contacto</span><span class="en" style="display:none;">Contact</span></a>
      <a href="Configurador.php"><span class="es">Configurador</span><span class="en" style="display:none;">Configurator</span></a>
      <?php if (isset($_SESSION['usuario_id'])): ?>
        <span class="usuario-nombre-header"><span class="es">👤 <?php echo htmlspecialchars($_SESSION['nombre_usuario']); ?></span><span class="en" style="display:none;">👤 <?php echo htmlspecialchars($_SESSION['nombre_usuario']); ?></span></span>
        <a href="logout.php"><span class="es">Logout</span><span class="en" style="display:none;">Logout</span></a>
      <?php else: ?>
        <a href="login.php"><span class="es">Login</span><span class="en" style="display:none;">Login</span></a>
      <?php endif; ?>
      <a href="Presupuesto.php" class="btn-Flex"><span class="es">Solicitar presupuesto</span><span class="en" style="display:none;">Request quote</span></a>
    </div>
  </nav>
</header>

<section class="catalogo-hero">
  <h1 class="titulo-catalogo"><span class="es">Catálogo de productos</span><span class="en" style="display:none;">Product Catalog</span></h1>
  <p class="descripcion-catalogo"><span class="es">Explora nuestra selección de productos tecnológicos cuidadosamente seleccionados</span><span class="en" style="display:none;">Explore our carefully selected technology products</span></p>
</section>

<section class="catalogo-contenedor">
  <div class="catalogo-filtros">
    <div class="filtros-titulo">
      <span><span class="es">⚙️ Filtros</span><span class="en" style="display:none;">⚙️ Filters</span></span>
    </div>
    
    <div class="filtro-grupo">
      <input type="text" class="buscador-productos es" placeholder="Buscar productos...">
      <input type="text" class="buscador-productos en" placeholder="Search products..." style="display:none;">
    </div>
    
    <div class="filtro-grupo">
      <select class="selector-categorias es">
        <option>Todas las categorías</option>
        <option>Informática</option>
        <option>Electrónica</option>
        <option>Accesorios</option>
      </select>
      <select class="selector-categorias en" style="display:none;">
        <option>All categories</option>
        <option>Computing</option>
        <option>Electronics</option>
        <option>Accessories</option>
      </select>
    </div>
  </div>

  <div class="catalogo-grid">
    <?php if ($error_catalogo): ?>
      <p class="productos-encontrados"><span class="es">No se pudieron cargar los productos</span><span class="en" style="display:none;">Products could not be loaded</span></p>
    <?php else: ?>
      <p class="productos-encontrados">
        <span class="es"><?php echo count($productos); ?> productos encontrados</span>
        <span class="en" style="display:none;"><?php echo count($productos); ?> products found</span>
      </p>
    <?php endif; ?>
    
    <div class="grid-productos-catalogo">
      <?php if (!$error_catalogo && count($productos) > 0): ?>
        <?php foreach ($productos as $producto): ?>
          <div class="producto-catalogo">
            <div class="badges-producto">
              <?php if ((int)$producto['stock'] > 0): ?>
                <span class="badge disponible"><span class="es">Disponible</span><span class="en" style="display:none;">Available</span></span>
              <?php else: ?>
                <span class="badge agotado"><span class="es">Agotado</span><span class="en" style="display:none;">Out of stock</span></span>
              <?php endif; ?>
            </div>
            <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" alt="Producto" class="imagen-producto-catalogo">
            <h3 class="nombre-producto-catalogo"><?php echo htmlspecialchars($producto['nombre']); ?></h3>
            <p class="precio-producto-catalogo"><?php echo number_format((float)$producto['precio'], 2, ',', '.'); ?> €</p>
            <a href="#" class="boton-carrito-catalogo">🛒</a>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="producto-catalogo">
          <h3 class="nombre-producto-catalogo"><span class="es">No hay productos disponibles</span><span class="en" style="display:none;">No products available</span></h3>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<footer class="footer">
  <div class="footer-contenedor">
    <div class="footer-columna">
      <div class="footer-logo">
        <strong>AlmiTech</strong>
      </div>
      <p class="footer-descripcion"><span class="es">Somos tu socio de confianza para encontrar los mejores productos tecnológicos. Intermediarios especializados con los mejores precios del mercado.</span><span class="en" style="display:none;">We are your trusted partner to find the best technology products. Specialized intermediaries with the best market prices.</span></p>
    </div>
    
    <div class="footer-columna">
      <h3 class="footer-titulo"><span class="es">Enlaces</span><span class="en" style="display:none;">Links</span></h3>
      <ul class="footer-links">
        <li><a href="Index.php"><span class="es">Inicio</span><span class="en" style="display:none;">Home</span></a></li>
        <li><a href="Catalogo.php"><span class="es">Catálogo</span><span class="en" style="display:none;">Catalog</span></a></li>
        <li><a href="Contacto.php"><span class="es">Contacto</span><span class="en" style="display:none;">Contact</span></a></li>
      </ul>
    </div>
    
    <div class="footer-columna">
      <h3 class="footer-titulo"><span class="es">Contacto</span><span class="en" style="display:none;">Contact</span></h3>
      <ul class="footer-info">
        <li><span>📞</span> +34 900 123 456</li>
        <li><span>✉️</span> info@almitech.es</li>
        <li><span>📍</span> <span class="es">Madrid, España</span><span class="en" style="display:none;">Madrid, Spain</span></li>
      </ul>
    </div>
  </div>
</footer>

</body>
</html>
