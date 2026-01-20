<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios y Posts</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>Usuarios y Posts</h1>

    <!-- Tabla de Usuarios -->
    <h2>Usuarios ({{ count($users) }})</h2>
    @if(count($users) > 0)
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Usuario</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Fecha Creación</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->username }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->role ?? 'N/A' }}</td>
                        <td>{{ $user->active ? 'Activo' : 'Inactivo' }}</td>
                        <td>{{ $user->created_at ? $user->created_at->format('d/m/Y H:i') : 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No hay usuarios registrados</p>
    @endif

    <!-- Tabla de Posts -->
    <h2>Posts ({{ count($posts) }})</h2>
    @if(count($posts) > 0)
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Categoría</th>
                    <th>Extracto</th>
                    <th>Vistas</th>
                    <th>Estado</th>
                    <th>Fecha Publicación</th>
                </tr>
            </thead>
            <tbody>
                @foreach($posts as $post)
                    <tr>
                        <td>{{ $post->id }}</td>
                        <td>{{ $post->title }}</td>
                        <td>{{ $post->user ? $post->user->name : 'Desconocido' }}</td>
                        <td>{{ $post->category ?? 'N/A' }}</td>
                        <td>{{ $post->excerpt ?? 'Sin extracto' }}</td>
                        <td>{{ $post->views ?? 0 }}</td>
                        <td>{{ $post->is_published ? 'Publicado' : 'Borrador' }}</td>
                        <td>{{ $post->published_at ? $post->published_at->format('d/m/Y H:i') : 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No hay posts registrados</p>
    @endif

</body>
</html>
