@extends('layouts.app')

@section('title', __('messages.create'))

@section('content')
    <h1>{{ __('messages.create') }} — {{ __('messages.sales') }}</h1>

    <form method="post" action="{{ route('sales.store') }}" class="card">
        @csrf
        @include('sales._form', ['sale' => null])
        <div class="row-actions" style="margin-top:12px">
            <button class="btn" type="submit">{{ __('messages.save') }}</button>
            <a class="btn btn-secondary" href="{{ route('sales.index') }}">{{ __('messages.cancel') }}</a>
        </div>
    </form>
@endsection
