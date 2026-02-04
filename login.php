<?php
session_start();
require_once 'bbdd.php';

// Verificar si ya está logueado
if (isset($_SESSION['usuario_id'])) {
    header('Location: Index.php');
    exit;
}

$error = '';

// Procesar el formulario de login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (!empty($email) && !empty($password)) {
        try {
            $conn = db_connect();
            
            $codigoSentencia = "SELECT id_usuario, nombre_usuario, email, password_hash, tipo_usuario FROM USUARIOS WHERE email = :email AND activo = 1";
            $sentencia = oci_parse($conn, $codigoSentencia);
            
            if(!$sentencia) {
                $e = oci_error($conn);
                $error = "Fallo en la preparación de la sentencia: " . $e['message'];
            } else {
                oci_bind_by_name($sentencia, ':email', $email);
                $ejecucion = oci_execute($sentencia);
                
                if(!$ejecucion) {
                    $e = oci_error($sentencia);
                    $error = "Fallo en la ejecución de la sentencia: " . $e['message'];
                } else {
                    $row = oci_fetch_assoc($sentencia);
                    
                    if($row) {
                        // Verificar contraseña
                        if ($password === $row['PASSWORD_HASH']) {
                            // Login exitoso
                            $_SESSION['usuario_id'] = $row['ID_USUARIO'];
                            $_SESSION['nombre_usuario'] = $row['NOMBRE_USUARIO'];
                            $_SESSION['email'] = $row['EMAIL'];
                            $_SESSION['tipo_usuario'] = $row['TIPO_USUARIO'];
                            
                            oci_free_statement($sentencia);
                            oci_close($conn);
                            
                            header('Location: Index.php');
                            exit;
                        } else {
                            $error = 'Email o contraseña incorrectos';
                        }
                    } else {
                        $error = 'Email o contraseña incorrectos';
                    }
                    
                    oci_free_statement($sentencia);
                }
            }
            
            oci_close($conn);
            
        } catch(Exception $e) {
            $error = 'Error en el sistema: ' . $e->getMessage();
        }
    } else {
        $error = 'Por favor, completa todos los campos';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Almitech</title>
    <link rel="shortcut icon" href="Imagenes/logo.png">
    <link rel="stylesheet" href="Css/Style.css">
    <link rel="stylesheet" href="Css/Login.css">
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

<section class="login-container">
    <div class="login-box">
        <div class="login-header">
            <h1><span class="es">Iniciar Sesión</span><span class="en" style="display:none;">Login</span></h1>
            <p><span class="es">Accede a tu cuenta de AlmiTech</span><span class="en" style="display:none;">Access your AlmiTech account</span></p>
        </div>
        
        <?php if ($error): ?>
            <div class="error-message"><?php echo ($error); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="email"><span class="es">Email</span><span class="en" style="display:none;">Email</span></label>
                <input type="email" id="email" name="email" required placeholder="tu@email.com">
            </div>
            
            <div class="form-group">
                <label for="password"><span class="es">Contraseña</span><span class="en" style="display:none;">Password</span></label>
                <input type="password" id="password" name="password" required placeholder="********">
            </div>
            
            <button type="submit" class="btn-login"><span class="es">Iniciar Sesión</span><span class="en" style="display:none;">Login</span></button>
        </form>
        
        <div class="login-footer">
            <p><span class="es">¿No tienes cuenta? </span><span class="en" style="display:none;">Don't have an account? </span><a href="registro.php"><span class="es">Regístrate aquí</span><span class="en" style="display:none;">Sign up here</span></a></p>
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
