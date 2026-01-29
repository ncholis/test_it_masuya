@extends('layouts.app')

@section('title', 'Edit Customer')

@section('content')
    <div class="card">
        <div class="card-body">
            <h1 class="h5 mb-3">Edit Customer</h1>
            <form method="POST" action="{{ route('customers.update', $customer->id) }}">
                @csrf
                @method('PUT')
                @include('customers._form')
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('customers.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </form>
        </div>
    </div>
@endsection
