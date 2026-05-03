@extends('layouts.app')

@section('title', __('messages.accounts'))

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
        <h1 style="margin:0">{{ __('messages.accounts') }}</h1>
        @can('accounts.create')
            <a class="btn" href="{{ route('accounts.create') }}">{{ __('messages.create') }}</a>
        @endcan
    </div>

    <div class="card" style="padding:0">
        <table>
            <thead>
            <tr>
                <th>{{ __('forms.common.id') }}</th>
                <th>{{ __('forms.table.vendor') }}</th>
                <th>{{ __('forms.table.email') }}</th>
                <th>{{ __('forms.table.username') }}</th>
                <th>{{ __('messages.actions') }}</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($accounts as $account)
                <tr>
                    <td>{{ $account->id }}</td>
                    <td>{{ $account->vendor?->name }}</td>
                    <td>{{ $account->email }}</td>
                    <td>{{ $account->username }}</td>
                    <td class="row-actions">
                        @can('accounts.view')
                            <a class="btn btn-secondary" href="{{ route('accounts.show', $account) }}">{{ __('forms.common.show') }}</a>
                        @endcan
                        @can('accounts.update')
                            <a class="btn" href="{{ route('accounts.edit', $account) }}">{{ __('messages.edit') }}</a>
                        @endcan
                        @can('accounts.delete')
                            <form method="post" action="{{ route('accounts.destroy', $account) }}" class="form-delete-confirm" style="display:inline">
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

    <div class="muted">{{ $accounts->links() }}</div>
@endsection
