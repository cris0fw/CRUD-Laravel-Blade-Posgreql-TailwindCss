@extends('layouts.root')
@section("title", "editar notas")
@section('content')
    @component('_components.formEdit', ["notes" => $notes])
        @slot('title', "Titulo")
        @slot('description', "Descripcion de la tarea")
        @slot('button', "Editar tarea")
    @endcomponent
@endsection