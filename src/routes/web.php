<?php

use App\Models\Employee;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing.home')->name('home');
Route::view('/about', 'landing.about')->name('about');
Route::view('/contact', 'landing.contact')->name('contact');
Route::view('/services', 'landing.services')->name('services');

Route::get('/crear-empleado', function () {
    $employee = Employee::create([
        'emp_id' => (Employee::max('emp_id') ?? 0) + 1,
        'emp_firstname' => 'Lucia',
        'emp_lastname' => 'Fernandez',
        'emp_birth_date' => '1992-06-15',
        'emp_hire_date' => '2026-01-15',
        'salary' => 42500.00,
    ]);

    return $employee;
});