<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Artista</title>
</head>
<body>
    <h1>Cadastrar Novo Artista</h1>

    @if(session('success'))
        <p style="color: green; font-weight: bold;">{{ session('success') }}</p>
    @endif

    <form action="{{ route('artists.store') }}" method="POST">
        @csrf
        <div>
            <label for="name">Nome do Artista:</label>
            <input type="text" name="name" id="name" required>
        </div>
        <br>
        <button type="submit">Salvar Artista</button>
    </form>

    <br>
    <hr>
    <nav>
        <a href="{{ url('/') }}">Voltar para a Inicial</a> | 
        <a href="{{ route('albums.create') }}">Ir para Cadastro de Álbuns</a>
    </nav>
</body>
</html>