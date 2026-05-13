<x-layout title="Séries - Controle de séries">
    <a href='/series/criar'>Adicionar</a>

    <ul>
        @foreach($series as $serie)
            <li>{{ $serie }}</li>
        @endforeach
    </ul>

</x-layout>

