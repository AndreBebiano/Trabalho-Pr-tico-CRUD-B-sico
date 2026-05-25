@extends('layout')

@section('conteudo')
    <div class="caixa">
        <div class="conteudo">
            <h1 style="margin-bottom: 22px;">Novo contacto</h1>

            <form action="{{ route('contactos.store') }}" method="POST">
                @include('contactos.form')
            </form>
        </div>
    </div>
@endsection
