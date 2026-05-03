@extends('layouts.app')

@section('content')
    <h1>{{ __('messages.edit') }} — {{ __('messages.services') }}</h1>
    <form method="post" action="{{ route('services.update', $service) }}" class="card">
        @csrf
        @method('PUT')
        @include('services._form', ['service' => $service, 'vendors' => $vendors, 'accounts' => $accounts])
        <div class="row-actions" style="margin-top:12px">
            <button class="btn" type="submit">{{ __('messages.save') }}</button>
            <a class="btn btn-secondary" href="{{ route('services.index') }}">{{ __('messages.cancel') }}</a>
        </div>
    </form>
@endsection
