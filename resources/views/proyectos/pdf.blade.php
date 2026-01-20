<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Requerimientos - {{ $proyecto->nombre }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        h1 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h1>Proyecto: {{ $proyecto->nombre }}</h1>
    <p>{{ $proyecto->descripcion }}</p>

    <h3>Requerimientos</h3>
    <table>
        <thead>
            <tr>
                <th>Título</th>
                <th>Descripción</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            @foreach($proyecto->requerimientos as $req)
                <tr>
                    <td>{{ $req->titulo }}</td>
                    <td>{{ $req->descripcion }}</td>
                    <td>{{ $req->created_at->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
