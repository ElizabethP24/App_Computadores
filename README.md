# App Empleados

Esta aplicación es un sistema de gestión de empleados y ventas desarrollada con Laravel. Permite administrar empleados, registrar ventas y visualizar información relevante de manera sencilla y eficiente.

## Características principales
- Gestión de empleados: crear, listar.
- Gestión de ventas: registrar y listar ventas.
- Dashboard principal con resumen de información relevante.
- Interfaz web amigable utilizando Blade.
- Base de datos SQLite lista para pruebas y desarrollo.
- Generación de reportes en PDF.
- Visualización de gráficos estadísticos.

## Páginas principales
- **Dashboard:** Página principal con resumen de empleados, ventas y gráficos.
- **Empleados:** Listado, creación de empleados,generación de reportes en PDF.
- **Ventas:** Registro y lista de ventas, generación de reportes en PDF.

## Paquetes utilizados
- **dompdf/dompdf:** Generación de archivos PDF.
- **laraveldaily/laravel-charts** Visualización de gráficos y estadísticas.

## Estructura del proyecto
- `app/Models/`: Modelos Eloquent (`Empleado`, `User`, `Venta`).
- `app/Http/Controllers/`: Controladores para manejar la lógica de negocio.
- `resources/views/`: Vistas Blade para la interfaz de usuario.
- `routes/web.php`: Definición de rutas web.
- `database/migrations/`: Migraciones para la estructura de la base de datos.
- `database/seeders/`: Seeders para poblar la base de datos con datos de ejemplo.

## Instalación y configuración
1. **Clona el repositorio**
   ```bash
   git clone <url-del-repositorio>
   cd App_Empleados
   ```
2. **Instala dependencias**
   ```bash
   composer install
   ```
3. **Instala los paquetes adicionales**
   ```bash
   composer require dompdf/dompdf
   composer require laraveldaily/laravel-charts
   ```
4. **Configura el entorno**
   - Copia el archivo `.env.example` a `.env` y configura las variables necesarias.
   - Por defecto, la base de datos es SQLite (`database/database.sqlite`).
5. **Ejecuta migraciones y seeders**
   ```bash
   php artisan migrate --seed
   ```
7. **Inicia el servidor de desarrollo**
   ```bash
   php artisan serve
   ```

## Uso de la aplicación
- Accede a la aplicación en [http://localhost:8000](http://localhost:8000).
- Navega por las secciones de Dashboard, Empleados y Ventas para gestionar la información y visualizar reportes.

## Notas adicionales
- El archivo `public/documents/ventas.pdf` es un ejemplo de documento generado.
- Puedes modificar los seeders para agregar más datos de ejemplo.

## Estructura de carpetas relevante
```
app/Models/           # Modelos Eloquent
app/Http/Controllers/ # Controladores
resources/views/      # Vistas Blade
routes/web.php        # Rutas web
```

## Créditos
Desarrollado por ElizabethP24.
