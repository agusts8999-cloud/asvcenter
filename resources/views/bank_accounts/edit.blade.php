@extends('layouts.app')

@section('title', __('messages.edit'))

@section('content')
    <h1>{{ __('messages.edit') }} — {{ __('messages.bank_accounts') }}</h1>

    <form method="post" action="{{ route('bank-accounts.update', $bankAccount) }}" class="card">
        @csrf
        @method('PUT')
        @include('bank_accounts._form', ['bankAccount' => $bankAccount])
        <div class="row-actions" style="margin-top:12px">
            <button class="btn" type="submit">{{ __('messages.save') }}</button>
            <a class="btn btn-secondary" href="{{ route('bank-accounts.index') }}">{{ __('messages.cancel') }}</a>
        </div>
    </form>
@endsection
