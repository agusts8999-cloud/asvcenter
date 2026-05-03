@extends('layouts.app')

@section('title', __('settings.profile.title'))

@section('content')
    @include('settings._tabs', ['tab' => 'profile'])
    <h1>{{ __('settings.profile.title') }}</h1>

    <div class="card">
        <form method="post" action="{{ route('settings.profile.update') }}" enctype="multipart/form-data">
            @csrf
            <label for="name">{{ __('settings.profile.name') }}</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}">

            <label for="avatar">{{ __('settings.profile.avatar') }}</label>
            <input id="avatar" name="avatar" type="file" accept="image/*">

            @if ($user->avatar_path)
                <p class="muted" style="margin-top:8px">
                    <img src="{{ public_storage_url($user->avatar_path) }}" alt="" width="96" height="96" style="border-radius:50%;object-fit:cover;border:1px solid #334155;max-width:96px;max-height:96px">
                </p>
            @endif

            <div style="margin-top:12px">
                <button type="submit">{{ __('settings.profile.save') }}</button>
            </div>
        </form>
    </div>
@endsection
