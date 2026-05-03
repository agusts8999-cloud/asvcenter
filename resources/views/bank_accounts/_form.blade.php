<label for="name">{{ __('forms.fields.bank_label') }}</label>
<input id="name" name="name" type="text" value="{{ old('name', $bankAccount?->name) }}" required>

<label for="bank_name">{{ __('forms.fields.bank_name') }}</label>
<input id="bank_name" name="bank_name" type="text" value="{{ old('bank_name', $bankAccount?->bank_name) }}" required>

<label for="account_number">{{ __('forms.fields.account_number') }}</label>
<input id="account_number" name="account_number" type="text" value="{{ old('account_number', $bankAccount?->account_number) }}" required>

<label for="notes">{{ __('forms.fields.notes') }}</label>
<textarea id="notes" name="notes" rows="3">{{ old('notes', $bankAccount?->notes) }}</textarea>
