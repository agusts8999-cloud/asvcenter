@php
    $symUsd = $currencySymbolUsd ?? '$';
    $symIdr = $currencySymbolIdr ?? 'Rp';
@endphp

@if (isset($availableIdr))
    <div class="card" style="margin-bottom:12px;padding:12px">
        <p style="margin:0" class="muted">{{ __('forms.help.pool_balance', ['symbol' => $symIdr]) }}</p>
        <p style="margin:4px 0 0;font-size:20px">{{ format_currency($availableIdr, 'IDR') }}</p>
    </div>
@endif

<label for="vendor_id">{{ __('forms.fields.vendor_id') }}</label>
<select id="vendor_id" name="vendor_id" required>
    @foreach ($vendors as $v)
        <option value="{{ $v->id }}" @selected((string) old('vendor_id', $transaction?->vendor_id) === (string) $v->id)>{{ $v->name }}</option>
    @endforeach
</select>

<label for="subscription_id">{{ __('forms.fields.subscription_id') }}</label>
<select id="subscription_id" name="subscription_id" required>
    @foreach ($subscriptions as $s)
        <option
            value="{{ $s->id }}"
            data-vendor-id="{{ $s->vendor_id }}"
            data-vendor-currency="{{ $s->vendor?->currency ?? 'USD' }}"
            @selected((string) old('subscription_id', $transaction?->subscription_id) === (string) $s->id)
        >
            {{ $s->name }} — {{ $s->vendor?->name }}
        </option>
    @endforeach
</select>

@if (isset($bankAccounts) && $bankAccounts->isNotEmpty())
    <label for="bank_account_id">{{ __('forms.fields.bank_account_id') }}</label>
    <p class="muted" style="margin:4px 0 8px;font-size:12px">{{ __('forms.help.bank_account_optional') }}</p>
    <select id="bank_account_id" name="bank_account_id">
        <option value="">{{ __('forms.common.none') }}</option>
        @foreach ($bankAccounts as $ba)
            <option value="{{ $ba->id }}" @selected((string) old('bank_account_id', $transaction?->bank_account_id) === (string) $ba->id)>
                {{ $ba->name }} — {{ $ba->bank_name }}
            </option>
        @endforeach
    </select>
@endif

<div id="tx-block-usd" style="margin-top:8px">
    <label for="amount_usd">{{ __('forms.fields.amount_vendor', ['symbol' => $symUsd]) }}</label>
    <input
        id="amount_usd"
        class="js-money-input"
        type="text"
        inputmode="decimal"
        autocomplete="off"
        name="amount_usd"
        value="{{ old('amount_usd', ($transaction && $transaction->vendor?->currency !== 'IDR') ? $transaction->amount_usd : '') }}"
    >
</div>

<div id="tx-block-idr" style="margin-top:8px;display:none">
    <label for="amount_idr_entry">{{ __('forms.fields.amount_vendor', ['symbol' => $symIdr]) }}</label>
    <input
        id="amount_idr_entry"
        class="js-money-input"
        type="text"
        inputmode="decimal"
        autocomplete="off"
        name="amount_idr_entry"
        value="{{ old('amount_idr_entry', $transaction?->vendor?->currency === 'IDR' ? $transaction->amount_idr : '') }}"
    >
</div>

<label for="exchange_rate">{{ __('forms.fields.exchange_rate_generic', ['pool' => $symIdr]) }}</label>
<p class="muted" style="margin:4px 0 8px;font-size:12px">{{ __('forms.help.exchange_manual') }}</p>
<input
    id="exchange_rate"
    class="js-money-input"
    type="text"
    inputmode="decimal"
    autocomplete="off"
    name="exchange_rate"
    value="{{ old('exchange_rate', $transaction?->exchange_rate ?? $defaultExchangeRate ?? null) }}"
    required
>

<label for="amount_idr_hint">{{ __('forms.fields.pool_deduction_preview', ['symbol' => $symIdr]) }}</label>
<p class="muted" style="margin:4px 0 8px;font-size:12px">{{ __('forms.help.amount_pool_computed') }}</p>
<input id="amount_idr_hint" type="text" value="{{ old('amount_idr') !== null && old('amount_idr') !== '' ? format_currency((string) old('amount_idr'), 'IDR') : ($transaction?->amount_idr !== null ? format_currency((string) $transaction->amount_idr, 'IDR') : '') }}" disabled aria-disabled="true">

<label for="payment_method">{{ __('forms.fields.payment_method') }}</label>
<input id="payment_method" name="payment_method" value="{{ old('payment_method', $transaction?->payment_method) }}" required>

<label for="paid_at">{{ __('forms.fields.paid_at') }} {{ __('forms.common.optional_in_parens') }}</label>
<p class="muted" style="margin:4px 0 8px;font-size:12px">{{ __('forms.help.paid_at_optional') }}</p>
<input id="paid_at" class="js-calendar-datetime" type="text" name="paid_at" value="{{ old('paid_at', $transaction?->paid_at?->format('Y-m-d H:i') ?? '') }}" autocomplete="off" readonly>

<script>
(function () {
  var sub = document.getElementById('subscription_id');
  var vendorSelect = document.getElementById('vendor_id');
  var usdBlock = document.getElementById('tx-block-usd');
  var idrBlock = document.getElementById('tx-block-idr');
  var amountUsd = document.getElementById('amount_usd');
  var amountIdrEntry = document.getElementById('amount_idr_entry');
  function sync() {
    if (!sub || !usdBlock || !idrBlock) return;
    var opt = sub.options[sub.selectedIndex];
    var cur = opt ? opt.getAttribute('data-vendor-currency') : 'USD';
    var vendorId = opt ? opt.getAttribute('data-vendor-id') : null;
    if (vendorId && vendorSelect) vendorSelect.value = vendorId;
    var usdMode = cur !== 'IDR';
    usdBlock.style.display = usdMode ? 'block' : 'none';
    idrBlock.style.display = usdMode ? 'none' : 'block';
    if (amountUsd) amountUsd.required = usdMode;
    if (amountIdrEntry) amountIdrEntry.required = !usdMode;
  }
  if (sub) {
    sub.addEventListener('change', sync);
    sync();
  }
})();
</script>
