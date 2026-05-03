<label for="vendor_id">{{ __('forms.fields.vendor_id') }}</label>
<select id="vendor_id" name="vendor_id" required>
    @foreach ($vendors as $v)
        <option value="{{ $v->id }}" @selected((string) old('vendor_id', $account?->vendor_id) === (string) $v->id)>{{ $v->name }}</option>
    @endforeach
</select>

<label for="email">{{ __('forms.fields.email') }}</label>
<input id="email" type="email" name="email" value="{{ old('email', $account?->email) }}" required>

<label for="username">{{ __('forms.fields.username') }}</label>
<input id="username" name="username" value="{{ old('username', $account?->username) }}" required>

<label for="password">{{ __('forms.fields.password') }}</label>
<input id="password" type="password" name="password" @if(!isset($account)) required @endif>
@if(isset($account))
    <p class="muted">{{ __('forms.common.password_leave_blank') }}</p>
@endif

<label for="api_key">{{ __('forms.fields.api_key') }}</label>
<input id="api_key" name="api_key" value="{{ old('api_key') }}" placeholder="{{ isset($account) ? __('forms.help.api_key_placeholder') : '' }}">

<label for="notes">{{ __('forms.fields.notes') }}</label>
<textarea id="notes" name="notes" rows="4">{{ old('notes', $account?->notes) }}</textarea>
