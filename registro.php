<?php
session_start();
require_once 'bbdd.php';

// Verificar si ya está logueado
if (isset($_SESSION['usuario_id'])) {
    header('Location: Index.php');
    exit;
}

$error = '';
$success = '';

// Tipos de usuario definidos según la base de datos
$tipos_usuario = [
    ['value' => 'proveedor', 'label_es' => 'Proveedor', 'label_en' => 'Supplier'],
    ['value' => 'vendedor', 'label_es' => 'Vendedor', 'label_en' => 'Seller'],
    ['value' => 'admin', 'label_es' => 'Administrador', 'label_en' => 'Administrator']
];

// Procesar el formulario de registro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre_usuario = $_POST['nombre_usuario'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $tipo_usuario = $_POST['tipo_usuario'] ?? '';
    
    if (!empty($nombre_usuario) && !empty($email) && !empty($password) && !empty($password_confirm) && $tipo_usuario !== '') {
        if ($password !== $password_confirm) {
            $error = 'Las contraseñas no coinciden';
        } else {
            try {
                $conn = db_connect();
                
                // Verificar si el email ya existe
                $codigoVerificar = "SELECT id_usuario FROM USUARIOS WHERE email = :email";
                $stmtVerificar = oci_parse($conn, $codigoVerificar);
                
                if(!$stmtVerificar) {
                    $e = oci_error($conn);
                    $error = "Fallo preparar verificación: " . $e['message'];
                } else {
                    oci_bind_by_name($stmtVerificar, ':email', $email);
                    oci_execute($stmtVerificar);
                    $existe = oci_fetch_assoc($stmtVerificar);
                    
                    if ($existe) {
                        $error = 'El email ya está registrado';
                        oci_free_statement($stmtVerificar);
                    } else {
                        oci_free_statement($stmtVerificar);
                        
                        $activo = 1;
                        
                        // Insertar nuevo usuario
                        $sql = "INSERT INTO USUARIOS (nombre_usuario, email, password_hash, tipo_usuario, activo) VALUES (:nombre_usuario, :email, :password_hash, :tipo_usuario, :activo)";
                        $stmt = oci_parse($conn, $sql);
                        
                        if (!$stmt) {
                            $e = oci_error($conn);
                            $error = "Fallo en parse: " . $e['message'];
                        } else {
                            oci_bind_by_name($stmt, ':nombre_usuario', $nombre_usuario);
                            oci_bind_by_name($stmt, ':email', $email);
                            oci_bind_by_name($stmt, ':password_hash', $password);
                            oci_bind_by_name($stmt, ':tipo_usuario', $tipo_usuario);
                            oci_bind_by_name($stmt, ':activo', $activo);
                            
                            $result = oci_execute($stmt, OCI_NO_AUTO_COMMIT);
                            
                            if (!$result) {
                                $e = oci_error($stmt);
                                $error = "Fallo en el registro: " . $e['message'];
                            } else {
                                $commit = oci_commit($conn);
                                if ($commit) {
                                    // Obtener el ID del usuario recién creado
                                    $sql_get_id = "SELECT id_usuario FROM USUARIOS WHERE email = :email";
                                    $stmt_get_id = oci_parse($conn, $sql_get_id);
                                    oci_bind_by_name($stmt_get_id, ':email', $email);
                                    oci_execute($stmt_get_id);
                                    $user_data = oci_fetch_assoc($stmt_get_id);
                                    
                                    if ($user_data) {
                                        oci_free_statement($stmt_get_id);
                                        oci_close($conn);
                                        
                                        // Redireccionar a login.php
                                        header('Location: login.php');
                                        exit;
                                    }
                                } else {
                                    $e = oci_error($conn);
                                    $error = "Error en commit: " . $e['message'];
                                }
                            }
                            oci_free_statement($stmt);
                        }
                    }
                }
                
                oci_close($conn);
                
            } catch(Exception $e) {
                $error = 'Error en el sistema: ' . $e->getMessage();
            }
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
    <title>Registro - Almitech</title>
    <link rel="shortcut icon" href="Imagenes/logo.png">
    <link rel="stylesheet" href="Css/Style.css">
    <link rel="stylesheet" href="Css/Registro.css">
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

<section class="registro-container">
    <div class="registro-box">
        <div class="registro-header">
            <h1><span class="es">Crear Cuenta</span><span class="en" style="display:none;">Create Account</span></h1>
            <p><span class="es">Regístrate en AlmiTech</span><span class="en" style="display:none;">Sign up to AlmiTech</span></p>
        </div>
        
        <?php if (!empty($error)): ?>
            <div class="registro-error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="registro-success-message"><?php echo htmlspecialchars($success); ?></div>
            <div class="registro-footer">
                <p><a href="login.php"><span class="es">Ir a iniciar sesión</span><span class="en" style="display:none;">Go to login</span></a></p>
            </div>
        <?php else: ?>
        
        <form method="POST" action="registro.php">
            <div class="registro-form-group">
                <label for="nombre_usuario" class="required-field"><span class="es">Nombre de usuario</span><span class="en" style="display:none;">Username</span></label>
                <input type="text" id="nombre_usuario" name="nombre_usuario" required placeholder="Tu nombre de usuario" value="<?php echo htmlspecialchars($nombre_usuario ?? ''); ?>">
            </div>
            
            <div class="registro-form-group">
                <label for="email" class="required-field"><span class="es">Email</span><span class="en" style="display:none;">Email</span></label>
                <input type="email" id="email" name="email" required placeholder="tu@email.com" value="<?php echo htmlspecialchars($email ?? ''); ?>">
            </div>
            
            <div class="registro-form-group">
                <label for="password" class="required-field"><span class="es">Contraseña</span><span class="en" style="display:none;">Password</span></label>
                <input type="password" id="password" name="password" required placeholder="********">
            </div>
            
            <div class="registro-form-group">
                <label for="password_confirm" class="required-field"><span class="es">Confirmar contraseña</span><span class="en" style="display:none;">Confirm password</span></label>
                <input type="password" id="password_confirm" name="password_confirm" required placeholder="********">
            </div>
                    
                    <div class="registro-form-group">
                        <label for="tipo_usuario" class="required-field"><span class="es">Tipo de usuario</span><span class="en" style="display:none;">User type</span></label>
                        <select id="tipo_usuario" name="tipo_usuario" required>
                            <option value="">Selecciona un tipo</option>
                            <?php foreach($tipos_usuario as $tipo): ?>
                                <option value="<?php echo $tipo['value']; ?>" data-es="<?php echo htmlspecialchars($tipo['label_es']); ?>" data-en="<?php echo htmlspecialchars($tipo['label_en']); ?>" <?php if($tipo_usuario === $tipo['value']) echo 'selected'; ?>>
                                    <?php echo htmlspecialchars($tipo['label_es']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
            
            <button type="submit" class="btn-registro"><span class="es">Registrarse</span><span class="en" style="display:none;">Sign up</span></button>
        </form>
        

        
        <?php endif; ?>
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
