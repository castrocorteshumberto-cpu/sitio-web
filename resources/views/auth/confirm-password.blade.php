@extends('layouts.app')

@section('title', 'Confirmar contraseña')

@section('content')
    <div class="tarjeta">
        <h1>Confirma tu contraseña</h1>
        <p class="intro">
            Antes de administrar el segundo factor necesitamos comprobar que eres tú.
        </p>

        @if ($errors->any())
            <div class="aviso">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.confirm.store') }}">
            @csrf

            <div class="campo">
                <label for="password">Contraseña</label>
                <input id="password" type="password" name="password" required autocomplete="current-password">
            </div>

            <button type="submit">Confirmar</button>
        </form>

        <p class="enlace">
            <a href="{{ route('seguridad.index') }}">Volver a seguridad</a>
        </p>
    </div>
@endsection
