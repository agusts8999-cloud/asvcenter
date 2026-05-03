@extends('layouts.app')

@section('title', __('settings.tabs.whatsapp'))

@section('content')
    @include('settings._tabs')
    <h1>{{ __('settings.whatsapp.title') }}</h1>

    <div class="card">
        <form method="post" action="{{ route('settings.whatsapp.update') }}">
            @csrf
            <label for="api_url">{{ __('settings.whatsapp.api_url') }}</label>
            <input id="api_url" name="api_url" type="url" value="{{ old('api_url', $apiUrl) }}">

            <label for="token">{{ __('settings.whatsapp.token') }}</label>
            <input id="token" name="token" type="password" autocomplete="off" placeholder="{{ __('settings.whatsapp.token_placeholder') }}">
            @if ($hasToken)
                <p class="muted">{{ __('settings.whatsapp.token_placeholder') }}</p>
            @endif

            <label for="to_number">{{ __('settings.whatsapp.to') }}</label>
            <input id="to_number" name="to_number" type="text" value="{{ old('to_number', $toNumber) }}">

            <div style="margin-top:12px">
                <button type="submit">{{ __('settings.whatsapp.save') }}</button>
            </div>
        </form>
    </div>
@endsection
