<?php

    function db_connect()
    {
        // Configuración  para Oracle Database
        $host = "192.168.0.229";
        $puerto = 1521;
        $usuario = "conexion";          
        $password = "Almi123";
        $service_name = "XEPDB1"; // Service name de Oracle
        
        // String de conexión para Oracle (usando SERVICE_NAME en lugar de SID)
        $connection_string = "(DESCRIPTION=(ADDRESS=(PROTOCOL=TCP)(HOST={$host})(PORT={$puerto}))(CONNECT_DATA=(SERVICE_NAME={$service_name})))";
        
        // Conectar a Oracle
        $conn = oci_connect($usuario, $password, $connection_string, 'AL32UTF8');
        
        if (!$conn) {
            $e = oci_error();
            throw new RuntimeException("Fallo en la conexión a Oracle: " . $e['message']);
        }
        
        return $conn;
    }
    
    function get_usuarios()
    {
        //CONEXION A LA BASE DE DATOS
        $conn = db_connect();

        $codigoSentencia = "SELECT id_usuario, nombre_usuario, email, password_hash, tipo_usuario, activo FROM USUARIOS";
        $sentencia = oci_parse($conn, $codigoSentencia);
        
        if(!$sentencia)
        {
            $e = oci_error($conn);
            echo "Fallo en la preparación de la sentencia: " . $e['message'];
            return [];
        }

        $ejecucion = oci_execute($sentencia);
        if(!$ejecucion)
        {
            $e = oci_error($sentencia);
            echo "Fallo en la ejecución de la sentencia: " . $e['message'];
            return [];
        }
        
        $usuarios = array();

        while($row = oci_fetch_assoc($sentencia))
        {
            $usuario = array(
                'id_usuario' => $row['ID_USUARIO'],
                'nombre_usuario' => $row['NOMBRE_USUARIO'],
                'email' => $row['EMAIL'],
                'password_hash' => $row['PASSWORD_HASH'],
                'tipo_usuario' => $row['TIPO_USUARIO'],
                'activo' => $row['ACTIVO']
            );
            $usuarios[] = $usuario;
        }

        oci_free_statement($sentencia);
        oci_close($conn);
        
        return $usuarios;
    }

    function get_categorias() {
        //CONEXION A LA BASE DE DATOS
        $conn = db_connect();

        $codigoSentencia = "SELECT id_componente,id_proveedor,id_categoria,nombre,descripcion,especificaciones,precio,stock,activo FROM COMPONENTES WHERE activo = 1";
        $sentencia = oci_parse($conn, $codigoSentencia);
        
        if(!$sentencia)
        {
            $e = oci_error($conn);
            echo "Fallo en la preparación de la sentencia: " . $e['message'];
            return [];
        }

        $ejecucion = oci_execute($sentencia);
        if(!$ejecucion)
        {
            $e = oci_error($sentencia);
            echo "Fallo en la ejecución de la sentencia: " . $e['message'];
            return [];
        }

        $categorias = array();
        while($row = oci_fetch_assoc($sentencia))
        {
            $categoria = array(
                'id_componente' => $row['ID_COMPONENTE'],
                'id_proveedor' => $row['ID_PROVEEDOR'],
                'id_categoria' => $row['ID_CATEGORIA'],
                'nombre' => $row['NOMBRE'],
                'descripcion' => $row['DESCRIPCION'],
                'especificaciones' => $row['ESPECIFICACIONES'],
                'precio' => $row['PRECIO'],
                'stock' => $row['STOCK'],
                'activo' => $row['ACTIVO']
            );
            $categorias[] = $categoria;
        }

        oci_free_statement($sentencia);
        oci_close($conn);
        
        return $categorias;
    }

    function get_componentes_por_categoria($id_categoria) {
        //CONEXION A LA BASE DE DATOS
        $conn = db_connect();

        $codigoSentencia = "SELECT id_componente, id_proveedor, id_categoria, nombre, descripcion, especificaciones, precio, stock, activo, fecha_alta FROM COMPONENTES WHERE id_categoria = :id_categoria AND activo = 1 ORDER BY nombre ASC";
        $sentencia = oci_parse($conn, $codigoSentencia);
        
        if(!$sentencia) {
            $e = oci_error($conn);
            oci_close($conn);
            throw new Exception("Error en preparación: " . $e['message']);
        }

        oci_bind_by_name($sentencia, ':id_categoria', $id_categoria);

        $ejecucion = oci_execute($sentencia);
        if(!$ejecucion) {
            $e = oci_error($sentencia);
            oci_free_statement($sentencia);
            oci_close($conn);
            throw new Exception("Error en ejecución: " . $e['message']);
        }

        $componentes = array();
        while($row = oci_fetch_assoc($sentencia)) {
            // Convertir LOBs a strings
            $descripcion = $row['DESCRIPCION'];
            $especificaciones = $row['ESPECIFICACIONES'];
            
            if (is_object($descripcion)) {
                $descripcion = $descripcion->read($descripcion->size()) ?: '';
            } else {
                $descripcion = (string)$descripcion;
            }
            
            if (is_object($especificaciones)) {
                $especificaciones = $especificaciones->read($especificaciones->size()) ?: '';
            } else {
                $especificaciones = (string)$especificaciones;
            }
            
            $componente = array(
                'id_componente' => $row['ID_COMPONENTE'],
                'id_proveedor' => $row['ID_PROVEEDOR'],
                'id_categoria' => $row['ID_CATEGORIA'],
                'nombre' => $row['NOMBRE'],
                'descripcion' => $descripcion,
                'especificaciones' => $especificaciones,
                'precio' => $row['PRECIO'],
                'stock' => $row['STOCK'],
                'activo' => $row['ACTIVO'],
                'fecha_alta' => $row['FECHA_ALTA'],
                'imagen' => '/Dam2Reto/get_imagen.php?id=' . $row['ID_COMPONENTE']
            );
            $componentes[] = $componente;
        }

        oci_free_statement($sentencia);
        oci_close($conn);
        
        return $componentes;
    }

    function get_componentes_activos() {
        $conn = db_connect();

        $codigoSentencia = "SELECT id_componente, id_proveedor, id_categoria, nombre, descripcion, especificaciones, precio, stock, activo, fecha_alta FROM COMPONENTES WHERE activo = 1 ORDER BY nombre ASC";
        $sentencia = oci_parse($conn, $codigoSentencia);

        if(!$sentencia) {
            $e = oci_error($conn);
            oci_close($conn);
            throw new Exception("Error en preparación: " . $e['message']);
        }

        $ejecucion = oci_execute($sentencia);
        if(!$ejecucion) {
            $e = oci_error($sentencia);
            oci_free_statement($sentencia);
            oci_close($conn);
            throw new Exception("Error en ejecución: " . $e['message']);
        }

        $componentes = array();
        while($row = oci_fetch_assoc($sentencia)) {
            $descripcion = $row['DESCRIPCION'];
            $especificaciones = $row['ESPECIFICACIONES'];

            if (is_object($descripcion)) {
                $descripcion = $descripcion->read($descripcion->size()) ?: '';
            } else {
                $descripcion = (string)$descripcion;
            }

            if (is_object($especificaciones)) {
                $especificaciones = $especificaciones->read($especificaciones->size()) ?: '';
            } else {
                $especificaciones = (string)$especificaciones;
            }

            $componente = array(
                'id_componente' => $row['ID_COMPONENTE'],
                'id_proveedor' => $row['ID_PROVEEDOR'],
                'id_categoria' => $row['ID_CATEGORIA'],
                'nombre' => $row['NOMBRE'],
                'descripcion' => $descripcion,
                'especificaciones' => $especificaciones,
                'precio' => $row['PRECIO'],
                'stock' => $row['STOCK'],
                'activo' => $row['ACTIVO'],
                'fecha_alta' => $row['FECHA_ALTA'],
                'imagen' => '/Dam2Reto/get_imagen.php?id=' . $row['ID_COMPONENTE']
            );
            $componentes[] = $componente;
        }

        oci_free_statement($sentencia);
        oci_close($conn);

        return $componentes;
    }

?>
