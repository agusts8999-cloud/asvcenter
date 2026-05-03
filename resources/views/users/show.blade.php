@extends('layouts.app')

@section('content')
    <div class="row-actions" style="justify-content:space-between">
        <h1 style="margin:0">{{ $user->name }}</h1>
        <div class="row-actions">
            <a class="btn btn-secondary" href="{{ route('users.index') }}">{{ __('messages.back') }}</a>
            @can('users.update')
                <a class="btn" href="{{ route('users.edit', $user) }}">{{ __('messages.edit') }}</a>
            @endcan
        </div>
    </div>
    <div class="card">
        <p class="muted">{{ __('forms.table.email') }}</p>
        <p>{{ $user->email }}</p>
        <p class="muted">{{ __('forms.table.roles') }}</p>
        <p>{{ $user->roles->pluck('name')->join(', ') }}</p>
    </div>
@endsection
