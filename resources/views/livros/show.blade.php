<h1>Detalhes do Livro</h1>

<p><strong>Título:</strong> {{ $livro->titulo }}</p>
<p><strong>Autor:</strong> {{ $livro->autor }}</p>
<p><strong>Ano:</strong> {{ $livro->ano }}</p>

<a href="{{ route('livros.index') }}">Voltar</a>
