@extends('layouts.app')

@section('content')
    <div class="row-actions" style="justify-content:space-between">
        <h1 style="margin:0">{{ $account->email }}</h1>
        <div class="row-actions">
            <a class="btn btn-secondary" href="{{ route('accounts.index') }}">{{ __('messages.back') }}</a>
            @can('accounts.update')
                <a class="btn" href="{{ route('accounts.edit', $account) }}">{{ __('messages.edit') }}</a>
            @endcan
        </div>
    </div>
    <div class="card">
        <p class="muted">{{ __('forms.show.vendor') }}</p>
        <p>{{ $account->vendor?->name }}</p>
        <p class="muted">{{ __('forms.show.username') }}</p>
        <p>{{ $account->username }}</p>
        <p class="muted">{{ __('forms.show.notes') }}</p>
        <p>{{ $account->notes ?? __('forms.common.none') }}</p>
    </div>
@endsection
