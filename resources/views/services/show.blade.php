@extends('layouts.app')

@section('content')
    <div class="row-actions" style="justify-content:space-between">
        <h1 style="margin:0">{{ $service->name }}</h1>
        <div class="row-actions">
            <a class="btn btn-secondary" href="{{ route('services.index') }}">{{ __('messages.back') }}</a>
            @can('services.update')
                <a class="btn" href="{{ route('services.edit', $service) }}">{{ __('messages.edit') }}</a>
            @endcan
        </div>
    </div>
    <div class="card">
        @if ($service->code)
            <p class="muted">{{ __('forms.fields.barcode_code') }}</p>
            <p style="display:flex;flex-wrap:wrap;gap:8px;align-items:center">
                <strong>{{ $service->code }}</strong>
                @can('services.view')
                    <a class="btn btn-secondary" href="{{ route('barcodes.print', ['service_id' => $service->id]) }}" target="_blank" rel="noopener">{{ __('barcodes.print_labels') }}</a>
                @endcan
            </p>
        @endif
        <p class="muted">{{ __('forms.show.vendor_account') }}</p>
        <p>{{ $service->vendor?->name }} / {{ $service->account?->email }}</p>
        <p class="muted">{{ __('forms.show.ip_region_os') }}</p>
        <p>{{ $service->ip_address ?? __('forms.common.none') }} / {{ $service->region ?? __('forms.common.none') }} / {{ $service->operating_system ?? __('forms.common.none') }}</p>
        <p class="muted">{{ __('forms.fields.status') }}</p>
        <p>{{ __('forms.enums.service_status.'.$service->status) }}</p>
        <p class="muted">{{ __('forms.fields.notes') }}</p>
        <p style="white-space:pre-wrap">{{ $service->notes ?? __('forms.common.none') }}</p>
    </div>

    <div class="card">
        <h2 style="margin-top:0">{{ __('forms.show.installation_tunnel_credentials') }}</h2>
        <p class="muted">{{ __('forms.fields.webpanel_installation') }}</p>
        <p style="white-space:pre-wrap">{{ $service->webpanel_installation ?? __('forms.common.none') }}</p>
        <p class="muted">{{ __('forms.fields.application_installation') }}</p>
        <p style="white-space:pre-wrap">{{ $service->application_installation ?? __('forms.common.none') }}</p>
        <p class="muted">{{ __('forms.fields.backup_by_vendor') }}</p>
        <p>{{ ($service->backup_by_vendor ?? true) ? __('forms.common.yes') : __('forms.common.no') }}</p>
        @if (! ($service->backup_by_vendor ?? true))
            <p class="muted">{{ __('forms.fields.backup') }}</p>
            @if (filled($service->backup))
                <p style="white-space:pre-wrap">{{ $service->backup }}</p>
            @else
                <p style="white-space:pre-wrap;color:#b91c1c">{{ __('forms.show.backup_missing') }}</p>
            @endif
        @endif
        <p class="muted">{{ __('forms.fields.cloudflare_tunnel') }}</p>
        <p>{{ $service->cloudflare_tunnel ? __('forms.common.yes') : __('forms.common.no') }}</p>
        <p class="muted">{{ __('forms.fields.credential_link') }}</p>
        <p>@if ($service->credential_link)<a href="{{ $service->credential_link }}" target="_blank" rel="noopener noreferrer">{{ $service->credential_link }}</a>@else{{ __('forms.common.none') }}@endif</p>
        <p class="muted">{{ __('forms.fields.credential_account') }}</p>
        <p>{{ $service->credential_account ?? __('forms.common.none') }}</p>
        <p class="muted">{{ __('forms.fields.credential_password') }}</p>
        <p>{{ $service->hasStoredCredentialPassword() ? '••••••••' : __('forms.common.none') }}</p>
    </div>
@endsection
