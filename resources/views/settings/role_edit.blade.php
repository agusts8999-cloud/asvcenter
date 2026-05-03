@extends('layouts.app')

@section('title', __('settings.role_edit.title', ['role' => $role->name]))

@section('content')
    @include('settings._tabs')
    <h1>{{ __('settings.role_edit.title', ['role' => $role->name]) }}</h1>

    <div class="card">
        <form method="post" action="{{ route('settings.roles.update', $role) }}">
            @csrf
            @method('PUT')

            <div
                class="role-permissions-grid"
                style="
                    display: grid;
                    grid-template-columns: repeat(auto-fill, minmax(min(100%, 280px), 1fr));
                    gap: 10px 28px;
                    align-items: start;
                "
            >
                @foreach ($permissions as $perm)
                    <label
                        style="
                            display: flex;
                            gap: 10px;
                            align-items: flex-start;
                            margin: 0;
                            cursor: pointer;
                            padding: 8px 10px;
                            border-radius: 8px;
                            border: 1px solid #334155;
                            background: rgba(15, 23, 42, 0.35);
                        "
                    >
                        <input
                            type="checkbox"
                            name="permissions[]"
                            value="{{ $perm->name }}"
                            class="form-checkbox-input"
                            style="width: 18px; max-width: 18px; min-width: 18px; height: 18px; margin-top: 2px; flex-shrink: 0; accent-color: #0ea5e9"
                            @checked(in_array($perm->name, old('permissions', $assigned), true))
                        >
                        <code style="font-size: 12px; line-height: 1.45; word-break: break-word; color: #e2e8f0; white-space: pre-wrap">{{ $perm->name }}</code>
                    </label>
                @endforeach
            </div>

            <div style="margin-top: 20px" class="row-actions">
                <button class="btn" type="submit">{{ __('settings.role_edit.save') }}</button>
                <a href="{{ route('settings.roles') }}" class="btn btn-secondary">{{ __('settings.role_edit.back') }}</a>
            </div>
        </form>
    </div>
@endsection

@push('styles')
    <style>
        body.gui-theme-light .role-permissions-grid label {
            border-color: #e2e8f0 !important;
            background: #f8fafc !important;
        }
        body.gui-theme-light .role-permissions-grid code {
            color: #0f172a !important;
        }
    </style>
@endpush
