<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Study First</title>
</head>
<body style="font-family: sans-serif; padding: 40px;">
    <h1>Dashboard</h1>
    <p>Halo, {{ auth()->user()->name }}</p>

    <form action="{{ route('logout') }}" method="POST" style="margin-top: 20px;">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>