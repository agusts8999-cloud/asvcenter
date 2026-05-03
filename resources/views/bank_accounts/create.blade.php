@extends('layouts.app')

@section('title', __('messages.create'))

@section('content')
    <h1>{{ __('messages.create') }} — {{ __('messages.bank_accounts') }}</h1>

    <form method="post" action="{{ route('bank-accounts.store') }}" class="card">
        @csrf
        @include('bank_accounts._form', ['bankAccount' => null])
        <div class="row-actions" style="margin-top:12px">
            <button class="btn" type="submit">{{ __('messages.save') }}</button>
            <a class="btn btn-secondary" href="{{ route('bank-accounts.index') }}">{{ __('messages.cancel') }}</a>
        </div>
    </form>
@endsection
