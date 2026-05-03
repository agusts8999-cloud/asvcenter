@extends('layouts.app')

@section('title', __('messages.services'))

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
        <h1 style="margin:0">{{ __('messages.services') }}</h1>
        @can('services.create')
            <a class="btn" href="{{ route('services.create') }}">{{ __('messages.create') }}</a>
        @endcan
    </div>

    <div class="card" style="padding:0">
        <table>
            <thead>
            <tr>
                <th>{{ __('forms.common.id') }}</th>
                <th>{{ __('forms.table.name') }}</th>
                <th>{{ __('forms.table.vendor') }}</th>
                <th>{{ __('forms.table.account') }}</th>
                <th>{{ __('forms.table.status') }}</th>
                <th>{{ __('messages.actions') }}</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($services as $service)
                <tr>
                    <td>{{ $service->id }}</td>
                    <td>{{ $service->name }}</td>
                    <td>{{ $service->vendor?->name }}</td>
                    <td>{{ $service->account?->email }}</td>
                    <td>{{ __('forms.enums.service_status.'.$service->status) }}</td>
                    <td class="row-actions">
                        @can('services.view')
                            <a class="btn btn-secondary" href="{{ route('services.show', $service) }}">{{ __('forms.common.show') }}</a>
                        @endcan
                        @can('services.update')
                            <a class="btn" href="{{ route('services.edit', $service) }}">{{ __('messages.edit') }}</a>
                        @endcan
                        @can('services.delete')
                            <form method="post" action="{{ route('services.destroy', $service) }}" class="form-delete-confirm" style="display:inline">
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

    <div class="muted">{{ $services->links() }}</div>
@endsection
