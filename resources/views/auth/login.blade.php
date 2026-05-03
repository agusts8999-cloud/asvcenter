@extends('layouts.guest')

@section('content')
    <form method="post" action="{{ route('login') }}">
        @csrf
        <label for="email">{{ __('auth.email') }}</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">

        <label for="password">{{ __('auth.password') }}</label>
        <div class="password-wrap">
            <input id="password" type="password" name="password" required autocomplete="current-password">
            <button type="button" class="password-toggle" id="password-toggle" aria-controls="password" aria-label="{{ __('auth.toggle_password') }}" title="{{ __('auth.toggle_password') }}">
                <svg class="icon-show" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <svg class="icon-hide" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                </svg>
            </button>
        </div>

        <label style="display:flex;align-items:center;gap:8px;margin-top:10px">
            <input type="checkbox" name="remember" value="1" @checked(old('remember')) style="width:auto">
            <span style="color:#94a3b8;font-size:12px">{{ __('auth.remember') }}</span>
        </label>

        <button type="submit">{{ __('messages.login') }}</button>
    </form>

    @push('scripts')
    <script>
        (function () {
            var btn = document.getElementById('password-toggle');
            var input = document.getElementById('password');
            if (!btn || !input) return;
            btn.addEventListener('click', function () {
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.classList.toggle('is-visible', show);
            });
        })();
    </script>
    @endpush
@endsection
