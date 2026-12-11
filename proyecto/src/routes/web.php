<?php

use Illuminate\Support\Facades\Route;
use App\Models\Employee;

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


