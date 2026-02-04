<?php
session_start();
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - Almitech</title>
    <link rel="shortcut icon" href="Imagenes/logo.png">
    <link rel="stylesheet" href="Css/Style.css">
    <link rel="stylesheet" href="Css/Contacto.css">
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

<section class="contacto-hero">
  <h1><span class="es">Contacta con nosotros</span><span class="en" style="display:none;">Contact us</span></h1>
  <p><span class="es">¿Necesitas ayuda para encontrar el producto perfecto? Estamos aquí para ayudarte</span><span class="en" style="display:none;">Do you need help finding the perfect product? We are here to help you</span></p>
</section>

<section class="contacto-contenedor">
  <div class="contacto-info">
    <div class="info-tarjeta">
      <div class="info-icono">📧</div>
      <div class="info-texto">
        <h3><span class="es">Email</span><span class="en" style="display:none;">Email</span></h3>
        <p>info@almitech.es</p>
      </div>
    </div>
    
    <div class="info-tarjeta">
      <div class="info-icono">📞</div>
      <div class="info-texto">
        <h3><span class="es">Teléfono</span><span class="en" style="display:none;">Phone</span></h3>
        <p>+34 900 123 456</p>
      </div>
    </div>
    
    <div class="info-tarjeta">
      <div class="info-icono">📍</div>
      <div class="info-texto">
        <h3><span class="es">Ubicación</span><span class="en" style="display:none;">Location</span></h3>
        <p><span class="es">Madrid, España</span><span class="en" style="display:none;">Madrid, Spain</span></p>
      </div>
    </div>
    
    <div class="info-tarjeta">
      <div class="info-icono">🕐</div>
      <div class="info-texto">
        <h3><span class="es">Horario</span><span class="en" style="display:none;">Schedule</span></h3>
        <p><span class="es">L-V: 9:00 - 18:00</span><span class="en" style="display:none;">Mon-Fri: 9:00 - 18:00</span></p>
      </div>
    </div>
    
    <div class="contacto-beneficios">
      <h3><span class="es">¿Por qué contactarnos?</span><span class="en" style="display:none;">Why contact us?</span></h3>
      <ul class="beneficios-lista">
        <li><span class="es">✓ Presupuestos sin compromiso</span><span class="en" style="display:none;">✓ Quotes without commitment</span></li>
        <li><span class="es">✓ Asesoramiento personalizado</span><span class="en" style="display:none;">✓ Personalized advice</span></li>
        <li><span class="es">✓ Atención rápida y eficaz</span><span class="en" style="display:none;">✓ Fast and effective service</span></li>
        <li><span class="es">✓ Mejor precio garantizado</span><span class="en" style="display:none;">✓ Best price guaranteed</span></li>
      </ul>
    </div>
  </div>
  
  <div class="contacto-formulario">
    <h2><span class="es">Envianos un mensaje</span><span class="en" style="display:none;">Send us a message</span></h2>
    <form class="formulario-contacto">
      <div class="grupo-formulario">
        <label for="nombre"><span class="es">Nombre completo *</span><span class="en" style="display:none;">Full name *</span></label>
        <input type="text" id="nombre" name="nombre" class="es" placeholder="Tu nombre" required>
        <input type="text" id="nombre-en" name="nombre" class="en" placeholder="Your name" required style="display:none;">
      </div>
      
      <div class="grupo-formulario">
        <label for="email"><span class="es">Email *</span><span class="en" style="display:none;">Email *</span></label>
        <input type="email" id="email" name="email" class="es" placeholder="tu@email.com" required>
        <input type="email" id="email-en" name="email" class="en" placeholder="your@email.com" required style="display:none;">
      </div>
      
      <div class="grupo-formulario">
        <label for="telefono"><span class="es">Teléfono</span><span class="en" style="display:none;">Phone</span></label>
        <input type="tel" id="telefono" name="telefono" class="es" placeholder="+34 600 000 000">
        <input type="tel" id="telefono-en" name="telefono" class="en" placeholder="+34 600 000 000" style="display:none;">
      </div>
      
      <div class="grupo-formulario">
        <label for="mensaje"><span class="es">Mensaje *</span><span class="en" style="display:none;">Message *</span></label>
        <textarea id="mensaje" name="mensaje" class="es" placeholder="Cuéntanos qué producto estás buscando o cualquier consulta que tengas..." rows="6" required></textarea>
        <textarea id="mensaje-en" name="mensaje" class="en" placeholder="Tell us what product you're looking for or any questions you have..." rows="6" required style="display:none;"></textarea>
      </div>
      
      <button type="submit" class="boton-enviar"><span class="es">✈️ Enviar mensaje</span><span class="en" style="display:none;">✈️ Send message</span></button>
    </form>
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
