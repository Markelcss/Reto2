# Almitech

Tienda web de dispositivos (portátiles, tablets y smartphones) con configurador de PC. Toda la web está en español e inglés.

## Qué tiene

- Catálogo de productos.
- Configurador de PC: eliges cada componente desde una ventana y calcula el precio total.
- Registro e inicio de sesión de usuarios.
- Página de contacto.
- Botón para cambiar entre español e inglés.

## Tecnologías

PHP · Oracle Database (OCI8) · HTML/CSS · JavaScript · jQuery

## Cómo ejecutarlo

1. Necesitas PHP con la extensión `oci8` y una base de datos Oracle con las tablas `USUARIOS` y `COMPONENTES`.
2. Copia `config.example.php` como `config.php` y pon tu usuario, contraseña y conexión. `config.php` no se sube a GitHub.
3. Sirve la carpeta con PHP, por ejemplo: `php -S localhost:8000`, y abre `http://localhost:8000/Index.php`.

> El repo no incluye el script SQL de la base de datos.
