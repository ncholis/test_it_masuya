@extends('layouts.app')

@section('title', 'Add Customer')

@section('content')
    <div class="card">
        <div class="card-body">
            <h1 class="h5 mb-3">Add Customer</h1>
            <form method="POST" action="{{ route('customers.store') }}">
                @csrf
                @include('customers._form')
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="{{ route('customers.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </form>
        </div>
    </div>
@endsection
