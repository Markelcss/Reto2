<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Almitech</title>
    <link rel="shortcut icon" href="Imagenes/logo.png">
    <link rel="stylesheet" href="Css/Style.css">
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
        <span class="usuario-nombre-header"><span class="es">👤 <?php echo ($_SESSION['nombre_usuario']); ?></span><span class="en" style="display:none;">👤 <?php echo htmlspecialchars($_SESSION['nombre_usuario']); ?></span></span>
        <a href="logout.php"><span class="es">Logout</span><span class="en" style="display:none;">Logout</span></a>
      <?php else: ?>
        <a href="login.php"><span class="es">Login</span><span class="en" style="display:none;">Login</span></a>
      <?php endif; ?>
      <a href="Presupuesto.php" class="btn-Flex"><span class="es">Solicitar presupuesto</span><span class="en" style="display:none;">Request quote</span></a>
    </div> 
  </nav>
</header>


<section class="contenedor-principal">
  <div class="columna-texto">
    
    <h1 class="titulo-hero">
      <span class="es">Encuentra la <span class="texto-resaltado">tecnología ideal</span> para ti</span>
      <span class="en" style="display:none;">Find the <span class="texto-resaltado">ideal technology</span> for you</span>
    </h1>
    
    <p class="descripcion">
      <span class="es">Somos intermediarios especializados en encontrar los mejores productos tecnológicos al mejor precio para tu empresa o hogar.</span>
      <span class="en" style="display:none;">We are specialized intermediaries in finding the best technology products at the best price for your business or home.</span>
    </p>
    
    <div class="grupo-botones">
      <a href="Catalogo.php" class="boton-azul"><span class="es">Explorar catálogo</span><span class="en" style="display:none;">Explore catalog</span></a>
      <a href="Contacto.php" class="boton-blanco"><span class="es">Contactar</span><span class="en" style="display:none;">Contact</span></a>
    </div>

  </div>

  <div class="columna-imagen">
    <div class="contenedor-foto">
      <img src="Imagenes/portatil.png" alt="Foto" class="foto">
      </div>
    </div>
  </div>
</section>

<section class="productos-destacados">
  <div class="contenedor-titulo">
    <span class="subtitulo"><span class="es">LO MEJOR DE NUESTRA SELECCIÓN</span><span class="en" style="display:none;">BEST OF OUR SELECTION</span></span>
    <h2 class="titulo-seccion"><span class="es">Productos destacados</span><span class="en" style="display:none;">Featured products</span></h2>
    <p class="descripcion-seccion"><span class="es">Descubre nuestra selección de productos más populares y con mejor relación calidad-precio</span><span class="en" style="display:none;">Discover our selection of most popular products with the best quality-price ratio</span></p>
  </div>
  
  <div class="grid-productos">
    <div class="producto">
      <img src="Imagenes/x200.png" alt="Producto 1" class="imagen-producto">
      <h3 class="nombre-producto">Portátil Ultraligero X200</h3>
      <p class="precio-producto">799€</p>
      <a href="Catalogo.php" class="boton-ver-mas"><span class="es">Ver más</span><span class="en" style="display:none;">See more</span></a>
    </div>
    
    <div class="producto">
      <img src="Imagenes/Smartphone.png" alt="Producto 2" class="imagen-producto">
      <h3 class="nombre-producto">Smartphone Pro Max 5G</h3>
      <p class="precio-producto">999€</p>
      <a href="Catalogo.php" class="boton-ver-mas"><span class="es">Ver más</span><span class="en" style="display:none;">See more</span></a>
    </div>
    
    <div class="producto">
      <img src="Imagenes/tablet.png" alt="Producto 3" class="imagen-producto">
      <h3 class="nombre-producto">Tablet Plus 12"</h3>
      <p class="precio-producto">649€</p>
      <a href="Catalogo.php" class="boton-ver-mas"><span class="es">Ver más</span><span class="en" style="display:none;">See more</span></a>
    </div>
  </div>
</section>

<section class="nuestros-servicios">
  <div class="contenedor-titulo">
    <span class="subtitulo"><span class="es">¿POR QUÉ ELEGIMOS?</span><span class="en" style="display:none;">WHY CHOOSE US?</span></span>
    <h2 class="titulo-seccion"><span class="es">Nuestros servicios</span><span class="en" style="display:none;">Our services</span></h2>
    <p class="descripcion-seccion"><span class="es">Como intermediarios especializados, te ofrecemos un servicio integral para conseguir la mejor tecnología</span><span class="en" style="display:none;">As specialized intermediaries, we offer you a comprehensive service to get the best technology</span></p>
  </div>
  
  <div class="grid-servicios">
    <div class="tarjeta-servicio">
      <div class="icono-servicio">🔍</div>
      <h3 class="nombre-servicio"><span class="es">Búsqueda personalizada</span><span class="en" style="display:none;">Personalized search</span></h3>
      <p class="descripcion-servicio"><span class="es">Encontramos el producto exacto que necesitas entre miles de proveedores</span><span class="en" style="display:none;">We find the exact product you need among thousands of suppliers</span></p>
    </div>
    
    <div class="tarjeta-servicio">
      <div class="icono-servicio">🤝</div>
      <h3 class="nombre-servicio"><span class="es">Negociación de precios</span><span class="en" style="display:none;">Price negotiation</span></h3>
      <p class="descripcion-servicio"><span class="es">Conseguimos las mejores ofertas y descuentos exclusivos para ti</span><span class="en" style="display:none;">We get the best deals and exclusive discounts for you</span></p>
    </div>
    
    <div class="tarjeta-servicio">
      <div class="icono-servicio">📦</div>
      <h3 class="nombre-servicio"><span class="es">Gestión de pedidos</span><span class="en" style="display:none;">Order management</span></h3>
      <p class="descripcion-servicio"><span class="es">Nos encargamos de toda la logística y entrega de tus productos</span><span class="en" style="display:none;">We take care of all the logistics and delivery of your products</span></p>
    </div>
    
    <div class="tarjeta-servicio">
      <div class="icono-servicio">🎧</div>
      <h3 class="nombre-servicio"><span class="es">Soporte continuo</span><span class="en" style="display:none;">Continuous support</span></h3>
      <p class="descripcion-servicio"><span class="es">Atención personalizada antes, durante y después de tu compra</span><span class="en" style="display:none;">Personalized attention before, during and after your purchase</span></p>
    </div>
  </div>
</section>


<section class="cta-section">
  <h2><span class="es">¿No encuentras lo que buscas?</span><span class="en" style="display:none;">Can't find what you're looking for?</span></h2>
  <p><span class="es">Contáctanos y te ayudaremos a encontrar exactamente el producto que necesitas. Sin compromiso, con el mejor precio garantizado.</span><span class="en" style="display:none;">Contact us and we will help you find exactly the product you need. No commitment, with the best price guaranteed.</span></p>
  <div class="grupo-botones-cta">
    <a href="Presupuesto.php" class="boton-azul-cta"><span class="es">Solicitar presupuesto</span><span class="en" style="display:none;">Request quote</span></a>
    <a href="Catalogo.php" class="boton-blanco-cta"><span class="es">Ver catálogo</span><span class="en" style="display:none;">View catalog</span></a>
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