@extends('layouts.app')

@section('content')
    <section class="auth-card">
        <h1>Crea el teu compte</h1>
        <p>Registra't per votar i compartir la teva opinió sobre els partits.</p>

        <form class="auth-form" method="POST" action="{{ route('register.store') }}">
            @csrf
            <label for="name">
                Nom
                <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required autofocus>
                @error('name')
                    <span class="auth-error">{{ $message }}</span>
                @enderror
            </label>
            <label for="email">
                Correu electrònic
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                @error('email')
                    <span class="auth-error">{{ $message }}</span>
                @enderror
            </label>
            <label for="password">
                Contrasenya (mínim 8 caràcters)
                <input id="password" type="password" name="password" autocomplete="new-password" minlength="8" required>
                @error('password')
                    <span class="auth-error">{{ $message }}</span>
                @enderror
            </label>
            <label for="password_confirmation">
                Repeteix la contrasenya
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" minlength="8" required>
            </label>
            <button type="submit">Crea el compte</button>
        </form>

        <p class="auth-footer">Ja tens compte? <a href="{{ route('login') }}">Inicia sessió</a>.</p>
    </section>
@endsection
