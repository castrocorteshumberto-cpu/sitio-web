@extends('layouts.app')

@section('title', 'Panel')

@section('content')
    <div class="tarjeta ancha">
        <h1>Hola, {{ auth()->user()->name }}</h1>
        <p class="intro">
            Sesión activa en el <strong>Servidor {{ config('app.site_id') }}</strong>.
            Refresca el navegador unas veces: el balanceador puede enviarte al otro nodo
            y tu sesión debe seguir válida, porque el navegador conserva la cookie de sesión.
        </p>

        <div class="datos">
            <dl>
                <dt>Usuario</dt>
                <dd>{{ auth()->user()->email }}</dd>

                <dt>Servidor</dt>
                <dd>{{ config('app.site_id') }}</dd>

                <dt>Región</dt>
                <dd>{{ config('app.region') }}</dd>

                <dt>Escritura</dt>
                <dd>{{ config('database.connections.mysql.write.host.0') }}:{{ config('database.connections.mysql.port') }}</dd>

                <dt>Lectura</dt>
                <dd>{{ config('database.connections.mysql.read.host.0') }}:{{ config('database.connections.mysql.port') }}</dd>

                <dt>Hostname</dt>
                <dd>{{ gethostname() }}</dd>
            </dl>
        </div>

        <p class="enlace">
            <a href="{{ route('seguridad.index') }}">Seguridad de la cuenta (2FA)</a>
        </p>

        <form class="salir" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    </div>
@endsection
