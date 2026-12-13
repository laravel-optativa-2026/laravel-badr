<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado empleados</title>

    <style>

        table{
            width:100%;
            border-collapse: collapse;
        }

        th,td{
            border:1px solid black;
            padding:8px;
            text-align:left;
        }

        th{
            background:#dddddd;
        }

    </style>

</head>
<body>

<h1>Listado de empleados</h1>

<p>Total registros: {{ $employees->count() }}</p>

@if($employees->isEmpty())

    <p>No hay empleados que cumplan el criterio.</p>

@else

<table>

    <tr>
        <th>ID</th>
        <th>Apellidos</th>
        <th>Nombre</th>
        <th>Edad</th>
        <th>Fecha de contratación</th>
    </tr>

    @foreach($employees as $employee)

    <tr>

        <td>{{ $employee->emp_id }}</td>

        <td>{{ $employee->emp_lastname }}</td>

        <td>{{ $employee->emp_firstname }}</td>

        <td>
            {{ \Carbon\Carbon::parse($employee->emp_birth_date)->age }}
        </td>

        <td>
            {{ $employee->emp_hire_date }}
        </td>

    </tr>

    @endforeach

</table>

@endif

</body>
</html>