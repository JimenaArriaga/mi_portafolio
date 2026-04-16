# 📁 Gestor de Proyectos de Desarrollo (Full CRUD)

Este es un sistema **CRUD** completo (Create, Read, Update, Delete) desarrollado en **PHP** y **MySQL**. Fue diseñado para gestionar y documentar el avance de proyectos de software, permitiendo un control total sobre la información registrada.

## 🚀 Características
- **Listado Dinámico**: Visualización de todos los proyectos almacenados en tiempo real.
- **Registro de Proyectos**: Formulario interactivo para capturar nuevos desarrollos.
- **Edición de Datos**: Capacidad de modificar títulos, tecnologías y descripciones de registros existentes.
- **Vista de Detalle**: Ficha técnica individual para cada proyecto.
- **Gestión de Bajas**: Eliminación segura de registros desde la interfaz.
- **Flujo Profesional**: Navegación organizada entre listados, formularios y vistas de detalle.

## 🛠️ Tecnologías Utilizadas
- **Backend**: PHP 8.x (Manejo de sesiones y lógica de servidor)
- **Base de Datos**: MySQL / MariaDB (Persistencia de datos relacionales)
- **Frontend**: HTML5 y CSS3 (Interfaz limpia y estructurada)
- **Servidor Local**: XAMPP / Apache

## 📦 Instalación y Uso

1. **Clonar el repositorio** o descargar los archivos en la carpeta `htdocs` de tu servidor local.
2. **Importar la base de datos**:
   - Crea una base de datos llamada `gestion_proyectos` en phpMyAdmin.
   - Ejecuta el siguiente script SQL para crear la tabla necesaria:
   ```sql
   CREATE TABLE proyectos (
       id INT AUTO_INCREMENT PRIMARY KEY,
       titulo VARCHAR(100) NOT NULL,
       tecnologia VARCHAR(50) NOT NULL,
       descripcion TEXT,
       fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );