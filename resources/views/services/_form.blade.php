@php
    $service = $service ?? null;
    $operatingSystemOptions = $operatingSystemOptions ?? [];
    $hasCredentialPassword = $hasCredentialPassword ?? false;
    $tunnelOld = old('cloudflare_tunnel');
    if ($tunnelOld === null) {
        $tunnelYes = (bool) ($service?->cloudflare_tunnel ?? false);
    } else {
        $tunnelYes = $tunnelOld === true || $tunnelOld === 1 || $tunnelOld === '1';
    }

    $backupVendorOld = old('backup_by_vendor');
    if ($backupVendorOld === null) {
        $backupVendorYes = (bool) ($service?->backup_by_vendor ?? true);
    } else {
        $backupVendorYes = $backupVendorOld === true || $backupVendorOld === 1 || $backupVendorOld === '1';
    }
@endphp

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,320px),1fr));gap:24px 32px;width:100%;align-items:start">
    <div class="service-form-primary">
        <label for="name">{{ __('forms.fields.name') }}</label>
        <input id="name" name="name" value="{{ old('name', $service?->name) }}" required>

        @if ($service && $service->code)
            <label for="code">{{ __('forms.fields.barcode_code') }}</label>
            <input id="code" name="code" value="{{ old('code', $service->code) }}" maxlength="40">
            <p class="muted" style="margin:4px 0 0;font-size:12px">{{ __('forms.help.barcode_code') }}</p>
        @endif

        <label for="vendor_id">{{ __('forms.fields.vendor_id') }}</label>
        <select id="vendor_id" name="vendor_id" required>
            @foreach ($vendors as $v)
                <option value="{{ $v->id }}" @selected((string) old('vendor_id', $service?->vendor_id) === (string) $v->id)>{{ $v->name }}</option>
            @endforeach
        </select>

        <label for="account_id">{{ __('forms.fields.account_id') }}</label>
        <select id="account_id" name="account_id" required>
            @foreach ($accounts as $a)
                <option value="{{ $a->id }}" @selected((string) old('account_id', $service?->account_id) === (string) $a->id)>
                    {{ $a->email }} — {{ $a->vendor?->name }}
                </option>
            @endforeach
        </select>

        <label for="ip_address">{{ __('forms.fields.ip_address') }}</label>
        <input id="ip_address" name="ip_address" value="{{ old('ip_address', $service?->ip_address) }}">

        <label for="region">{{ __('forms.fields.region') }}</label>
        <input id="region" name="region" value="{{ old('region', $service?->region) }}">

        <label for="operating_system">{{ __('forms.fields.operating_system') }}</label>
        <select id="operating_system" name="operating_system">
            <option value="">{{ __('forms.common.none') }}</option>
            @foreach ($operatingSystemOptions as $os)
                <option value="{{ $os }}" @selected(old('operating_system', $service?->operating_system) === $os)>{{ $os }}</option>
            @endforeach
        </select>
        @if ($operatingSystemOptions === [])
            <p class="muted" style="margin:6px 0 0;font-size:12px">{{ __('forms.help.service_os_catalog_empty') }}</p>
        @endif

        <label for="cpu">{{ __('forms.fields.cpu') }}</label>
        <input id="cpu" name="cpu" value="{{ old('cpu', $service?->cpu) }}">

        <label for="ram">{{ __('forms.fields.ram') }}</label>
        <input id="ram" name="ram" value="{{ old('ram', $service?->ram) }}">

        <label for="storage">{{ __('forms.fields.storage') }}</label>
        <input id="storage" name="storage" value="{{ old('storage', $service?->storage) }}">

        <label for="status">{{ __('forms.fields.status') }}</label>
        <select id="status" name="status" required>
            @foreach (['active', 'inactive'] as $s)
                <option value="{{ $s }}" @selected(old('status', $service?->status ?? 'active') === $s)>{{ __('forms.enums.service_status.'.$s) }}</option>
            @endforeach
        </select>
    </div>

    <div class="service-form-management">
        <h2 style="margin:0 0 12px;font-size:16px;font-weight:600">{{ __('forms.sections.service_installation') }}</h2>

        <label for="webpanel_installation">{{ __('forms.fields.webpanel_installation') }}</label>
        <textarea id="webpanel_installation" name="webpanel_installation" rows="4" style="width:100%">{{ old('webpanel_installation', $service?->webpanel_installation) }}</textarea>

        <label for="application_installation">{{ __('forms.fields.application_installation') }}</label>
        <textarea id="application_installation" name="application_installation" rows="4" style="width:100%">{{ old('application_installation', $service?->application_installation) }}</textarea>

        <label for="cloudflare_tunnel">{{ __('forms.fields.cloudflare_tunnel') }}</label>
        <select id="cloudflare_tunnel" name="cloudflare_tunnel">
            <option value="0" @selected(! $tunnelYes)>{{ __('forms.common.no') }}</option>
            <option value="1" @selected($tunnelYes)>{{ __('forms.common.yes') }}</option>
        </select>

        <label for="backup_by_vendor">{{ __('forms.fields.backup_by_vendor') }}</label>
        <select id="backup_by_vendor" name="backup_by_vendor" aria-describedby="backup-help">
            <option value="1" @selected($backupVendorYes)>{{ __('forms.common.yes') }}</option>
            <option value="0" @selected(! $backupVendorYes)>{{ __('forms.common.no') }}</option>
        </select>
        <p id="backup-help" class="muted" style="margin:6px 0 0;font-size:12px">{{ __('forms.help.backup_by_vendor') }}</p>

        <div id="backup-detail-wrap" style="margin-top:12px{{ $backupVendorYes ? ';display:none' : '' }}">
            <label for="backup">{{ __('forms.fields.backup') }}</label>
            <textarea id="backup" name="backup" rows="3" style="width:100%;{{ $errors->has('backup') ? 'border-color:#b91c1c' : '' }}">{{ old('backup', $service?->backup) }}</textarea>
            @error('backup')
                <p style="margin:6px 0 0;font-size:12px;color:#b91c1c">{{ $message }}</p>
            @enderror
            <p id="backup-live-warning" style="margin:6px 0 0;font-size:12px;color:#b91c1c;min-height:1.2em" role="status" aria-live="polite"></p>
            <p class="muted" style="margin:6px 0 0;font-size:12px">{{ __('forms.help.backup_when_not_vendor') }}</p>
        </div>

        <label for="credential_link">{{ __('forms.fields.credential_link') }}</label>
        <input id="credential_link" name="credential_link" type="text" value="{{ old('credential_link', $service?->credential_link) }}" placeholder="https://…">

        <label for="credential_account">{{ __('forms.fields.credential_account') }}</label>
        <input id="credential_account" name="credential_account" value="{{ old('credential_account', $service?->credential_account) }}" autocomplete="off">

        <label for="credential_password">{{ __('forms.fields.credential_password') }}</label>
        <input id="credential_password" name="credential_password" type="password" autocomplete="new-password" placeholder="{{ __('forms.help.credential_password_placeholder') }}">
        @if ($hasCredentialPassword)
            <p class="muted" style="margin:4px 0 0;font-size:12px">{{ __('forms.help.credential_password_unchanged') }}</p>
        @endif
    </div>
</div>

<div style="margin-top:16px">
    <label for="notes">{{ __('forms.fields.notes') }}</label>
    <textarea id="notes" name="notes" rows="4" style="width:100%">{{ old('notes', $service?->notes) }}</textarea>
</div>

@push('scripts')
<script>
(function () {
    var sel = document.getElementById('backup_by_vendor');
    var wrap = document.getElementById('backup-detail-wrap');
    var input = document.getElementById('backup');
    var live = document.getElementById('backup-live-warning');
    if (!sel || !wrap || !input || !live) return;

    function vendorHandlesBackup() {
        return sel.value === '1';
    }

    function syncVisibility() {
        wrap.style.display = vendorHandlesBackup() ? 'none' : 'block';
        if (vendorHandlesBackup()) {
            live.textContent = '';
        } else {
            syncLiveWarning();
        }
    }

    function syncLiveWarning() {
        if (vendorHandlesBackup()) return;
        var v = (input.value || '').trim();
        live.textContent = v === '' ? @json(__('forms.help.backup_empty_red')) : '';
    }

    sel.addEventListener('change', syncVisibility);
    input.addEventListener('input', syncLiveWarning);
    input.addEventListener('blur', syncLiveWarning);
    syncVisibility();
})();
</script>
@endpush
