@extends('layouts.app')

@section('title', $vendor->name)

@section('content')
    <div class="row-actions" style="justify-content:space-between">
        <h1 style="margin:0">{{ $vendor->name }}</h1>
        <div class="row-actions">
            <a class="btn btn-secondary" href="{{ route('vendors.index') }}">{{ __('messages.back') }}</a>
            @can('vendors.update')
                <a class="btn" href="{{ route('vendors.edit', $vendor) }}">{{ __('messages.edit') }}</a>
            @endcan
        </div>
    </div>

    <div class="card">
        @if ($vendor->code)
            <p class="muted">{{ __('forms.fields.barcode_code') }}</p>
            <p style="display:flex;flex-wrap:wrap;gap:8px;align-items:center">
                <strong>{{ $vendor->code }}</strong>
                @can('vendors.view')
                    <a class="btn btn-secondary" href="{{ route('barcodes.print', ['vendor_id' => $vendor->id]) }}" target="_blank" rel="noopener">{{ __('barcodes.print_labels') }}</a>
                @endcan
            </p>
        @endif
        <p class="muted">{{ __('forms.show.website') }}</p>
        <p>{{ $vendor->website ?? __('forms.common.none') }}</p>
        <p class="muted">{{ __('forms.show.currency_type') }}</p>
        <p>{{ $vendor->currency }} / {{ $vendor->typesDisplay() }}</p>
        <p class="muted">{{ __('forms.fields.registered_at') }}</p>
        <p>{{ $vendor->registered_at?->translatedFormat('d F Y') ?? __('forms.common.none') }}</p>
        <p class="muted">{{ __('forms.show.notes') }}</p>
        <p>{{ $vendor->notes ?? __('forms.common.none') }}</p>
    </div>

    <div class="card">
        <h2 style="margin-top:0">{{ __('messages.accounts') }}</h2>
        <ul>
            @forelse ($vendor->accounts as $a)
                <li>{{ $a->email }} ({{ $a->username }})</li>
            @empty
                <li class="muted">{{ __('forms.common.none') }}</li>
            @endforelse
        </ul>
    </div>
@endsection
