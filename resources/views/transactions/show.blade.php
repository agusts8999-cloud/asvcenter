@extends('layouts.app')

@section('content')
    <div class="row-actions" style="justify-content:space-between">
        <h1 style="margin:0">{{ __('forms.transaction.title', ['id' => $transaction->id]) }}</h1>
        <div class="row-actions">
            <a class="btn btn-secondary" href="{{ route('transactions.index') }}">{{ __('messages.back') }}</a>
            @can('transactions.update')
                <a class="btn" href="{{ route('transactions.edit', $transaction) }}">{{ __('messages.edit') }}</a>
            @endcan
        </div>
    </div>
    <div class="card">
        <p class="muted">{{ __('forms.show.vendor_subscription') }}</p>
        <p>{{ $transaction->vendor?->name }} / {{ $transaction->subscription?->name }}</p>
        @if ($transaction->bankAccount)
            <p class="muted">{{ __('forms.fields.bank_account_id') }}</p>
            <p>{{ $transaction->bankAccount->name }} — {{ $transaction->bankAccount->bank_name }}</p>
        @endif
        @php
            $vc = $transaction->vendor?->currency ?? 'USD';
            $primary = $vc === 'IDR' ? $transaction->amount_idr : $transaction->amount_usd;
        @endphp
        <p class="muted">{{ __('forms.show.amounts') }}</p>
        <p>{{ format_currency((string) $primary, $vc) }} / {{ format_decimal_display((string) $transaction->exchange_rate, 2) }} / {{ format_currency((string) $transaction->amount_idr, 'IDR') }}</p>
        <p class="muted">{{ __('forms.show.payment_paid') }}</p>
        <p>{{ $transaction->payment_method }} / {{ $transaction->paid_at?->toDateTimeString() ?? __('forms.common.none') }}</p>
    </div>
@endsection
