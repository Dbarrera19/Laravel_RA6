<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<div class="nav">
    <a href="/users">Usuarios</a>
    <a href="/posts">Publicaciones</a>
</div>

<h1>Usuarios</h1>

@foreach ($users as $user)
    <div class="card">
        <strong>{{ $user->name }}</strong>
        <span class="badge {{ $user->role }}">{{ strtoupper($user->role) }}</span><br>
        <small>{{ $user->email }}</small><br>
        <small>Publicaciones: {{ $user->posts_count }}</small>
    </div>
@endforeach

</body>
</html>
