@extends('layouts.app')

@section('title', __('messages.vendors'))

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
        <h1 style="margin:0">{{ __('messages.vendors') }}</h1>
        @can('vendors.create')
            <a class="btn" href="{{ route('vendors.create') }}">{{ __('messages.create') }}</a>
        @endcan
    </div>

    <div class="card" style="padding:0">
        <table>
            <thead>
            <tr>
                <th>{{ __('forms.common.id') }}</th>
                <th>{{ __('forms.table.name') }}</th>
                <th>{{ __('forms.table.type') }}</th>
                <th>{{ __('forms.table.currency') }}</th>
                <th>{{ __('forms.fields.registered_at') }}</th>
                <th>{{ __('messages.actions') }}</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($vendors as $vendor)
                <tr>
                    <td>{{ $vendor->id }}</td>
                    <td>{{ $vendor->name }}</td>
                    <td>{{ $vendor->typesDisplay() }}</td>
                    <td>{{ $vendor->currency }}</td>
                    <td>{{ $vendor->registered_at?->format('Y-m-d') ?? '—' }}</td>
                    <td class="row-actions">
                        @can('vendors.view')
                            <a class="btn btn-secondary" href="{{ route('vendors.show', $vendor) }}">{{ __('forms.common.show') }}</a>
                        @endcan
                        @can('vendors.update')
                            <a class="btn" href="{{ route('vendors.edit', $vendor) }}">{{ __('messages.edit') }}</a>
                        @endcan
                        @can('vendors.delete')
                            <form method="post" action="{{ route('vendors.destroy', $vendor) }}" class="form-delete-confirm" style="display:inline">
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

    <div class="muted">{{ $vendors->links() }}</div>
@endsection
