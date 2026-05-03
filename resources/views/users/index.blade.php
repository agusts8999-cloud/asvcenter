@extends('layouts.app')

@section('title', __('messages.users'))

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
        <h1 style="margin:0">{{ __('messages.users') }}</h1>
        @can('users.create')
            <a class="btn" href="{{ route('users.create') }}">{{ __('messages.create') }}</a>
        @endcan
    </div>

    <div class="card" style="padding:0">
        <table>
            <thead>
            <tr>
                <th>{{ __('forms.common.id') }}</th>
                <th>{{ __('forms.table.name') }}</th>
                <th>{{ __('forms.table.email') }}</th>
                <th>{{ __('forms.table.roles') }}</th>
                <th>{{ __('messages.actions') }}</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($users as $u)
                <tr>
                    <td>{{ $u->id }}</td>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td class="muted">{{ $u->roles->pluck('name')->join(', ') }}</td>
                    <td class="row-actions">
                        @can('users.view')
                            <a class="btn btn-secondary" href="{{ route('users.show', $u) }}">{{ __('forms.common.show') }}</a>
                        @endcan
                        @can('users.update')
                            <a class="btn" href="{{ route('users.edit', $u) }}">{{ __('messages.edit') }}</a>
                        @endcan
                        @can('users.delete')
                            <form method="post" action="{{ route('users.destroy', $u) }}" class="form-delete-confirm" style="display:inline">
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

    <div class="muted">{{ $users->links() }}</div>
@endsection
