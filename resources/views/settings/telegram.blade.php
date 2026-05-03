@extends('layouts.app')

@section('title', __('settings.tabs.telegram'))

@section('content')
    @include('settings._tabs')
    <h1>{{ __('settings.telegram.title') }}</h1>

    <div class="card">
        <form method="post" action="{{ route('settings.telegram.update') }}">
            @csrf
            <label for="bot_token">{{ __('settings.telegram.bot_token') }}</label>
            <input id="bot_token" name="bot_token" type="password" autocomplete="off" placeholder="{{ __('settings.telegram.token_placeholder') }}">
            @if ($hasBotToken)
                <p class="muted">{{ __('settings.telegram.token_placeholder') }}</p>
            @endif

            <label for="chat_id">{{ __('settings.telegram.chat_id') }}</label>
            <input id="chat_id" name="chat_id" type="text" value="{{ old('chat_id', $chatId) }}">

            <div style="margin-top:12px">
                <button type="submit">{{ __('settings.telegram.save') }}</button>
            </div>
        </form>
    </div>
@endsection
