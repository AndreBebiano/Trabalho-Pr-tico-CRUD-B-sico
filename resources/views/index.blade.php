@extends('layout')

@section('conteudo')
    <div class="card">
        <h1>Contactos</h1>

        @if ($contactos->isEmpty())
            <p>Não existem contactos ainda.</p>
        @else
            @foreach ($contactos as $contacto)
                <div class="list-item">
                    <p class="item-title">{{ $contacto->nome }}</p>
                    <p class="item-row"><strong>Localidade:</strong> {{ $contacto->localidade }}</p>
                    <p class="item-row"><strong>Telemóvel:</strong> {{ $contacto->telemovel }}</p>

                    <div class="item-actions">
                        <a href="{{ route('contactos.show', $contacto) }}" class="btn btn-secondary">Ver</a>
                        <a href="{{ route('contactos.edit', $contacto) }}" class="btn btn-secondary">Editar</a>
                        <form action="{{ route('contactos.destroy', $contacto) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-secondary" onclick="return confirm('Tem a certeza que pretende apagar este contacto?')">
                                Apagar
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
@endsection
