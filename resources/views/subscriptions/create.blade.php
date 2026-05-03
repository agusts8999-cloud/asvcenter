@extends('layouts.app')

@section('content')
    <h1>{{ __('messages.create') }} — {{ __('messages.subscriptions') }}</h1>
    <form method="post" action="{{ route('subscriptions.store') }}" class="card">
        @csrf
        @include('subscriptions._form', ['subscription' => null, 'vendors' => $vendors, 'services' => $services])
        <div class="row-actions" style="margin-top:12px">
            <button class="btn" type="submit">{{ __('messages.save') }}</button>
            <a class="btn btn-secondary" href="{{ route('subscriptions.index') }}">{{ __('messages.cancel') }}</a>
        </div>
    </form>
@endsection
