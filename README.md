# Bienes Raíces — Arquitectura MVC

Aplicación web completa para la venta y administración de bienes raíces, desarrollada desde cero aplicando **Programación Orientada a Objetos (POO)**, el patrón de diseño **Model-View-Controller (MVC)** y **Active Record** en PHP.

---

## Características Principales

- **Sitio Público Responsivo y Modo Oscuro**: Página de inicio, catálogo de propiedades en venta, detalle individual de cada anuncio, sección sobre nosotros, blog y formulario de contacto dinámico.
- **Panel de Administración Protegido**: Autenticación de usuarios mediante sesiones y contraseñas hasheadas (`password_verify`), con protección de rutas privadas.
- **CRUD Completo de Propiedades y Vendedores**: Creación, lectura, actualización y eliminación de registros con validación de formularios en servidor y sanitización de entradas (`mysqli::escape_string`).
- **Procesamiento Automático de Imágenes**: Subida y redimensionamiento automático de fotografías de propiedades utilizando **Intervention Image**.
- **Notificaciones por Correo**: Integración con **PHPMailer** vía SMTP para recibir solicitudes de contacto eligiendo medio preferido (teléfono con fecha/hora o correo electrónico).
- **Pipeline Frontend Automatizado**: Compilación y minificación de hojas de estilo **SASS (SCSS)**, bundling de JavaScript y conversión automática de imágenes a formato **WebP** con **Gulp**.

---

## Tecnologías Utilizadas

| Área | Tecnologías |
| :--- | :--- |
| **Backend** | PHP 8+, POO, Arquitectura MVC propia, Patrón Active Record, Composer (PSR-4) |
| **Base de Datos** | MySQL (`mysqli`) |
| **Librerías PHP** | `intervention/image` (^4.4), `phpmailer/phpmailer` (^7.2) |
| **Frontend** | HTML5, SASS (SCSS), JavaScript ES6+, Modo Oscuro |
| **Automatización** | Node.js, Gulp 4, PostCSS, Autoprefixer, CSSNano, Terser, WebP |

---

## Estructura del Proyecto

```text
BienesRaicesMVC/
├── controllers/        # Controladores MVC (Paginas, Propiedad, Vendedor, Login)
├── includes/           # Configuración de base de datos, funciones helper y bootstrap
├── models/             # ActiveRecord base y modelos (Propiedad, Vendedor, Admin)
├── public/             # Document root público (index.php, assets compilados e imágenes)
├── src/                # Código fuente frontend (SCSS, JS e imágenes originales)
├── views/              # Vistas organizadas por módulo y layout maestro
├── Router.php          # Enrutador personalizado para peticiones GET y POST
├── composer.json       # Dependencias PHP y autoloading PSR-4
└── package.json        # Dependencias Node.js y tareas Gulp
```

---

## Instalación y Uso Local

### 1. Clonar el repositorio

```bash
git clone https://github.com/haroltapias599-star/BienesRaicesMVC.git
cd BienesRaicesMVC
```

### 2. Instalar dependencias

```bash
composer install
npm install
```

### 3. Configurar la base de datos MySQL

Crea la base de datos `bienesraices_crud` e importa las tablas principales:

```sql
CREATE DATABASE IF NOT EXISTS bienesraices_crud CHARACTER SET utf8mb4;
USE bienesraices_crud;

CREATE TABLE vendedores (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(45) NOT NULL,
    apellido VARCHAR(45) NOT NULL,
    telefono VARCHAR(10) NOT NULL
);

CREATE TABLE propiedades (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(45) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    imagen VARCHAR(200) NOT NULL,
    descripcion LONGTEXT NOT NULL,
    habitaciones INT(1) NOT NULL,
    wc INT(1) NOT NULL,
    estacionamiento INT(1) NOT NULL,
    creado DATE NOT NULL,
    vendedores_id INT(11) NOT NULL,
    CONSTRAINT fk_propiedades_vendedores
        FOREIGN KEY (vendedores_id) REFERENCES vendedores(id)
);

CREATE TABLE usuarios (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(60) NOT NULL,
    password CHAR(60) NOT NULL
);
```

Ajusta tus credenciales locales en `includes/config/database.php` (y las credenciales SMTP en `controllers/PaginasController.php` si deseas probar el envío de correos).

### 4. Compilar assets y levantar el servidor

En una terminal para observar cambios en SASS/JS (opcional, los archivos compilados ya vienen incluidos en `public/build`):

```bash
npm run dev
```

Y en otra terminal levanta el servidor integrado de PHP desde la carpeta `public`:

```bash
cd public
php -S localhost:3000
```

Luego abre `http://localhost:3000` en tu navegador.

---

## Autor

**Harol Tapias** — [@haroltapias599-star](https://github.com/haroltapias599-star)
