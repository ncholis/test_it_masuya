@extends('layouts.app')

@section('title', 'Create Transaction')

@section('content')
    <div class="card">
        <div class="card-body">
            <h1 class="h5 mb-3">Create Transaction</h1>
            <form method="POST" action="{{ route('transactions.store') }}">
                @csrf
                @php
                    $items = old('items', []);
                @endphp
                @include('transactions._form', ['items' => $items])
                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </form>
        </div>
    </div>
@endsection
