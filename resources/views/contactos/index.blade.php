@extends('layout')

@section('conteudo')
    <div class="caixa">
        <div class="cabecalho-caixa">
            <h1>Lista de amigos</h1>
        </div>

        @if ($contactos->isEmpty())
            <div class="vazio">
                Ainda não existem contactos.
            </div>
        @else
            <div class="tabela">
                <table>
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Localidade</th>
                            <th>Telemóvel</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($contactos as $contacto)
                            <tr>
                                <td><strong>{{ $contacto->nome }}</strong></td>
                                <td>{{ $contacto->localidade }}</td>
                                <td>{{ $contacto->telemovel }}</td>
                                <td>
                                    <div class="acoes">
                                        <a href="{{ route('contactos.show', $contacto) }}" class="btn">Ver</a>
                                        <a href="{{ route('contactos.edit', $contacto) }}" class="btn">Editar</a>
                                        <form action="{{ route('contactos.destroy', $contacto) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Tem a certeza que pretende apagar este contacto?')" class="btn btn-apagar">Apagar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
