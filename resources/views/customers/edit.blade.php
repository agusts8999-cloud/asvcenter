@extends('layouts.app')

@section('title', __('messages.edit'))

@section('content')
    <h1>{{ __('messages.edit') }} — {{ __('messages.customers') }}</h1>

    <form method="post" action="{{ route('customers.update', $customer) }}" class="card">
        @csrf
        @method('PUT')
        @include('customers._form', ['customer' => $customer])
        <div class="row-actions" style="margin-top:12px">
            <button class="btn" type="submit">{{ __('messages.save') }}</button>
            <a class="btn btn-secondary" href="{{ route('customers.index') }}">{{ __('messages.cancel') }}</a>
        </div>
    </form>
@endsection
