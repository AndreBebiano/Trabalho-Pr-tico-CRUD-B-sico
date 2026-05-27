@extends('layout')

@section('conteudo')
    <div class="card">
        <h1>Novo contacto</h1>

        <form action="{{ route('contactos.store') }}" method="POST">
            @include('form')
        </form>
    </div>
@endsection
