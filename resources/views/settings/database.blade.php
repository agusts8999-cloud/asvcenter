@extends('layouts.app')

@section('title', __('settings.tabs.database'))

@section('content')
    @include('settings._tabs')
    <h1>{{ __('settings.database.title') }}</h1>

    <p class="muted">{{ __('settings.database.warning') }}</p>

    <div class="card">
        <form method="post" action="{{ route('settings.database.update') }}">
            @csrf
            <label for="db_connection">{{ __('settings.database.connection') }}</label>
            <select id="db_connection" name="db_connection" required>
                <option value="pgsql" @selected(old('db_connection', $db_connection) === 'pgsql')>pgsql</option>
                <option value="mysql" @selected(old('db_connection', $db_connection) === 'mysql')>mysql</option>
            </select>

            <label for="db_host">{{ __('settings.database.host') }}</label>
            <input id="db_host" name="db_host" type="text" value="{{ old('db_host', $db_host) }}" required>

            <label for="db_port">{{ __('settings.database.port') }}</label>
            <input id="db_port" name="db_port" type="number" min="1" max="65535" value="{{ old('db_port', $db_port) }}" required>

            <label for="db_database">{{ __('settings.database.database') }}</label>
            <input id="db_database" name="db_database" type="text" value="{{ old('db_database', $db_database) }}" required>

            <label for="db_username">{{ __('settings.database.username') }}</label>
            <input id="db_username" name="db_username" type="text" value="{{ old('db_username', $db_username) }}" required autocomplete="username">

            <label for="db_password">{{ __('settings.database.password') }}</label>
            <input id="db_password" name="db_password" type="password" autocomplete="new-password" placeholder="{{ __('settings.database.password_placeholder') }}">

            <label for="db_charset">{{ __('settings.database.charset') }}</label>
            <input id="db_charset" name="db_charset" type="text" value="{{ old('db_charset', $db_charset) }}">

            <label for="db_sslmode">{{ __('settings.database.sslmode') }}</label>
            <input id="db_sslmode" name="db_sslmode" type="text" value="{{ old('db_sslmode', $db_sslmode) }}">

            <div style="margin-top:12px">
                <button type="submit">{{ __('settings.database.save') }}</button>
            </div>
        </form>
    </div>
@endsection
