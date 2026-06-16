<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Álbum</title>
</head>
<body>
    <h1>Cadastrar Novo Álbum</h1>

    @if(session('success'))
        <p style="color: green; font-weight: bold;">{{ session('success') }}</p>
    @endif

    <form action="{{ route('albums.store') }}" method="POST">
        @csrf
        <div>
            <label for="title">Título do Álbum:</label>
            <input type="text" name="title" id="title" required>
        </div>
        <br>
        <div>
            <label for="release_year">Ano de Lançamento:</label>
            <input type="number" name="release_year" id="release_year" required>
        </div>
        <br>
        <div>
            <label for="artist_id">Artista/Produtor:</label>
            <select name="artist_id" id="artist_id" required>
                <option value="">Selecione um artista</option>
                @foreach($artists as $artist)
                    <option value="{{ $artist->id }}">{{ $artist->name }}</option>
                @endforeach
            </select>
        </div>
        <br>
        <button type="submit">Salvar Álbum</button>
    </form>

    <br>
    <hr>
    <nav>
        <a href="{{ url('/') }}">Voltar para a Inicial</a> | 
        <a href="{{ route('artists.create') }}">Cadastrar Novo Artista</a>
    </nav>
</body>
</html>