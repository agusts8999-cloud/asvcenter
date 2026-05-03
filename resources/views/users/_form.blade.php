<label for="name">{{ __('forms.fields.name') }}</label>
<input id="name" name="name" value="{{ old('name', $user?->name) }}" required>

<label for="email">{{ __('forms.fields.email') }}</label>
<input id="email" type="email" name="email" value="{{ old('email', $user?->email) }}" required>

<label for="password">{{ __('forms.fields.password') }}</label>
<div class="password-wrap">
    <input id="password" type="password" name="password" @if(!isset($user)) required @endif autocomplete="new-password" minlength="8">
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
@if(isset($user))
    <p class="muted">{{ __('forms.common.password_leave_blank') }}</p>
@endif

<label for="password_confirmation">{{ __('forms.fields.password_confirmation') }}</label>
<div class="password-wrap">
    <input id="password_confirmation" type="password" name="password_confirmation" @if(!isset($user)) required @endif autocomplete="new-password" minlength="8">
    <button type="button" class="password-toggle" id="password-confirmation-toggle" aria-controls="password_confirmation" aria-label="{{ __('auth.toggle_password') }}" title="{{ __('auth.toggle_password') }}">
        <svg class="icon-show" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
        <svg class="icon-hide" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
        </svg>
    </button>
</div>

@if(!empty($mailReady))
    <div class="form-checkbox-row" style="margin-top:16px;border-top:none;padding-top:0">
        <label class="form-checkbox-label" style="margin-top:0">
            <input type="checkbox" name="send_password_email" value="1" class="form-checkbox-input" @checked(old('send_password_email'))>
            <span class="form-checkbox-text">{{ __('forms.users.send_password_email') }}</span>
        </label>
        <p class="muted" style="margin:8px 0 0 28px;font-size:12px">{{ __('forms.users.send_password_email_help') }}</p>
    </div>
@endif

<p class="muted" style="margin-top:12px">{{ __('forms.users.section_roles') }}</p>
@foreach ($roles as $role)
    <label style="display:flex;gap:8px;align-items:center;margin-top:6px">
        <input type="checkbox" name="roles[]" value="{{ $role->name }}" @checked(in_array($role->name, old('roles', isset($user) ? $user->roles->pluck('name')->all() : []), true))>
        <span>{{ $role->name }}</span>
    </label>
@endforeach

@once
    @push('scripts')
    <script>
        (function () {
            document.querySelectorAll('.password-toggle').forEach(function (btn) {
                var controls = btn.getAttribute('aria-controls');
                var input = controls ? document.getElementById(controls) : null;
                if (!input) return;
                btn.addEventListener('click', function () {
                    var show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    btn.classList.toggle('is-visible', show);
                });
            });
        })();
    </script>
    @endpush
@endonce
