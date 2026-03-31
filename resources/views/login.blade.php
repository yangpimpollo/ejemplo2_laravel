

@extends('layouts.template')

@section('title', 'Login')

@push('styles')
    @vite('resources/css/posts.css')
@endpush


@section('content')


    <div class="local_container">
        <h1>Login Page</h1>
        <p>This is the login page of my app.</p>
        <form action="/login" method="post">
            @csrf
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit">Login</button>
        </form>

        @if (session('status')=='Credenciales incorrectas')
            <div style="color: red; font-weight: bold; margin-bottom: 15px;">
                {{ session('status') }}
            </div>
        @else
            <div style="color: green; font-weight: bold; margin-bottom: 15px;">
                {{ session('status') }}
            </div>
        @endif

    </div>

@endsection

