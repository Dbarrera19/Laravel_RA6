<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Publicaciones</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<div class="nav">
    <a href="/users">Usuarios</a>
    <a href="/posts">Publicaciones</a>
</div>

<h1>Publicaciones</h1>

<table>
    <thead>
        <tr>
            <th>Título</th>
            <th>Autor</th>
            <th>Categoría</th>
            <th>Vistas</th>
            <th>Publicado</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($posts as $post)
            <tr>
                <td>{{ $post->title }}</td>
                <td>{{ $post->user->name }}</td>
                <td>{{ $post->category }}</td>
                <td>{{ $post->views }}</td>
                <td>
                    <span class="{{ $post->is_published ? 'status-yes' : 'status-no' }}">
                        {{ $post->is_published ? 'Sí' : 'No' }}
                    </span>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
