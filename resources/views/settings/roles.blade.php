@extends('layouts.app')

@section('title', __('settings.tabs.roles'))

@section('content')
    @include('settings._tabs')
    <h1>{{ __('settings.roles.title') }}</h1>

    <div class="card">
        <table>
            <thead>
            <tr>
                <th>{{ __('settings.roles.name') }}</th>
                <th>{{ __('settings.roles.permissions_count') }}</th>
                <th>{{ __('settings.roles.actions') }}</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($roles as $role)
                <tr>
                    <td>{{ $role->name }}</td>
                    <td>{{ $role->permissions_count }}</td>
                    <td><a href="{{ route('settings.roles.edit', $role) }}">{{ __('settings.roles.edit') }}</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
