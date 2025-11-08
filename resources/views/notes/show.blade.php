@extends('layouts.root')
@section("title", "show note")
@section('content')
    <h1>{{$note->title}}</h1>
    <p>{{$note->description}}</p>
@endsection