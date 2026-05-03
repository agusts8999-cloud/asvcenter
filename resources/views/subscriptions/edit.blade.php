@extends('layouts.app')

@section('content')
    <h1>{{ __('messages.edit') }} — {{ __('messages.subscriptions') }}</h1>
    <form method="post" action="{{ route('subscriptions.update', $subscription) }}" class="card">
        @csrf
        @method('PUT')
        @include('subscriptions._form', ['subscription' => $subscription, 'vendors' => $vendors, 'services' => $services])
        <div class="row-actions" style="margin-top:12px">
            <button class="btn" type="submit">{{ __('messages.save') }}</button>
            <a class="btn btn-secondary" href="{{ route('subscriptions.index') }}">{{ __('messages.cancel') }}</a>
        </div>
    </form>
@endsection
