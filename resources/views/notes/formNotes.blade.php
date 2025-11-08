@extends('layouts.root')
@section("title", "crear formulario")
@section('content')
    @component('_components.form')
        @slot('title', "Titulo")
        @slot('description', "Descripcion de la tarea")
        @slot('button', "Guardar tarea")
    @endcomponent
@endsection