# App FastFood - Sistema de Gestión de Restaurante

Sistema completo de gestión para restaurantes de comida rápida con panel de administración, punto de venta (POS), cocina, cobro y página web pública para clientes.

## Características

### Panel de Administración (Filament)
- **POS (Punto de Venta)**: Interfaz para crear pedidos con carrito de compras
- **Cocina**: Vista de pedidos por estados (por cocinar, en preparación, listos)
- **Cobrar**: Gestión de cobros pendientes
- **Menú del Día**: Administración del menú diario
- **Reportes**: Estadísticas y reportes de ventas
- **Gestión de Recursos**: Productos, categorías, clientes, mesas, usuarios

### Página Web Pública
- **Menú del Día**: Vista pública del menú con tema oscuro
- **Ordenar**: Formulario de pedidos para clientes
- **Diseño Responsive**: Optimizado para móviles y escritorio

### Funcionalidades
- Tema oscuro moderno para páginas públicas
- Colores personalizables desde la configuración del negocio
- Sistema de roles y permisos (admin, cajero, mesero, cocinero)
- Gestión de mesas con estados (disponible, ocupada, reservada)
- Control de库存 (stock) en tiempo real
- Notificaciones en español
- Confirmaciones de acciones en español

## Tecnologías

- **Backend**: Laravel 10
- **Admin Panel**: Filament v3
- **Frontend**: Blade, Tailwind CSS (CDN para páginas públicas)
- **Base de Datos**: MySQL
- **Autenticación**: Laravel Fortify

## Instalación

### Requisitos
- PHP 8.1+
- Composer
- MySQL 5.7+ o MariaDB 10.3+
- Node.js (opcional, para desarrollo de frontend)

### Pasos

1. **Clonar el repositorio**
```bash
git clone https://github.com/maxnunez/app-fastfood.git
cd app-fastfood
```

2. **Instalar dependencias**
```bash
composer install
npm install
```

3. **Configurar entorno**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configurar base de datos**
Editar el archivo `.env` con tus credenciales de MySQL:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=app_fastfood
DB_USERNAME=root
DB_PASSWORD=
```

5. **Ejecutar migraciones y seeders**
```bash
php artisan migrate --seed
```

6. **Crear enlace de storage**
```bash
php artisan storage:link
```

7. **Iniciar servidor**
```bash
php artisan serve
```

La aplicación estará disponible en: `http://localhost:8000`

## Estructura del Proyecto

```
app-fastfood/
├── app/
│   ├── Filament/          # Recursos, páginas y widgets de Filament
│   ├── Http/Controllers/  # Controladores
│   ├── Models/            # Modelos Eloquent
│   └── Providers/         # Proveedores de servicio
├── database/
│   ├── migrations/        # Migraciones de base de datos
│   └── seeders/           # Seeders para datos iniciales
├── public/                # Archivos públicos
├── resources/
│   └── views/
│       ├── filament/      # Vistas de Filament
│       └── menu/          # Vistas públicas del menú
└── routes/                # Rutas de la aplicación
```

## Roles de Usuario

- **admin**: Acceso completo al sistema
- **cajero**: Gestión de cobros y apertura de caja
- **mesero**: Acceso al POS y gestión de pedidos
- **cocinero**: Vista de cocina y gestión de preparación

## Configuración del Negocio

Los colores y configuración del negocio se pueden editar desde:
- **Panel Admin > Configuración > Negocio > Panel Admin**
- Color primario: Se usa en botones y elementos principales
- Color secundario: Se usa en precios y acentos
- Tema oscuro: Activa/desactiva el modo oscuro en el admin

## Licencia

Licencia MIT - Ver [LICENSE](LICENSE) para más detalles.
