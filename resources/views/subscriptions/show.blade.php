@extends('layouts.app')

@section('content')
    <div class="row-actions" style="justify-content:space-between">
        <h1 style="margin:0">{{ $subscription->name }}</h1>
        <div class="row-actions">
            <a class="btn btn-secondary" href="{{ route('subscriptions.index') }}">{{ __('messages.back') }}</a>
            @can('subscriptions.update')
                <a class="btn" href="{{ route('subscriptions.edit', $subscription) }}">{{ __('messages.edit') }}</a>
            @endcan
        </div>
    </div>
    <div class="card">
        @if ($subscription->code)
            <p class="muted">{{ __('forms.fields.barcode_code') }}</p>
            <p style="display:flex;flex-wrap:wrap;gap:8px;align-items:center">
                <strong>{{ $subscription->code }}</strong>
                @can('subscriptions.view')
                    <a class="btn btn-secondary" href="{{ route('barcodes.print', ['subscription_id' => $subscription->id]) }}" target="_blank" rel="noopener">{{ __('barcodes.print_labels') }}</a>
                @endcan
            </p>
        @endif
        <p class="muted">{{ __('forms.show.vendor_service') }}</p>
        <p>{{ $subscription->vendor?->name }} / {{ $subscription->service?->name ?? __('forms.common.none') }}</p>
        <p class="muted">{{ __('forms.show.price_cycle_due') }}</p>
        <p>{{ format_currency((string) $subscription->price_usd, $subscription->vendor?->currency ?? 'USD') }} — {{ __('forms.enums.billing_cycle.'.$subscription->billing_cycle) }} — {{ $subscription->next_due_date?->toDateString() }}</p>
    </div>
@endsection
