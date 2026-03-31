

@extends('layouts.template')

@section('title', 'Menu')

@push('styles')
    @vite('resources/css/menu.css')
@endpush


@section('content')
    <div class="local_container">
        <h2>Menu Page</h2>
        <p>This is the menu page of my app.</p>
        <ul> 
            <li><a href="{{ url('ejercicio1') }}" >Ejercicio 1</a></li>
            <li><a href="{{ url('ejercicio2') }}" >Ejercicio 2</a></li>
            <li><a href="{{ url('ejercicio3') }}" >Ejercicio 3</a></li>
        </ul>
    </div>


@endsection
