<?php
session_start();
require_once('bbdd.php');

// Array con las categorías: ID => nombre en español, nombre en inglés, icono, requerido
$categorias = array(
    1 => array('es' => 'Procesadores', 'en' => 'Processors', 'icono' => '🖥️', 'requerido' => true),
    2 => array('es' => 'Tarjetas gráficas', 'en' => 'Graphics Cards', 'icono' => '🎮', 'requerido' => false),
    3 => array('es' => 'Placas base', 'en' => 'Motherboards', 'icono' => '🔌', 'requerido' => true),
    4 => array('es' => 'Memoria RAM', 'en' => 'RAM Memory', 'icono' => '💾', 'requerido' => true),
    5 => array('es' => 'Almacenamiento', 'en' => 'Storage', 'icono' => '💿', 'requerido' => true),
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurador De Pc</title>
    <link rel="stylesheet" href="Css/Style.css">
    <link rel="stylesheet" href="Css/Configurador.css">
    <script src="Js/idioma.js"></script>
    <script src="Js/configurador.js?v=2"></script>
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

<section>
    <h1><span class="es">Configurador de PC</span><span class="en" style="display:none;">PC Configurator</span></h1>
    <p><span class="es">Selecciona tu equipo ideal seleccionando los mejores componentes</span><span class="en" style="display:none;">Select your ideal setup by choosing the best components</span></p>
</section>

<section>
    <div class="componentes-lista">
        <?php 
        foreach($categorias as $id_cat => $cat_info) {
            $requerido_badge = $cat_info['requerido'] ? '<span class="requerido"><span class="es">Requerido</span><span class="en" style="display:none;">Required</span></span>' : '';
        ?>
        <div class="componente-card" data-categoria="<?php echo $id_cat; ?>">
            <div class="componente-icon"><?php echo $cat_info['icono']; ?></div>
            <div class="componente-info">
                <h3 class="componente-titulo">
                    <span class="es"><?php echo $cat_info['es']; ?></span>
                    <span class="en" style="display:none;"><?php echo $cat_info['en']; ?></span>
                    <?php echo $requerido_badge; ?>
                </h3>
                <p class="componente-seleccion"><span class="es">Sin seleccionar</span><span class="en" style="display:none;">Not selected</span></p>
            </div>
            <button class="btn-seleccionar" data-categoria="<?php echo $id_cat; ?>"><span class="es">Seleccionar</span><span class="en" style="display:none;">Select</span></button>
        </div>
        <?php } ?>
    </div>

    <!-- PANEL LATERAL - RESUMEN -->
    <div class="resumen-configuracion">
        <h3 class="resumen-titulo"><span class="es">Resumen de configuración</span><span class="en" style="display:none;">Configuration Summary</span></h3>

      <div class="resumen-lista" id="resumen-lista"></div>
        
        <div class="precio-total">
            <span class="precio-total-label"><span class="es">Precio total</span><span class="en" style="display:none;">Total Price</span></span>
            <p class="precio-total-valor">0,00 €</p>
        </div>

        <button class="btn-guardar"><span class="es">Guardar configuración</span><span class="en" style="display:none;">Save Configuration</span></button>
    </div>
</section>
    
</body>
</html>