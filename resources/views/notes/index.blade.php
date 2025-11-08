@extends('layouts.root')
@section('title', "notes")
@section('content')
    <h1 class="text-slate-200 text-center text-2xl mt-5">Todas las tareas</h1>

    @if ($notes->count() === 0)
    <div class="flex justify-center items-center h-screen">
        <div class="w-10 h-10 border-4 border-t-transparent border-green-400 rounded-full animate-spin"></div>
    </div>

    @else
       <div class="flex flex-wrap justify-center gap-4 mt-10">
             @foreach ($notes as $note)
          
                  @component('_components.card', ['data' => $note])
                @slot("edit", "Editar")
            @endcomponent
        @endforeach
       </div>
    @endif
@endsection