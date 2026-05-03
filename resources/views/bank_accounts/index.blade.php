@extends('layouts.app')

@section('title', __('messages.bank_accounts'))

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
        <h1 style="margin:0">{{ __('messages.bank_accounts') }}</h1>
        @can('bank_accounts.create')
            <a class="btn" href="{{ route('bank-accounts.create') }}">{{ __('messages.create') }}</a>
        @endcan
    </div>

    <div class="card" style="padding:0">
        <table>
            <thead>
            <tr>
                <th>{{ __('forms.common.id') }}</th>
                <th>{{ __('forms.fields.bank_label') }}</th>
                <th>{{ __('forms.fields.bank_name') }}</th>
                <th>{{ __('forms.fields.account_number') }}</th>
                <th>{{ __('messages.actions') }}</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($bankAccounts as $ba)
                <tr>
                    <td>{{ $ba->id }}</td>
                    <td>{{ $ba->name }}</td>
                    <td>{{ $ba->bank_name }}</td>
                    <td>{{ $ba->account_number }}</td>
                    <td class="row-actions">
                        @can('bank_accounts.view')
                            <a class="btn btn-secondary" href="{{ route('bank-accounts.show', $ba) }}">{{ __('forms.common.show') }}</a>
                        @endcan
                        @can('bank_accounts.update')
                            <a class="btn" href="{{ route('bank-accounts.edit', $ba) }}">{{ __('messages.edit') }}</a>
                        @endcan
                        @can('bank_accounts.delete')
                            <form method="post" action="{{ route('bank-accounts.destroy', $ba) }}" class="form-delete-confirm" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">{{ __('messages.delete') }}</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="muted">{{ __('forms.common.none') }}</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $bankAccounts->links() }}
@endsection
