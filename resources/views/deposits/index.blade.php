@extends('layouts.app')

@section('title', __('messages.deposits'))

@section('content')
    <h1>{{ __('messages.deposits') }}</h1>

    <div class="card">
        <h2 style="margin-top:0">{{ __('deposits.summary', ['symbol' => $currencySymbolIdr]) }}</h2>
        <p class="muted" style="margin:4px 0">{{ __('deposits.total_deposited_idr', ['symbol' => $currencySymbolIdr]) }}</p>
        <p style="font-size:20px;margin:0">{{ format_currency($totalDepositedIdr, 'IDR') }}</p>
        <p class="muted" style="margin:12px 0 4px">{{ __('deposits.total_spent_idr', ['symbol' => $currencySymbolIdr]) }}</p>
        <p style="font-size:20px;margin:0">{{ format_currency($totalSpentIdr, 'IDR') }}</p>
        <p class="muted" style="margin:12px 0 4px">{{ __('deposits.pool_available_idr', ['symbol' => $currencySymbolIdr]) }}</p>
        <p style="font-size:22px;margin:0">{{ format_currency($availableIdr, 'IDR') }}</p>
    </div>

    @can('fx_rate.update')
        <div class="card">
            <h2 style="margin-top:0">{{ __('deposits.fx_rate_title') }}</h2>
            <p class="muted">{{ __('deposits.fx_rate_current') }}: <strong>{{ $currentRate ?? '—' }}</strong> ({{ __('deposits.fx_rate_unit') }})</p>
            <form method="post" action="{{ route('deposits.fx-rate.update') }}" style="margin-top:12px">
                @csrf
                <label for="idr_per_usd">{{ __('deposits.fx_rate_new') }}</label>
                <input id="idr_per_usd" name="idr_per_usd" type="number" step="0.01" min="0.01" value="{{ old('idr_per_usd', $currentRate) }}" required>
                <div style="margin-top:12px">
                    <button type="submit" class="btn">{{ __('deposits.fx_rate_save') }}</button>
                </div>
            </form>
        </div>
    @else
        <div class="card">
            <p class="muted">{{ __('deposits.fx_rate_current') }}: <strong>{{ $currentRate ?? '—' }}</strong></p>
        </div>
    @endcan

    @can('deposits.create')
        <div class="card">
            <h2 style="margin-top:0">{{ __('deposits.add_entry', ['symbol' => $currencySymbolIdr]) }}</h2>
            @if ($bankAccounts->isEmpty())
                <p class="muted">{{ __('deposits.need_bank_account') }}</p>
                @can('bank_accounts.create')
                    <p><a class="btn" href="{{ route('bank-accounts.create') }}">{{ __('messages.create') }} — {{ __('messages.bank_accounts') }}</a></p>
                @endcan
            @elseif ($currentRate === null)
                <p class="muted">{{ __('deposits.fx_rate_required') }}</p>
            @else
                <p class="muted">{{ __('deposits.fx_rate_used_for_conversion', ['rate' => $currentRate]) }}</p>
            @endif
            @if ($bankAccounts->isNotEmpty() && $currentRate !== null)
                <form method="post" action="{{ route('deposits.store') }}">
                    @csrf
                    <label for="bank_account_id">{{ __('deposits.bank_account_source') }}</label>
                    <p class="muted" style="margin:4px 0 8px;font-size:12px">{{ __('deposits.bank_select_help') }}</p>
                    <select id="bank_account_id" name="bank_account_id" required>
                        <option value="" disabled @selected(! old('bank_account_id'))>{{ __('deposits.select_bank_placeholder') }}</option>
                        @foreach ($bankAccounts as $ba)
                            <option value="{{ $ba->id }}" @selected((string) old('bank_account_id') === (string) $ba->id)>
                                {{ $ba->name }} — {{ $ba->bank_name }} — {{ $ba->account_number }}
                            </option>
                        @endforeach
                    </select>
                    @can('bank_accounts.view')
                        <p style="margin-top:8px"><a href="{{ route('bank-accounts.index') }}">{{ __('deposits.manage_bank_accounts') }}</a></p>
                    @endcan

                    <label for="amount_idr">{{ __('deposits.amount_idr', ['symbol' => $currencySymbolIdr]) }}</label>
                    <input id="amount_idr" class="js-money-input" name="amount_idr" type="text" inputmode="decimal" autocomplete="off" value="{{ old('amount_idr') }}" required>

                    <label for="deposited_at">{{ __('deposits.deposited_at') }}</label>
                    <input id="deposited_at" class="js-calendar-datetime" name="deposited_at" type="text" value="{{ old('deposited_at', now()->format('Y-m-d H:i')) }}" autocomplete="off" readonly>

                    <label for="notes">{{ __('forms.fields.notes') }}</label>
                    <textarea id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>

                    <div style="margin-top:12px">
                        <button type="submit" class="btn">{{ __('messages.save') }}</button>
                    </div>
                </form>
            @endif
        </div>
    @endcan

    <div class="card" style="padding:0">
        <h2 style="padding:16px;margin:0">{{ __('deposits.entries_title') }}</h2>
        <div class="table-responsive">
        <table>
            <thead>
            <tr>
                <th>{{ __('forms.common.id') }}</th>
                <th>{{ __('forms.fields.bank_account_id') }}</th>
                <th>{{ __('forms.table.amount_pool') }}</th>
                <th>{{ __('forms.table.rate') }}</th>
                <th>{{ __('forms.table.amount_reference') }}</th>
                <th>{{ __('deposits.deposited_at') }}</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($entries as $e)
                <tr>
                    <td>{{ $e->id }}</td>
                    <td>{{ $e->bankAccount?->name }} — {{ $e->bankAccount?->bank_name }} — {{ $e->bankAccount?->account_number }}</td>
                    <td>{{ format_currency((string) $e->amount_idr, 'IDR') }}</td>
                    <td>{{ format_decimal_display((string) $e->idr_per_usd, 2) }}</td>
                    <td>{{ format_currency((string) $e->amount_usd, 'USD') }}</td>
                    <td>{{ $e->deposited_at?->format('Y-m-d H:i') }}</td>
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

    {{ $entries->links() }}
@endsection
