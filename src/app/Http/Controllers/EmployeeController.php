<?php

namespace App\Http\Controllers;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Collection;

class EmployeeController extends Controller
{
    public function byId()
    {
        $employees = Employee::orderBy('emp_id', 'asc')->get();
        return $this->render($employees, 'Empleados ordenados por ID');
    }

    public function byLastName()
    {
        $employees = Employee::orderBy('emp_lastname', 'asc')
            ->orderBy('emp_firstname', 'asc')
            ->get();

        return $this->render($employees, 'Empleados ordenados por apellidos y nombre');
    }

    public function lastNameStartsWith()
    {
        $employees = Employee::where('emp_lastname', 'like', 'A%')
            ->orderBy('emp_lastname', 'asc')
            ->orderBy('emp_firstname', 'asc')
            ->get();
        return $this->render($employees, 'Empleados con apellido que empieza por A');
    }

    public function bornIn()
    {
        $employees = Employee::whereYear('emp_birth_date', 1990)
            ->orderBy('emp_lastname', 'asc')
            ->orderBy('emp_firstname', 'asc')
            ->get();
        return $this->render($employees, 'Empleados nacidos en 1990');
    }

    private function render(Collection $employees, string $title)
    {
        return view('employees.index', compact('employees', 'title'));
    }
}
