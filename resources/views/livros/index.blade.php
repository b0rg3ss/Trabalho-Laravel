<h1>Lista de Livros</h1>

<ul>
@foreach($livros as $livro)
    <li>
        <a href="{{ route('livros.show', $livro->id) }}">
            {{ $livro->titulo }} - {{ $livro->autor }}
        </a>
    </li>
@endforeach
</ul>
