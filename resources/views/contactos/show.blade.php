@extends('layout')

@section('conteudo')
    <div class="caixa">
        <div class="conteudo">
            <div class="linha-titulo">
                <h1>{{ $contacto->nome }}</h1>
                <a href="{{ route('contactos.edit', $contacto) }}" class="btn btn-principal">Editar</a>
            </div>

            <dl class="detalhes">
                <div>
                    <dt>Alcunha</dt>
                    <dd>{{ $contacto->alcunha ?: 'Sem alcunha' }}</dd>
                </div>
                <div>
                    <dt>Telemóvel</dt>
                    <dd>{{ $contacto->telemovel }}</dd>
                </div>
                <div>
                    <dt>Email</dt>
                    <dd>{{ $contacto->email ?: 'Sem email' }}</dd>
                </div>
                <div>
                    <dt>Localidade</dt>
                    <dd>{{ $contacto->localidade }}</dd>
                </div>
                <div class="campo-grande">
                    <dt>Observações</dt>
                    <dd class="texto-longo">{{ $contacto->observacoes ?: 'Sem observações' }}</dd>
                </div>
            </dl>

            <div style="margin-top: 24px;">
                <a href="{{ route('contactos.index') }}" class="btn">Voltar</a>
            </div>
        </div>
    </div>
@endsection
