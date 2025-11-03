<!DOCTYPE html>
<html lang="es">

<head>
    <title>Perfiles PDF</title>
    <style>
        body {
            font-family: sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        thead {
            background-color: #f2f2f2;
        }

        h2 {
            text-align: center;
        }
    </style>
</head>

<body>
    <h2>Lista de Perfiles</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>C&oacute;digo</th>
                <th>Nombre</th>
                <th>Secciones</th>
                <th>Fecha creaci&oacute;n</th>
            </tr>
        </thead>
        <tbody>
            @foreach($profiles as $key => $profile)
            <tr>
                <td>{{ $key + 1}}</td>
                <td>{{ $profile->code }}</td>
                <td>{{ $profile->name }}</td>
                <td>
                    <ul>
                        @foreach ($profile->sections as $section)
                        <li>{{ $section }}</li>
                        @endforeach
                    </ul>
                </td>
                <td>{{ \Carbon\Carbon::parse($profile->created_at)->format('d/m/Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>