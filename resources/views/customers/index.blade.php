@extends('layouts.app')

@section('title', __('messages.customers'))

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
        <h1 style="margin:0">{{ __('messages.customers') }}</h1>
        @can('customers.create')
            <a class="btn" href="{{ route('customers.create') }}">{{ __('messages.create') }}</a>
        @endcan
    </div>

    <div class="card" style="padding:0">
        <table>
            <thead>
            <tr>
                <th>{{ __('forms.common.id') }}</th>
                <th>{{ __('forms.table.name') }}</th>
                <th>{{ __('forms.table.email') }}</th>
                <th>{{ __('customers.phone') }}</th>
                <th>{{ __('messages.services') }}</th>
                <th>{{ __('sales.title_single') }}</th>
                <th>{{ __('customers.registered_at') }}</th>
                <th>{{ __('customers.last_payment') }}</th>
                <th>{{ __('messages.actions') }}</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($customers as $c)
                @php
                    $lastPay = $c->payments->first();
                @endphp
                <tr>
                    <td>{{ $c->id }}</td>
                    <td>{{ $c->name }}</td>
                    <td>{{ $c->email ?? '—' }}</td>
                    <td>{{ $c->phone ?? '—' }}</td>
                    <td>{{ $c->service?->name ?? __('forms.common.none') }}</td>
                    <td>{{ $c->sale?->name ?? '—' }}</td>
                    <td>{{ $c->registered_at?->toDateString() ?? '—' }}</td>
                    <td>
                        @if ($lastPay)
                            {{ format_currency((string) $lastPay->amount_idr, 'IDR') }}
                            — {{ __('customers.status.'.$lastPay->status) }}
                        @else
                            {{ __('forms.common.none') }}
                        @endif
                    </td>
                    <td class="row-actions">
                        @can('customers.view')
                            <a class="btn btn-secondary" href="{{ route('customers.show', $c) }}">{{ __('forms.common.show') }}</a>
                        @endcan
                        @can('customers.update')
                            <a class="btn" href="{{ route('customers.edit', $c) }}">{{ __('messages.edit') }}</a>
                        @endcan
                        @can('customers.delete')
                            <form method="post" action="{{ route('customers.destroy', $c) }}" class="form-delete-confirm" style="display:inline">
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

    <div class="muted" style="margin-top:12px">{{ $customers->links() }}</div>
@endsection
