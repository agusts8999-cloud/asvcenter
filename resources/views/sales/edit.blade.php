@extends('layouts.app')

@section('title', __('messages.edit'))

@section('content')
    <h1>{{ __('messages.edit') }} — {{ __('messages.sales') }}</h1>

    <form method="post" action="{{ route('sales.update', $sale) }}" class="card">
        @csrf
        @method('PUT')
        @include('sales._form', ['sale' => $sale])
        <div class="row-actions" style="margin-top:12px">
            <button class="btn" type="submit">{{ __('messages.save') }}</button>
            <a class="btn btn-secondary" href="{{ route('sales.index') }}">{{ __('messages.cancel') }}</a>
        </div>
    </form>
@endsection
