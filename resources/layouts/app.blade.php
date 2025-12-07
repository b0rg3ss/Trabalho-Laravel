<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Meus Livros</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand" href="{{ route('livros.index') }}">Meus Livros</a>
  </div>
</nav>
<main class="py-4">
    <div class="container">
        @yield('content')
    </div>
</main>
</body>
</html>
