# Tienda Café - Barista

Un sistema completo de comercio electrónico para una cafetería, desarrollado con PHP y MySQL. Incluye un panel de administración para gestionar productos, pedidos, usuarios y reseñas.

## Características

### Para Clientes
- Registro e inicio de sesión de usuarios
- Exploración de productos por categorías
- Carrito de compras
- Proceso de checkout y confirmación de pedidos
- Gestión de perfil y pedidos personales
- Sistema de reseñas y calificaciones de productos

### Panel de Administración
- Dashboard con métricas de ventas y productos populares
- Gestión completa de productos (CRUD)
- Gestión de categorías
- Administración de pedidos y estados
- Gestión de usuarios y roles
- Visualización y moderación de reseñas

## Tecnologías Utilizadas

- **Backend**: PHP 7+ con PDO para conexiones a base de datos
- **Base de Datos**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Iconos**: FontAwesome 6.7.2
- **Servidor**: XAMPP (Apache + MySQL + PHP)

## Requisitos del Sistema

- XAMPP o servidor web con PHP 7+ y MySQL
- Navegador web moderno
- Conexión a internet para FontAwesome

## Instalación

1. **Clona o descarga el proyecto** en la carpeta `htdocs` de XAMPP:
   ```
   C:\xampp\htdocs\Tienda Cafe - Barista
   ```

2. **Configura la base de datos**:
   - Abre phpMyAdmin (http://localhost/phpmyadmin)
   - Ejecuta el script `db-init.sql` para crear la base de datos y tablas

3. **Configura la conexión a la base de datos**:
   - Edita `config/database.php` con tus credenciales de MySQL
   - Por defecto usa:
     - Host: localhost
     - Usuario: root
     - Contraseña: (vacía)
     - Base de datos: tienda_cafe

4. **Inicia XAMPP**:
   - Inicia Apache y MySQL desde el panel de control de XAMPP

5. **Accede al sitio**:
   - Sitio principal: http://localhost/Tienda%20Cafe%20-%20Barista/
   - Panel de admin: http://localhost/Tienda%20Cafe%20-%20Barista/admin/dashboard.php

## Credenciales de Acceso

### Usuario Administrador
- Email: admin@baristas.com
- Contraseña: Admin123!

### Crear Usuario Cliente
Regístrate desde la página principal para crear una cuenta de cliente.

## Estructura del Proyecto

```
Tienda Cafe - Barista/
├── admin/                 # Panel de administración
│   ├── dashboard.php      # Dashboard principal
│   ├── productos.php      # Gestión de productos
│   ├── categorias.php     # Gestión de categorías
│   ├── pedidos.php        # Gestión de pedidos
│   ├── usuarios.php       # Gestión de usuarios
│   └── reviews.php        # Gestión de reseñas
├── app/                   # Lógica de aplicación
│   ├── Auth.php           # Autenticación y usuarios
│   ├── Product.php        # Modelo de productos
│   ├── Cart.php           # Carrito de compras
│   ├── Order.php          # Pedidos
│   └── Review.php         # Reseñas
├── config/                # Configuración
│   └── database.php       # Conexión a BD
├── img/                   # Imágenes de productos
├── db-init.sql            # Script de inicialización de BD
├── index.php              # Página principal
├── cart.php               # Carrito de compras
├── checkout.php           # Checkout
├── login.php              # Inicio de sesión
├── register.php           # Registro
├── perfil.php             # Perfil de usuario
├── mis_pedidos.php        # Historial de pedidos
└── style.css              # Estilos CSS
```

## Funcionalidades Principales

### Gestión de Productos
- Agregar, editar y eliminar productos
- Subida de imágenes
- Gestión de stock y precios
- Descuentos y precios anteriores
- Categorización de productos

### Sistema de Pedidos
- Estados: pendiente, pagado, enviado, cancelado
- Detalles de pedidos con productos y cantidades
- Cálculo automático de totales

### Sistema de Reseñas
- Calificaciones de 1 a 5 estrellas
- Comentarios de usuarios
- Moderación desde el panel admin

### Seguridad
- Autenticación basada en sesiones
- Roles de usuario (cliente/admin)
- Validación de formularios
- Protección contra SQL injection con PDO

## Desarrollo

Para contribuir o modificar el proyecto:

1. Asegúrate de tener PHP 7+ y MySQL instalados
2. Clona el repositorio
3. Ejecuta `db-init.sql` para configurar la BD
4. Realiza cambios en el código
5. Prueba en un servidor local

## Notas

- El proyecto incluye datos iniciales de categorías y un usuario admin
- Las imágenes se almacenan en la carpeta `img/`
- El diseño es responsivo y utiliza variables CSS personalizadas
- Compatible con navegadores modernos

## Licencia

Este proyecto es de uso reservado y no puede ser usado libremente.