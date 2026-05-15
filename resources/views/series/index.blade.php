<x-layout title="Séries - Controle de séries">

    @isset($mensagemSucesso)
        <div class="alert alert-success">
            {{ $mensagemSucesso }}
        </div>
    @endisset

    <a class="btn btn-dark mb-2" href='{{ route('series.create') }}'>Adicionar</a>

    <ul class="list-group">
        @foreach($series as $serie)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <h5 id="serie-{{ $serie->id }}" data-name="{{ $serie->name }}">
                    {{ $serie->name }}
                </h5>
                <div class="d-flex m-1">
                    <form action="{{ route('series.destroy', $serie->id) }}" method="post">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">
                            🗑️
                        </button>
                    </form>

                    <button class="btn btn- btn-sm"
                            onclick="trocaInput({{ $serie->id }}, '{{ route('series.update', $serie->id) }}', '{{ csrf_token() }}')">
                        ✏️
                    </button>

                </div>
            </li>
        @endforeach
    </ul>

</x-layout>

