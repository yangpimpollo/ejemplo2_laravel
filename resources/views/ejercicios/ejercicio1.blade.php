

@extends('layouts.template')

@section('title', 'Ejercicio 1')

@push('styles')
    @vite('resources/css/menu.css')
@endpush


@section('content')
    <div class="local_container">
        <h1>Ejercicio 1</h1>
        <p>hacer carculadora simple</p>
        <h2>Colocar 2 números:</h2>

        <form action="ejercicio1" method="post"> 
            @csrf 
            <input type="number" name="num1" placeholder="Número 1" required><br>
            <input type="number" name="num2" placeholder="Número 2" required><br>
            <select name="operacion" class="form-control mb-2">
                <option value="add">Sumar</option>
                <option value="sub">Restar</option>
                <option value="mul">Multiplicar</option>
                <option value="div">Dividir</option>
            </select>
            <br><br>
            <button type="submit">Calcular</button>
        </form>

        @if(isset($resultado))
            <h3>Resultado: {{ $resultado }}</h3>
        @endif
    </div>


@endsection
