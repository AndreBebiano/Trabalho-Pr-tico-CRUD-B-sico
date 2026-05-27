@extends('layout')

@section('conteudo')
    <div class="card">
        <h1>{{ $contacto->nome }}</h1>

        <div class="form-group">
            <strong>Alcunha</strong>
            <p>{{ $contacto->alcunha ?: 'Sem alcunha' }}</p>
        </div>

        <div class="form-group">
            <strong>Telemóvel</strong>
            <p>{{ $contacto->telemovel }}</p>
        </div>

        <div class="form-group">
            <strong>Email</strong>
            <p>{{ $contacto->email ?: 'Sem email' }}</p>
        </div>

        <div class="form-group">
            <strong>Localidade</strong>
            <p>{{ $contacto->localidade }}</p>
        </div>

        <div class="form-group">
            <strong>Observações</strong>
            <p>{{ $contacto->observacoes ?: 'Sem observações' }}</p>
        </div>

        <div class="field-actions">
            <a href="{{ route('contactos.index') }}" class="btn btn-secondary">Voltar</a>
        </div>
    </div>
@endsection
