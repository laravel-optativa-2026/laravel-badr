# Tema 04: Migraciones y Modelos

| | |
|---|---|
| **Fecha de inicio** | 10/12/2026 |
| **Fecha de fin** | 10/12/2026 |
| **Tiempo dedicado** | 5 horas |
| **Rama de Git** | `tema04` |

---

## 1. 🎯 Objetivo del tema

Aprender a crear y modificar tablas mediante migraciones de Laravel y utilizar modelos Eloquent para interactuar con la base de datos.

---

## 2. 🛠️ Desarrollo paso a paso

### 2.1 Creación de la migración employees

Se crea una migración para generar la tabla employees.

Comando utilizado:

```bash
php artisan make:migration create_employees_table
```

Contenido de la migración:

```php
public function up(): void
{
    Schema::create('employees', function (Blueprint $table) {

        $table->integer('emp_id');

        $table->string('emp_firstname', 100);

        $table->string('emp_lastname', 100);

        $table->date('emp_birth_date');

        $table->date('emp_hire_date');

        $table->primary('emp_id');

        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('employees');
}
```

Ejecución:

```bash
php artisan migrate
```

---

### 2.2 Comprobación de la tabla

Después de ejecutar la migración se comprobó en DBeaver que la tabla "employees" se había creado correctamente.

Campos creados:

```text
emp_id
emp_firstname
emp_lastname
emp_birth_date
emp_hire_date
created_at
updated_at
```

---

### 2.3 Creación de la migración salary

Se crea una segunda migración para añadir el campo `salary`.

Comando utilizado:

```bash
php artisan make:migration add_salary_to_employees_table --table=employees
```

Contenido de la migración:

```php
public function up(): void
{
    Schema::table('employees', function (Blueprint $table) {

        $table->float('salary')
              ->after('emp_hire_date');

    });
}

public function down(): void
{
    Schema::table('employees', function (Blueprint $table) {

        $table->dropColumn('salary');

    });
}
```

Ejecución:

```bash
php artisan migrate
```

---

### 2.4 Creación del modelo Employee

Se crea el modelo:

```bash
php artisan make:model Employee
```

Archivo:

```text
app/Models/Employee.php
```

Código:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'employees';

    protected $primaryKey = 'emp_id';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'emp_id',
        'emp_firstname',
        'emp_lastname',
        'emp_birth_date',
        'emp_hire_date',
        'salary'
    ];
}
```

---

### 2.5 Creación de una ruta de prueba

Se modifica el fichero `routes/web.php`.

Importación del modelo:

```php
use App\Models\Employee;
```

Ruta de prueba:

```php
Route::get('/crear-empleado', function () {

    Employee::create([
        'emp_id' => 1,
        'emp_firstname' => 'Pedro',
        'emp_lastname' => 'Garcia',
        'emp_birth_date' => '2000-05-10',
        'emp_hire_date' => '2026-12-10',
        'salary' => 1800.50
    ]);

    return 'Empleado creado correctamente';
});
```

Al acceder a la ruta:

```text
http://localhost:8080/crear-empleado
```

se inserta un registro de prueba en la tabla.

---

## 3. 📋 Resumen de comandos utilizados

| Comando | Para qué sirve |
|----------|----------|
| `php artisan make:migration create_employees_table` | Crear la migración inicial. |
| `php artisan migrate` | Ejecutar las migraciones. |
| `php artisan make:migration add_salary_to_employees_table --table=employees` | Modificar una tabla existente. |
| `php artisan make:model Employee` | Crear el modelo Employee. |
| `php artisan migrate:status` | Verificar el estado de las migraciones. |

---

## 4. 🐞 Problemas encontrados y soluciones

### Problema 1: PHP no se reconocía desde Windows

**Qué estaba haciendo:** Intentar ejecutar comandos Artisan desde PowerShell.

**Error:**

```text
php : El término 'php' no se reconoce...
```

**Causa:** El proyecto utiliza Docker y PHP no estaba disponible directamente en Windows.

**Solución:**

Acceder al contenedor PHP:

```bash
docker exec -it proyecto-php-1 bash
```

Después ejecutar los comandos Artisan desde el contenedor.

---

### Problema 2: Laravel estaba configurado para SQLite

**Qué estaba haciendo:** Comprobar la conexión con la base de datos.

**Causa:** El fichero `.env` tenía configurado SQLite.

```env
DB_CONNECTION=sqlite
```

**Solución:**

Modificar la configuración para utilizar MySQL.

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=test
DB_USERNAME=alumno
DB_PASSWORD=alumno
```

Actualizar la configuración:

```bash
php artisan config:clear
```

---

## 5. ✅ Resultado final

### Tabla employees creada correctamente

La tabla `employees` se creó correctamente mediante la migración.

![Tabla employees](img/tema03/1.png)

---

### Campo salary añadido correctamente

La segunda migración añadió correctamente el campo `salary`.

![Campo salary](img/tema03/2.png)

---


### Ruta de prueba funcionando

Al acceder a la ruta:

```text
/crear-empleado
```

Laravel inserta correctamente un registro en la tabla.

![Ruta crear empleado](img/tema03/4.png)

---

### Registro insertado correctamente

Comprobación en DBeaver de que el empleado fue insertado correctamente utilizando Eloquent.

![Ruta crear empleado](img/tema03/3.png)


---


## 6. 💭 Conclusiones

- **Qué he aprendido:** He aprendido a crear tablas mediante migraciones, modificar tablas existentes y utilizar modelos Eloquent para acceder a la base de datos.

- **Qué me ha costado más:** La configuración inicial de la base de datos y el uso de Docker para ejecutar los comandos de Laravel.
