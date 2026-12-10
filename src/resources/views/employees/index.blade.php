@extends('landing.layouts.landing')

@section('title', $title)

@section('header')
    <h1>{{ $title }}</h1>
@endsection

@section('content')
    @if ($employees->isEmpty())
        <p>No hay empleados que cumplan el criterio.</p>
    @else
        <table class="employees-table">
            <caption>Total de registros: {{ $employees->count() }}</caption>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Apellidos</th>
                    <th>Nombre</th>
                    <th>Edad</th>
                    <th>Fecha de contratación</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($employees as $employee)
                    <tr>
                        <td>{{ $employee->emp_id }}</td>
                        <td>{{ $employee->emp_lastname }}</td>
                        <td>{{ $employee->emp_firstname }}</td>
                        <td>{{ \Carbon\Carbon::parse($employee->emp_birth_date)->age }}</td>
                        <td>{{ \Carbon\Carbon::parse($employee->emp_hire_date)->format('Y-m-d') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection