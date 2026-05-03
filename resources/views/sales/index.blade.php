@extends('layouts.app')

@section('title', __('messages.sales'))

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
        <h1 style="margin:0">{{ __('messages.sales') }}</h1>
        @can('sales.create')
            <a class="btn" href="{{ route('sales.create') }}">{{ __('messages.create') }}</a>
        @endcan
    </div>

    <div class="card" style="padding:0">
        <table>
            <thead>
            <tr>
                <th>{{ __('forms.common.id') }}</th>
                <th>{{ __('forms.table.name') }}</th>
                <th>{{ __('forms.fields.barcode_code') }}</th>
                <th>{{ __('sales.commission_type') }}</th>
                <th>{{ __('messages.customers') }}</th>
                <th>{{ __('messages.actions') }}</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($sales as $s)
                <tr>
                    <td>{{ $s->id }}</td>
                    <td>{{ $s->name }}</td>
                    <td>{{ $s->code ?? '—' }}</td>
                    <td>{{ __('sales.commission.'.$s->commission_type) }}</td>
                    <td>{{ $s->customers_count }}</td>
                    <td class="row-actions">
                        @can('sales.view')
                            <a class="btn btn-secondary" href="{{ route('sales.show', $s) }}">{{ __('forms.common.show') }}</a>
                        @endcan
                        @can('sales.update')
                            <a class="btn" href="{{ route('sales.edit', $s) }}">{{ __('messages.edit') }}</a>
                        @endcan
                        @can('sales.delete')
                            <form method="post" action="{{ route('sales.destroy', $s) }}" class="form-delete-confirm" style="display:inline">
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

    <div class="muted" style="margin-top:12px">{{ $sales->links() }}</div>
@endsection
