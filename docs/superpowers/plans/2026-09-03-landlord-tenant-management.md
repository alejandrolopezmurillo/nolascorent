# Landlord Tenant Management Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Construir sistema para landlord gestione múltiples propiedades y tenants con leases, documentos, pagos/balances, late fees por contrato, recordatorios, portal tenant via link único y módulo mantenimiento.

**Architecture:** Laravel 13 + Breeze Blade, Eloquent con 6 modelos principales, Services para LateFeeEngine y BalanceCalculator, generación PDF con dompdf, notificaciones vía queue/database + scheduler para recordatorios, portal tenant con signed token (hash). Tailwind+Bootstrap coexistence.

**Tech Stack:** Laravel 13.30, PHP 8.4, Breeze Blade, MySQL/SQLite, dompdf, Alpine, Bootstrap 5.3, SweetAlert2

**Spec:** Conversación usuario — dashboard admin con registro propiedades/leases, docs, pagos/balances, late fees por contrato, recordatorios, portal tenant single link, mantenimiento.

## Global Constraints
- PHP ^8.3, Laravel ^13.17, Pint style, PHPUnit 12
- No brainrot, usar factories/states, tests feature
- Dark mode ya instalado en Breeze
- Mantener compatibilidad con librerías JS ya instaladas

---

### Task 1: Modelos base + Migraciones (Properties, Tenants, Leases)

**Files:**
- Create: `database/migrations/2026_09_03_000001_create_properties_table.php`
- Create: `database/migrations/2026_09_03_000002_create_tenants_table.php`
- Create: `database/migrations/2026_09_03_000003_create_leases_table.php`
- Create: `app/Models/Property.php`
- Create: `app/Models/Tenant.php`
- Create: `app/Models/Lease.php`
- Create: `database/factories/PropertyFactory.php`
- Create: `database/factories/TenantFactory.php`
- Create: `database/factories/LeaseFactory.php`

**Interfaces:**
- Consumes: User (landlord)
- Produces: Property::landlord(), tenants(), leases(); Tenant::leases(); Lease::property(), tenant(), payments(), documents()

- [ ] **Step 1: Crear migración properties**
```php
Schema::create('properties', fn (Blueprint $t) => {
  $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
  $t->string('name'); $t->string('address'); $t->string('city'); $t->string('state'); $t->string('zip');
  $t->enum('property_type', ['apartment','house','condo','commercial','other'])->default('apartment');
  $t->integer('bedrooms')->nullable(); $t->integer('bathrooms')->nullable();
  $t->decimal('monthly_rent',10,2); $t->text('description')->nullable();
  $t->enum('status',['available','occupied','maintenance'])->default('available');
  $t->timestamps();
});
```

- [ ] **Step 2: Crear migración tenants**
```php
Schema::create('tenants', fn(Blueprint $t)=>{
  $t->id(); $t->string('first_name'); $t->string('last_name'); $t->string('email')->unique();
  $t->string('phone')->nullable(); $t->string('access_token',64)->unique()->nullable();
  $t->timestamps();
});
```

- [ ] **Step 3: Crear migración leases con late fee configurable por contrato**
```php
Schema::create('leases', fn(Blueprint $t)=>{
  $t->id(); $t->foreignId('property_id')->constrained()->cascadeOnDelete();
  $t->foreignId('tenant_id')->constrained()->cascadeOnDelete();
  $t->date('start_date'); $t->date('end_date'); $t->decimal('monthly_rent',10,2);
  $t->decimal('security_deposit',10,2)->default(0); $t->enum('status',['draft','active','expired','terminated'])->default('active');
  $t->enum('late_fee_type',['none','fixed','percentage'])->default('none');
  $t->decimal('late_fee_amount',10,2)->nullable(); // fixed amount o % (ej 5.00 = 5%)
  $t->integer('grace_period_days')->default(3);
  $t->date('next_due_date')->nullable();
  $t->timestamps();
});
```

- [ ] **Step 4: Crear modelos con relaciones y casts**
- [ ] **Step 5: Factories y testar migrate:fresh**

Run: `php artisan migrate:fresh --seed` + `php artisan test`
Expected: PASS

- [ ] **Step 6: Commit**
```bash
git add database/migrations/* app/Models/* database/factories/*
git commit -m "feat: add Property, Tenant, Lease models with late fee per contract"
```

### Task 2: Pagos + BalanceCalculator + LateFeeEngine

**Files:**
- Create: `database/migrations/2026_09_03_000004_create_payments_table.php`
- Create: `app/Models/Payment.php`
- Create: `app/Services/BalanceCalculator.php`
- Create: `app/Services/LateFeeService.php`
- Create: `database/factories/PaymentFactory.php`
- Test: `tests/Feature/LateFeeTest.php`
- Test: `tests/Feature/BalanceTest.php`

**Interfaces:**
- Produces: LateFeeService::calculate(Lease $lease, Carbon $dueDate, Carbon $paidDate): float; BalanceCalculator::balance(Lease $lease): float; ::totalPaid, ::totalDue

- [ ] **Step 1: Migración payments**
```php
Schema::create('payments', fn(Blueprint $t)=>{
  $t->id(); $t->foreignId('lease_id')->constrained()->cascadeOnDelete();
  $t->decimal('amount',10,2); $t->date('due_date'); $t->date('payment_date')->nullable();
  $t->decimal('late_fee_applied',10,2)->default(0);
  $t->enum('status',['pending','paid','partial','overdue'])->default('pending');
  $t->string('method')->nullable(); $t->text('notes')->nullable(); $t->timestamps();
});
```

- [ ] **Step 2: Implementar LateFeeService**
- fixed: late_fee_amount si paidDate > dueDate+grace
- percentage: monthly_rent * (late_fee_amount/100)
- configurable por Lease

- [ ] **Step 3: BalanceCalculator — sum due (months*rent + late fees) - sum paid**
- [ ] **Step 4: Tests para ambos servicios**
- [ ] **Step 5: Commit**

### Task 3: Documentos (lease, addendums, notices) con PDF

**Files:**
- Create: `database/migrations/2026_09_03_000005_create_documents_table.php`
- Create: `app/Models/Document.php`
- Create: `app/Services/DocumentService.php`
- Create: `app/Http/Controllers/DocumentController.php`
- Create: `resources/views/documents/*.blade.php`
- Modify: `composer.json` add barryvdh/laravel-dompdf

**Interfaces:**
- Produces: DocumentService::generate(Lease $lease, string $type, array $data): Document; storage en `storage/app/documents`

- [ ] **Step 1: composer require barryvdh/laravel-dompdf**
- [ ] **Step 2: Migración documents (lease_id, type enum, file_path, data json)**
- [ ] **Step 3: Service genera PDF desde blade y guarda**
- [ ] **Step 4: Controller CRUD + download**
- [ ] **Step 5: Tests**

### Task 4: Mantenimiento (solicitudes tenant)

**Files:**
- Create: `database/migrations/2026_09_03_000006_create_maintenance_requests_table.php`
- Create: `app/Models/MaintenanceRequest.php`
- Create: `app/Http/Controllers/MaintenanceRequestController.php`
- Create: `app/Http/Controllers/Tenant/MaintenanceRequestController.php`

- [ ] Steps similares: migración (property_id, tenant_id, lease_id, title, description, priority enum, status enum)
- Relaciones y CRUD doble: landlord y tenant portal

### Task 5: Portal Tenant Single Link + Auth por Token

**Files:**
- Create: `app/Http/Controllers/TenantPortalController.php`
- Create: `app/Http/Middleware/EnsureTenantToken.php`
- Create: `resources/views/tenant/portal.blade.php` etc
- Modify: `routes/web.php` add signed routes

- Tenant recibe `access_token` único, ruta ` /tenant/{token}` valida con hash, muestra lease, balance, pagos, mantenimiento, documentos. No requiere login Breeze.

### Task 6: Dashboard Admin + CRUD Completo (Properties, Tenants, Leases, Payments)

**Files:**
- Create: `app/Http/Controllers/DashboardController.php`
- Create: `app/Http/Controllers/PropertyController.php` etc (5 controllers)
- Create: `resources/views/dashboard.blade.php` modified + `resources/views/properties/*` etc
- Modify: `routes/web.php` resources

- Dashboard muestra KPIs: total properties, occupied, rent due, overdue, balance total

### Task 7: Recordatorios Automáticos (Scheduler + Notifications)

**Files:**
- Create: `app/Console/Commands/SendRentReminders.php`
- Create: `app/Console/Commands/ApplyLateFees.php`
- Create: `app/Notifications/RentDueNotification.php` etc
- Modify: `routes/console.php` schedule daily

- Rent due 3 días antes, past due al día siguiente, late fee applied tras grace_period

### Task 8: Seeders, Policies, Tests Integración y Pulido UI

**Files:**
- Modify: `database/seeders/DatabaseSeeder.php`
- Create: `tests/Feature/PropertyCrudTest.php` etc
- Modify: `resources/views/layouts/*` integración Bootstrap/Animate/SweetAlert2

Cada task termina con pint + test + commit independiente.
