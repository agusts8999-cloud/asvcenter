@extends('layouts.app')

@section('title', $sale->name)

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap">
        <h1 style="margin:0">{{ $sale->name }}</h1>
        <div class="row-actions">
            @can('sales.update')
                <a class="btn" href="{{ route('sales.edit', $sale) }}">{{ __('messages.edit') }}</a>
            @endcan
            <a class="btn btn-secondary" href="{{ route('sales.index') }}">{{ __('messages.back') }}</a>
        </div>
    </div>

    <div class="card">
        @if ($sale->code)
            <p class="muted">{{ __('forms.fields.barcode_code') }}</p>
            <p style="display:flex;flex-wrap:wrap;gap:8px;align-items:center">
                <strong>{{ $sale->code }}</strong>
                @can('sales.view')
                    <a class="btn btn-secondary" href="{{ route('barcodes.print', ['sale_id' => $sale->id]) }}" target="_blank" rel="noopener">{{ __('barcodes.print_labels') }}</a>
                @endcan
            </p>
        @endif
        <p class="muted" style="margin-top:12px">{{ __('sales.commission_type') }}</p>
        <p>{{ __('sales.commission.'.$sale->commission_type) }}</p>
        <p class="muted">{{ __('forms.fields.email') }}</p>
        <p>{{ $sale->email ?? '—' }}</p>
        <p class="muted">{{ __('customers.phone') }}</p>
        <p>{{ $sale->phone ?? '—' }}</p>
        <p class="muted">{{ __('customers.address') }}</p>
        <p style="white-space:pre-wrap">{{ $sale->address ?: '—' }}</p>
    </div>

    <div class="card">
        <h2 style="margin-top:0">{{ __('sales.customers_heading') }}</h2>
        <div style="overflow-x:auto">
            <table>
                <thead>
                <tr>
                    <th>{{ __('forms.table.name') }}</th>
                    <th>{{ __('forms.table.email') }}</th>
                    <th>{{ __('messages.actions') }}</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($sale->customers as $c)
                    <tr>
                        <td>{{ $c->name }}</td>
                        <td>{{ $c->email ?? '—' }}</td>
                        <td class="row-actions">
                            @can('customers.view')
                                <a class="btn btn-secondary" href="{{ route('customers.show', $c) }}">{{ __('forms.common.show') }}</a>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="muted">{{ __('forms.common.none') }}</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
