@extends('layouts.app')

@section('title', $bankAccount->name)

@section('content')
    <h1>{{ $bankAccount->name }}</h1>

    <div class="card">
        <p><strong>{{ __('forms.fields.bank_name') }}:</strong> {{ $bankAccount->bank_name }}</p>
        <p><strong>{{ __('forms.fields.account_number') }}:</strong> {{ $bankAccount->account_number }}</p>
        @if ($bankAccount->notes)
            <p><strong>{{ __('forms.fields.notes') }}:</strong> {{ $bankAccount->notes }}</p>
        @endif
        <p class="muted">{{ __('deposits.linked_entries') }}: {{ $bankAccount->deposit_entries_count }} — {{ __('deposits.linked_transactions') }}: {{ $bankAccount->transactions_count }}</p>
    </div>

    <div class="row-actions">
        @can('bank_accounts.update')
            <a class="btn" href="{{ route('bank-accounts.edit', $bankAccount) }}">{{ __('messages.edit') }}</a>
        @endcan
        <a class="btn btn-secondary" href="{{ route('bank-accounts.index') }}">{{ __('messages.back') }}</a>
    </div>
@endsection
