@extends('layouts.app')

@section('title', __('settings.catalog.title'))

@section('content')
    @include('settings._tabs')
    <h1>{{ __('settings.catalog.title') }}</h1>

    <div class="card">
        <p class="muted" style="margin:0 0 16px;font-size:13px">{{ __('settings.catalog.intro') }}</p>
        <form method="post" action="{{ route('settings.catalog.update') }}">
            @csrf
            <label for="vendor_types">{{ __('settings.catalog.vendor_types') }}</label>
            <p class="muted" style="margin:0 0 8px;font-size:12px">{{ __('settings.catalog.vendor_types_help') }}</p>
            <textarea id="vendor_types" name="vendor_types" rows="8" style="width:100%;font-family:monospace" placeholder="{{ __('settings.catalog.vendor_types_placeholder') }}">{{ old('vendor_types', $vendorTypesText) }}</textarea>

            <label for="service_operating_systems" style="margin-top:16px;display:block">{{ __('settings.catalog.service_os') }}</label>
            <p class="muted" style="margin:0 0 8px;font-size:12px">{{ __('settings.catalog.service_os_help') }}</p>
            <textarea id="service_operating_systems" name="service_operating_systems" rows="8" style="width:100%;font-family:monospace" placeholder="{{ __('settings.catalog.service_os_placeholder') }}">{{ old('service_operating_systems', $serviceOperatingSystemsText) }}</textarea>

            <div style="margin-top:16px">
                <button class="btn" type="submit">{{ __('settings.catalog.save') }}</button>
            </div>
        </form>
    </div>
@endsection
