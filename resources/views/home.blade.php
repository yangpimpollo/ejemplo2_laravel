

@extends('layouts.template')

@section('title', 'Home')

@push('styles')
    @vite('resources/css/home.css')
@endpush


@section('content')
    <div class="local_container">
        <h2>Home Page</h2>
        <p>This is the home page of my app.</p>
    </div>
@endsection

