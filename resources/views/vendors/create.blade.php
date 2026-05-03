@extends('layouts.app')

@section('title', __('messages.create'))

@section('content')
    <h1>{{ __('messages.create') }} — {{ __('messages.vendors') }}</h1>

    <form method="post" action="{{ route('vendors.store') }}" class="card">
        @csrf
        @include('vendors._form', ['vendor' => null])
        <div class="row-actions" style="margin-top:12px">
            <button class="btn" type="submit">{{ __('messages.save') }}</button>
            <a class="btn btn-secondary" href="{{ route('vendors.index') }}">{{ __('messages.cancel') }}</a>
        </div>
    </form>
@endsection
