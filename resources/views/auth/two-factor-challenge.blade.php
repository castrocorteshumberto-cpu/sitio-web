@extends('layouts.app')

@section('title', 'Verificación en dos pasos')

@section('content')
    <div class="tarjeta">
        <h1>Verificación en dos pasos</h1>
        <p class="intro">
            Escribe el código de 6 dígitos de tu aplicación autenticadora.<br>
            <strong>{{ config('app.region') }}</strong> · Servidor {{ config('app.site_id') }}
        </p>

        @if ($errors->any())
            <div class="aviso">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('two-factor.login.store') }}">
            @csrf

            <div class="campo">
                <label for="code">Código</label>
                <input id="code" type="text" name="code" inputmode="numeric" autocomplete="one-time-code" autofocus>
            </div>

            <button type="submit">Verificar</button>
        </form>

        <details style="margin-top:1.25rem;">
            <summary style="cursor:pointer;color:#66727d;font-size:.9rem;">Usar un código de recuperación</summary>

            <form method="POST" action="{{ route('two-factor.login.store') }}" style="margin-top:1rem;">
                @csrf

                <div class="campo">
                    <label for="recovery_code">Código de recuperación</label>
                    <input id="recovery_code" type="text" name="recovery_code" autocomplete="off">
                </div>

                <button type="submit">Entrar con recuperación</button>
            </form>
        </details>

        <p class="enlace">
            <a href="{{ route('login') }}">Volver al inicio de sesión</a>
        </p>
    </div>
@endsection
