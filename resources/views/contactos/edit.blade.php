@extends('layout')

@section('conteudo')
    <div class="caixa">
        <div class="conteudo">
            <h1 style="margin-bottom: 22px;">Editar contacto</h1>

            <form action="{{ route('contactos.update', $contacto) }}" method="POST">
                @method('PUT')
                @include('contactos.form')
            </form>
        </div>
    </div>
@endsection
