@extends('layouts.app')

@section('content')
    <section class="auth-card">
        <h1>Inicia sessió</h1>
        <p>Entra per votar els partits i participar en els comentaris.</p>

        <form class="auth-form" method="POST" action="{{ route('login.store') }}">
            @csrf
            <label for="email">
                Correu electrònic
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                @error('email')
                    <span class="auth-error">{{ $message }}</span>
                @enderror
            </label>
            <label for="password">
                Contrasenya
                <input id="password" type="password" name="password" autocomplete="current-password" required>
                @error('password')
                    <span class="auth-error">{{ $message }}</span>
                @enderror
            </label>
            <label class="remember-option" for="remember">
                <input id="remember" type="checkbox" name="remember" value="1">
                Mantén la sessió iniciada
            </label>
            <button type="submit">Inicia sessió</button>
        </form>

        <p class="auth-footer">Encara no tens compte? <a href="{{ route('register') }}">Registra't</a>.</p>
    </section>
@endsection
