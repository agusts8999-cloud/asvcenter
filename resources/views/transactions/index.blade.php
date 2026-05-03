@extends('layouts.app')

@section('title', __('messages.transactions'))

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
        <h1 style="margin:0">{{ __('messages.transactions') }}</h1>
        @can('transactions.create')
            <a class="btn" href="{{ route('transactions.create') }}">{{ __('messages.create') }}</a>
        @endcan
    </div>

    <div class="card" style="padding:0">
        <div class="table-responsive">
        <table>
            <thead>
            <tr>
                <th>{{ __('forms.common.id') }}</th>
                <th>{{ __('forms.table.vendor') }}</th>
                <th>{{ __('forms.table.subscription') }}</th>
                <th>{{ __('forms.table.vendor_charge') }}</th>
                <th>{{ __('forms.table.rate') }}</th>
                <th>{{ __('forms.table.pool_impact') }}</th>
                <th>{{ __('forms.table.paid_at') }}</th>
                <th>{{ __('messages.actions') }}</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($transactions as $t)
                <tr>
                    <td>{{ $t->id }}</td>
                    <td>{{ $t->vendor?->name }}</td>
                    <td>{{ $t->subscription?->name }}</td>
                    @php
                        $vc = $t->vendor?->currency ?? 'USD';
                        $primary = $vc === 'IDR' ? $t->amount_idr : $t->amount_usd;
                    @endphp
                    <td>{{ format_currency((string) $primary, $vc) }}</td>
                    <td>{{ format_decimal_display((string) $t->exchange_rate, 2) }}</td>
                    <td>{{ format_currency((string) $t->amount_idr, 'IDR') }}</td>
                    <td>{{ $t->paid_at?->toDateTimeString() ?? __('forms.common.none') }}</td>
                    <td class="row-actions">
                        @can('transactions.view')
                            <a class="btn btn-secondary" href="{{ route('transactions.show', $t) }}">{{ __('forms.common.show') }}</a>
                        @endcan
                        @can('transactions.update')
                            <a class="btn" href="{{ route('transactions.edit', $t) }}">{{ __('messages.edit') }}</a>
                        @endcan
                        @can('transactions.delete')
                            <form method="post" action="{{ route('transactions.destroy', $t) }}" class="form-delete-confirm" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">{{ __('messages.delete') }}</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
    </div>

    <div class="muted">{{ $transactions->links() }}</div>
@endsection
