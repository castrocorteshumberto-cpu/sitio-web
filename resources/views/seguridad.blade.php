@extends('layouts.app')

@section('title', 'Seguridad')

@section('content')
    <div class="tarjeta ancha">
        <h1>Seguridad de la cuenta</h1>
        <p class="intro">{{ $user->email }}</p>

        @php($mensajes = [
            'two-factor-authentication-enabled' => 'Segundo factor habilitado. Escanea el QR y confirma el código.',
            'two-factor-authentication-confirmed' => 'Segundo factor confirmado y activo.',
            'two-factor-authentication-disabled' => 'Segundo factor desactivado.',
            'recovery-codes-generated' => 'Nuevos códigos de recuperación generados.',
        ])

        @if (session('status'))
            <div class="aviso" style="background:#eef7f1;border-color:#c9ddd1;color:#2f6f4e;">
                {{ $mensajes[session('status')] ?? 'Operación completada.' }}
            </div>
        @endif

        @if ($errors->any())
            <div class="aviso">{{ $errors->first() }}</div>
        @endif

        @php($bolsa2fa = $errors->getBag('confirmTwoFactorAuthentication'))
        @if ($bolsa2fa->any())
            <div class="aviso">{{ $bolsa2fa->first() }}</div>
        @endif

        @if (! $user->two_factor_secret)
            <p>
                El segundo factor todavía no está activado. Es obligatorio para usar la aplicación:
                cada inicio de sesión pedirá un código temporal además de la contraseña.
            </p>

            @if (! $passwordConfirmed)
                <p class="intro">Primero confirma tu contraseña para poder activarlo.</p>

                <form method="POST" action="{{ route('password.confirm.store') }}">
                    @csrf

                    <div class="campo">
                        <label for="password">Contraseña</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password">
                    </div>

                    <button type="submit">Confirmar contraseña</button>
                </form>
            @else
                <form method="POST" action="{{ route('two-factor.enable') }}">
                    @csrf
                    <button type="submit">Activar 2FA</button>
                </form>
            @endif
        @elseif (! $user->two_factor_confirmed_at)
            <p>
                Escanea el código con Google Authenticator (o cualquier app TOTP) y confirma
                con el código de 6 dígitos que aparezca.
            </p>

            <div style="background:#fff;padding:1rem;border:1px solid #dde3e8;border-radius:8px;display:inline-block;">
                {!! $user->twoFactorQrCodeSvg() !!}
            </div>

            <p class="error" style="margin-top:.75rem;">
                Si no puedes escanear, introduce esta clave en la app:
                <code>{{ decrypt($user->two_factor_secret) }}</code>
            </p>

            <form method="POST" action="{{ route('two-factor.confirm') }}" style="margin-top:1rem;">
                @csrf

                <div class="campo">
                    <label for="code">Código de 6 dígitos</label>
                    <input id="code" type="text" name="code" inputmode="numeric" autocomplete="one-time-code" required autofocus>
                </div>

                <button type="submit">Confirmar y activar</button>
            </form>
        @else
            <p><strong>2FA activo.</strong> Cada inicio de sesión pedirá un código temporal.</p>

            <h2 style="font-size:1.05rem;margin:1.5rem 0 .5rem;">Códigos de recuperación</h2>
            <p class="intro">
                Guárdalos en un lugar seguro. Cada código sirve una sola vez si pierdes el teléfono.
            </p>

            <ul style="columns:2;margin:0 0 1rem;padding-left:1.2rem;font-family:ui-monospace,monospace;font-size:.9rem;">
                @foreach ($user->recoveryCodes() as $codigo)
                    <li>{{ $codigo }}</li>
                @endforeach
            </ul>

            <form method="POST" action="{{ route('two-factor.regenerate-recovery-codes') }}" style="margin-bottom:.75rem;">
                @csrf
                <button type="submit">Regenerar códigos de recuperación</button>
            </form>

            <form method="POST" action="{{ route('two-factor.disable') }}">
                @csrf
                @method('DELETE')
                <button type="submit" style="background:#47535e;">Desactivar 2FA</button>
            </form>

            <p class="enlace">
                <a href="{{ route('dashboard') }}">Volver al panel</a>
            </p>
        @endif

        <form class="salir" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    </div>
@endsection
