@extends('layouts.app')

@section('title', __('messages.subscriptions'))

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
        <h1 style="margin:0">{{ __('messages.subscriptions') }}</h1>
        @can('subscriptions.create')
            <a class="btn" href="{{ route('subscriptions.create') }}">{{ __('messages.create') }}</a>
        @endcan
    </div>

    <div class="card" style="padding:0">
        <table>
            <thead>
            <tr>
                <th>{{ __('forms.common.id') }}</th>
                <th>{{ __('forms.table.name') }}</th>
                <th>{{ __('forms.table.vendor') }}</th>
                <th>{{ __('forms.table.cycle') }}</th>
                <th>{{ __('forms.table.next_due_date') }}</th>
                <th>{{ __('forms.table.flags') }}</th>
                <th>{{ __('messages.actions') }}</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($subscriptions as $sub)
                <tr>
                    <td>{{ $sub->id }}</td>
                    <td>{{ $sub->name }}</td>
                    <td>{{ $sub->vendor?->name }}</td>
                    <td>{{ __('forms.enums.billing_cycle.'.$sub->billing_cycle) }}</td>
                    <td>{{ $sub->next_due_date?->toDateString() }}</td>
                    <td class="muted">
                        @if($sub->reminder_due_7) 7 @endif
                        @if($sub->reminder_due_3) 3 @endif
                        @if($sub->reminder_due_1) 1 @endif
                    </td>
                    <td class="row-actions">
                        @can('subscriptions.view')
                            <a class="btn btn-secondary" href="{{ route('subscriptions.show', $sub) }}">{{ __('forms.common.show') }}</a>
                        @endcan
                        @can('subscriptions.update')
                            <a class="btn" href="{{ route('subscriptions.edit', $sub) }}">{{ __('messages.edit') }}</a>
                        @endcan
                        @can('subscriptions.delete')
                            <form method="post" action="{{ route('subscriptions.destroy', $sub) }}" class="form-delete-confirm" style="display:inline">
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

    <div class="muted">{{ $subscriptions->links() }}</div>
@endsection
