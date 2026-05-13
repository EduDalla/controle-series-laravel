<x-layout title="Séries - Controle de séries">
    <ul>
        @foreach($series as $serie)
            <li>{{ $serie }}</li>
        @endforeach
    </ul>
</x-layout>

