# Inscripciones a Actividades (PHP)

Pequeña aplicación en PHP para gestionar inscripciones a actividades, desarrollada según el enunciado de examen.

Las inscripciones se guardan en un archivo de texto (`inscripciones.txt`) usando el formato:
nombre;edad;actividad;precio

---

## Requisitos

- PHP 8 o superior
- Navegador web
- No se necesita base de datos ni frameworks

---

## Estructura del proyecto

- `program.php` → Punto de entrada principal
- `insc.php` → Procesa el formulario
- `src/Controllers/` → Funciones de lógica
- `src/Helpers/` → Validaciones
- `src/Views/` → HTML
- `src/data/inscripciones.txt` → Archivo de datos
- `css/style.css` → Estilos (opcional)

---

## Cómo ejecutarlo en VS Code

1. Abrir la carpeta del proyecto en **VS Code**
2. Abrir la terminal integrada (Ctrl + ñ)
3. Ejecutar el servidor interno de PHP:

```bash
php -S localhost:8000

Abrir el navegador y entrar en:
http://localhost:8000/program.php
