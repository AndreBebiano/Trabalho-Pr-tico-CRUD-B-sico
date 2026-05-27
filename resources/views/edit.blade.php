@extends('layout')

@section('conteudo')
    <div class="card">
        <h1>Editar contacto</h1>

        <form action="{{ route('contactos.update', $contacto) }}" method="POST">
            @method('PUT')
            @include('form')
        </form>
    </div>
@endsection
