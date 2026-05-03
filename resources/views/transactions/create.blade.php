@extends('layouts.app')

@section('content')
    <h1>{{ __('messages.create') }} — {{ __('messages.transactions') }}</h1>
    <form method="post" action="{{ route('transactions.store') }}" class="card">
        @csrf
        @include('transactions._form', ['transaction' => null, 'vendors' => $vendors, 'subscriptions' => $subscriptions])
        <div class="row-actions" style="margin-top:12px">
            <button class="btn" type="submit">{{ __('messages.save') }}</button>
            <a class="btn btn-secondary" href="{{ route('transactions.index') }}">{{ __('messages.cancel') }}</a>
        </div>
    </form>
@endsection
