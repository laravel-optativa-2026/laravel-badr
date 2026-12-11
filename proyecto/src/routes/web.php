<?php

use Illuminate\Support\Facades\Route;
use App\Models\Employee;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});


Route::view('/', 'landing.index')->name('home');
Route::view('/services', 'landing.services')->name('services');
Route::view('/contact', 'landing.contact')->name('contact');

Route::get('/crear-empleado', function () {

    Employee::create([
        'emp_id' => 1,
        'emp_firstname' => 'BADR',
        'emp_lastname' => 'Rachikh',
        'emp_birth_date' => '2000-01-01',
        'emp_hire_date' => '2026-12-10',
        'salary' => 1900.50
    ]);

    return 'Empleado creado correctamente';
});

Route::get('/employees/by-id',
    [EmployeeController::class, 'byId'])
    ->name('employees.byId');

Route::get('/employees/by-lastname',
    [EmployeeController::class, 'byLastName'])
    ->name('employees.byLastName');

Route::get('/employees/filter-letter',
    [EmployeeController::class, 'lastNameStartsWith'])
    ->name('employees.starts');

Route::get('/employees/filter-year',
    [EmployeeController::class, 'bornIn'])
    ->name('employees.born');


Route::get('/products',        [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');


// routa del examen 

use App\Http\Controllers\StudentController;

Route::prefix('students')->group(function () {
    Route::get('/by-id', [StudentController::class, 'byId'])->name('students.by-id');
    Route::get('/by-lastname', [StudentController::class, 'byLastName'])->name('students.by-lastname');
    Route::get('/filter-letter', [StudentController::class, 'startsWith'])->name('students.filter-letter');
    Route::get('/filter-lastnames', [StudentController::class, 'inLastNames'])->name('students.filter-lastnames');
});