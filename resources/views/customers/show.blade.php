@extends('layouts.app')

@section('title', __('messages.customers'))

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap">
        <h1 style="margin:0">{{ $customer->name }}</h1>
        <div class="row-actions">
            @can('customers.update')
                <a class="btn" href="{{ route('customers.edit', $customer) }}">{{ __('messages.edit') }}</a>
            @endcan
            <a class="btn btn-secondary" href="{{ route('customers.index') }}">{{ __('messages.back') }}</a>
        </div>
    </div>

    <div class="card">
        <p style="margin:0"><strong>{{ __('forms.table.email') }}:</strong> {{ $customer->email ?? '—' }}</p>
        <p style="margin:8px 0 0"><strong>{{ __('customers.phone') }}:</strong> {{ $customer->phone ?? '—' }}</p>
        <p style="margin:8px 0 0"><strong>{{ __('forms.fields.website') }}:</strong>
            @if ($customer->website)
                <a href="{{ $customer->website }}" target="_blank" rel="noopener noreferrer">{{ $customer->website }}</a>
            @else
                —
            @endif
        </p>
        <p style="margin:12px 0 0"><strong>{{ __('customers.address') }}:</strong></p>
        <p style="margin:4px 0 0;white-space:pre-wrap">{{ $customer->address ?: '—' }}</p>
        <p style="margin:12px 0 0"><strong>{{ __('customers.package') }}:</strong> {{ $customer->service?->name ?? __('forms.common.none') }}</p>
        <p style="margin:8px 0 0"><strong>{{ __('sales.title_single') }}:</strong>
            @if ($customer->sale)
                <a href="{{ route('sales.show', $customer->sale) }}">{{ $customer->sale->name }}</a>
                <span class="muted">({{ __('sales.commission.'.$customer->sale->commission_type) }})</span>
            @else
                —
            @endif
        </p>
        @if ($customer->code)
            <p style="margin:12px 0 0"><strong>{{ __('forms.fields.barcode_code') }}:</strong></p>
            <p style="margin:4px 0 0;display:flex;flex-wrap:wrap;gap:8px;align-items:center">
                <strong>{{ $customer->code }}</strong>
                @can('customers.view')
                    <a class="btn btn-secondary" href="{{ route('barcodes.print', ['customer_id' => $customer->id]) }}" target="_blank" rel="noopener">{{ __('barcodes.print_labels') }}</a>
                @endcan
            </p>
        @endif
        <p style="margin:8px 0 0"><strong>{{ __('customers.registered_at') }}:</strong> {{ $customer->registered_at?->toDateString() ?? '—' }}</p>
        <p style="margin:8px 0 0"><strong>{{ __('customers.subscription_started_at') }}:</strong> {{ $customer->subscription_started_at?->toDateString() ?? '—' }}</p>
        <p style="margin:8px 0 0"><strong>{{ __('customers.subscription_ends_at') }}:</strong> {{ $customer->subscription_ends_at?->toDateString() ?? '—' }}</p>
    </div>

    @can('customers.update')
        <div class="card">
            <h2 style="margin-top:0">{{ __('customers.add_payment') }}</h2>
            <p class="muted" style="margin:0 0 12px;font-size:12px">{{ __('customers.payment_hint') }}</p>
            <form method="post" action="{{ route('customers.payments.store', $customer) }}">
                @csrf
                <label for="amount_idr">{{ __('customers.amount_idr') }}</label>
                <input id="amount_idr" class="js-money-input" type="text" name="amount_idr" inputmode="decimal" autocomplete="off" value="{{ old('amount_idr') }}" required>

                <label for="payment_status">{{ __('customers.payment_status') }}</label>
                <select id="payment_status" name="status" required>
                    @foreach (['pending', 'paid', 'cancelled', 'refunded'] as $st)
                        <option value="{{ $st }}" @selected(old('status', 'paid') === $st)>{{ __('customers.status.'.$st) }}</option>
                    @endforeach
                </select>

                <label for="paid_at">{{ __('customers.paid_at') }} {{ __('forms.common.optional_in_parens') }}</label>
                <input id="paid_at" class="js-calendar-date" type="text" name="paid_at" value="{{ old('paid_at') }}" autocomplete="off" readonly>

                <label for="notes">{{ __('customers.notes') }}</label>
                <textarea id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>

                <div class="row-actions" style="margin-top:12px">
                    <button class="btn" type="submit">{{ __('messages.save') }}</button>
                </div>
            </form>
        </div>
    @endcan

    <div class="card">
        <h2 style="margin-top:0">{{ __('customers.payments_heading') }}</h2>
        <div style="overflow-x:auto">
            <table>
                <thead>
                <tr>
                    <th>{{ __('forms.common.id') }}</th>
                    <th>{{ __('customers.amount_idr') }}</th>
                    <th>{{ __('forms.table.status') }}</th>
                    <th>{{ __('customers.paid_at') }}</th>
                    <th>{{ __('customers.notes') }}</th>
                    <th>{{ __('messages.actions') }}</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($customer->payments as $p)
                    <tr>
                        <td>{{ $p->id }}</td>
                        <td>{{ format_currency((string) $p->amount_idr, 'IDR') }}</td>
                        <td>{{ __('customers.status.'.$p->status) }}</td>
                        <td>{{ $p->paid_at?->toDateString() ?? '—' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($p->notes ?? '', 80) }}</td>
                        <td class="row-actions">
                            @can('customers.update')
                                <form method="post" action="{{ route('customers.payments.destroy', [$customer, $p]) }}" class="form-delete-confirm" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" type="submit">{{ __('messages.delete') }}</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted">{{ __('forms.common.none') }}</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
