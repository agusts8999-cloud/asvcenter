@extends('layouts.app')

@section('title', __('messages.edit'))

@section('content')
    <h1>{{ __('messages.edit') }} — {{ __('messages.vendors') }}</h1>

    <form method="post" action="{{ route('vendors.update', $vendor) }}" class="card">
        @csrf
        @method('PUT')
        @include('vendors._form', ['vendor' => $vendor])
        <div class="row-actions" style="margin-top:12px">
            <button class="btn" type="submit">{{ __('messages.save') }}</button>
            <a class="btn btn-secondary" href="{{ route('vendors.index') }}">{{ __('messages.cancel') }}</a>
        </div>
    </form>
@endsection
