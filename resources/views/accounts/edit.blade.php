@extends('layouts.app')

@section('content')
    <h1>{{ __('messages.edit') }} — {{ __('messages.accounts') }}</h1>
    <form method="post" action="{{ route('accounts.update', $account) }}" class="card">
        @csrf
        @method('PUT')
        @include('accounts._form', ['account' => $account, 'vendors' => $vendors])
        <div class="row-actions" style="margin-top:12px">
            <button class="btn" type="submit">{{ __('messages.save') }}</button>
            <a class="btn btn-secondary" href="{{ route('accounts.index') }}">{{ __('messages.cancel') }}</a>
        </div>
    </form>
@endsection
