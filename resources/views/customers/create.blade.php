@extends('layouts.app')

@section('title', __('messages.create'))

@section('content')
    <h1>{{ __('messages.create') }} — {{ __('messages.customers') }}</h1>

    <form method="post" action="{{ route('customers.store') }}" class="card">
        @csrf
        @include('customers._form', ['customer' => null])
        <div class="row-actions" style="margin-top:12px">
            <button class="btn" type="submit">{{ __('messages.save') }}</button>
            <a class="btn btn-secondary" href="{{ route('customers.index') }}">{{ __('messages.cancel') }}</a>
        </div>
    </form>
@endsection
