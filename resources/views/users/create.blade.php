@extends('layouts.app')

@section('content')
    <h1>{{ __('messages.create') }} — {{ __('messages.users') }}</h1>
    <form method="post" action="{{ route('users.store') }}" class="card">
        @csrf
        @include('users._form', ['user' => null, 'roles' => $roles])
        <div class="row-actions" style="margin-top:12px">
            <button class="btn" type="submit">{{ __('messages.save') }}</button>
            <a class="btn btn-secondary" href="{{ route('users.index') }}">{{ __('messages.cancel') }}</a>
        </div>
    </form>
@endsection
