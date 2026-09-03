# Nolascorent — Enterprise PropTech & Lease Automation Platform

<p align="center">
  <img src="public/images/apartment_interior_bg.jpg" alt="Nolascorent Banner" width="100%" style="border-radius: 12px; max-height: 420px; object-fit: cover;" />
</p>

<p align="center">
  <strong>Plataforma integral de gestión inmobiliaria, liquidación automatizada de rentas con reglas dinámicas de mora contractual y portal sin contraseñas para inquilinos con enlaces criptográficos seguros.</strong>
</p>

<p align="center">
  <a href="https://php.net"><img src="https://img.shields.io/badge/PHP-8.4-777bb4.svg?style=flat-square&logo=php" alt="PHP 8.4" /></a>
  <a href="https://laravel.com"><img src="https://img.shields.io/badge/Laravel-12.x-ff2d20.svg?style=flat-square&logo=laravel" alt="Laravel 12" /></a>
  <a href="https://tailwindcss.com"><img src="https://img.shields.io/badge/TailwindCSS-v4-38bdf8.svg?style=flat-square&logo=tailwind-css" alt="Tailwind CSS" /></a>
  <a href="https://getbootstrap.com"><img src="https://img.shields.io/badge/Bootstrap-5.3-7952b3.svg?style=flat-square&logo=bootstrap" alt="Bootstrap 5" /></a>
  <a href="https://alpinejs.dev"><img src="https://img.shields.io/badge/Alpine.js-3.x-8bc0d0.svg?style=flat-square&logo=alpine.js" alt="Alpine.js" /></a>
  <a href="https://github.com/soyalejandrolopez/nolascorent/actions"><img src="https://img.shields.io/badge/Tests-84%20Passed-10b981.svg?style=flat-square&logo=github" alt="84 Tests Passing" /></a>
  <a href="https://www.hamstersoftware.com/"><img src="https://img.shields.io/badge/Powered%20by-Hamster%20Software-4f46e5.svg?style=flat-square" alt="Hamster Software" /></a>
</p>

---

## 🌟 Características Principales

### 🏢 Gestión Completa de Propiedades & Portafolios
- Catálogo interactivo de inmuebles residenciales y comerciales con fotos reales y estados dinámicos (`Disponible`, `Ocupada`).
- Desglose de amenidades: habitaciones, baños, metraje, dirección y canon mensual estipulado.
- Filtros reactivos en tiempo real por ciudad, tipología y estado.

### 📜 Contratos Digitales & Reglas Dinámicas de Mora
- Creación y administración de contratos de arrendamiento vinculados a propiedades e inquilinos.
- **Motor Financiero de Mora**:
  - Días de gracia configurables por contrato.
  - Recargos por mora en modalidad **porcentual** o **monto fijo**.
  - Cálculo instantáneo de balances pendientes, vencidos y exigibles (`BalanceCalculator`).

### 🔐 Portal Corporativo del Inquilino (Sin Contraseñas)
- Acceso inmediato mediante token criptográfico único SHA-256 de 64 caracteres (`/tenant/{access_token}`).
- Consulta transparente de contratos vigentes, histórico contable y recibos de pago.
- Radicación directa de solicitudes de mantenimiento con clasificación de prioridad (`Baja`, `Media`, `Alta`, `Emergencia`).

### 📊 Consola Ejecutiva & Generación de Reportes
- Dashboard gerencial con 6 tarjetas KPI financieras (Recaudación total, canon proyectado, contratos en vigor, unidades ocupadas, pagos vencidos).
- **Centro de Reportes Oficiales**: Generación y exportación de informes mensuales y anuales en formato **PDF** y **Excel (CSV)** bilingüe (Español / Inglés).
- Módulo de comunicación por correo electrónico directo a inquilinos con plantillas automáticas preconfiguradas.

### 📱 Experiencia Móvil & Diseño Adaptativo
- Barra de navegación inferior fija estilo aplicación nativa (*App Dock*) optimizada para smartphones.
- Tablas responsivas con desplazamiento horizontal asistido para evitar desbordamientos.
- Modales táctiles y alertas interactivas con SweetAlert2.
- Soporte multilingüe en caliente (Español / Inglés) en todas las interfaces públicas y privadas.

---

## 🛠️ Stack Tecnológico

| Capa | Tecnologías |
| :--- | :--- |
| **Backend** | PHP 8.4, Laravel 12, Eloquent ORM, SQLite / MySQL / PostgreSQL |
| **Frontend** | Tailwind CSS v4, Bootstrap 5.3, Alpine.js, Blade Components, FontAwesome 6 |
| **Librerías UI** | Select2, jQuery UI Datepicker, Moment.js, SweetAlert2 |
| **Reportes & PDFs** | DomPDF, Laravel Blade PDF Templates, CSV Stream Exporter |
| **Pruebas & Calidad**| PHPUnit 11 (84 Tests / 385 Aserciones), Laravel Pint |

---

## 🚀 Instalación y Puesta en Marcha

### Prerrequisitos
- PHP >= 8.4 con extensiones `sqlite3`, `pdo_sqlite`, `gd`, `mbstring`, `openssl`
- Composer >= 2.x
- Node.js >= 20.x & npm

### 1. Clonar el Repositorio
```bash
git clone https://github.com/soyalejandrolopez/nolascorent.git
cd nolascorent
```

### 2. Instalar Dependencias
```bash
# Dependencias PHP
composer install

# Dependencias Frontend
npm install
```

### 3. Configuración del Entorno
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Base de Datos y Semillas
```bash
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
```

### 5. Compilar Assets y Ejecutar Servidor
```bash
# Compilar frontend
npm run build

# Iniciar servidor local
php artisan serve
```

Ingresa en tu navegador a: **`http://127.0.0.1:8000`**

---

## 🔑 Credenciales de Demostración

| Rol | Correo Electrónico | Contraseña |
| :--- | :--- | :--- |
| **Administrador / Landlord** | `admin@nolascorent.com` | `password` |

*Para acceder como inquilino, utiliza el botón "Ingresar con Token" en la landing page o navega a la URL con token generada por el seeder.*

---

## 🧪 Ejecución de Pruebas

El proyecto cuenta con una cobertura completa de pruebas funcionales y de integración:

```bash
# Ejecutar suite de pruebas con PHPUnit
php artisan test

# Formatear código con Laravel Pint
vendor/bin/pint --format agent
```

```
PASS  Tests\Feature\AuthViewsTest
PASS  Tests\Feature\BackofficeCrudViewsTest
PASS  Tests\Feature\CustomErrorViewsTest
PASS  Tests\Feature\DashboardEmailTest
PASS  Tests\Feature\DashboardViewTest
PASS  Tests\Feature\LandingPageTest
PASS  Tests\Feature\MobileNavigationTest
PASS  Tests\Feature\PropertyImageTest
PASS  Tests\Feature\ReportFeatureTest
PASS  Tests\Feature\TenantViewTest
...
Tests:    84 passed (385 assertions)
Duration: 2.01s
```

---

## 🏢 Arquitectura de Páginas de Error

El sistema incluye vistas de error personalizadas y bilingües con código corporativo de auditoría (*Audit Incident ID*):
- `401 Unauthorized`
- `403 Access Denied`
- `404 Page Not Found`
- `419 Page Expired`
- `429 Too Many Requests`
- `500 Server Error`
- `503 Service Unavailable`

---

## 📄 Licencia y Créditos

Este proyecto está bajo la licencia [MIT](LICENSE).

Powered by [**Hamster Software**](https://www.hamstersoftware.com/).
