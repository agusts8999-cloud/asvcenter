@extends('layouts.app')

@section('content')
    <h1>{{ __('messages.create') }} — {{ __('messages.accounts') }}</h1>
    <form method="post" action="{{ route('accounts.store') }}" class="card">
        @csrf
        @include('accounts._form', ['account' => null, 'vendors' => $vendors])
        <div class="row-actions" style="margin-top:12px">
            <button class="btn" type="submit">{{ __('messages.save') }}</button>
            <a class="btn btn-secondary" href="{{ route('accounts.index') }}">{{ __('messages.cancel') }}</a>
        </div>
    </form>
@endsection
