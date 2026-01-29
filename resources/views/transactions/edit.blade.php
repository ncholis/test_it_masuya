@extends('layouts.app')

@section('title', 'Edit Transaction')

@section('content')
    <div class="card">
        <div class="card-body">
            <h1 class="h5 mb-3">Edit Transaction</h1>
            <form method="POST" action="{{ route('transactions.update', $transaction->id) }}">
                @csrf
                @method('PUT')
                @php
                    $items = old('items', $transaction->items->map(function ($item) {
                        return [
                            'product_id' => $item->product_id,
                            'qty' => $item->qty,
                            'price' => $item->price,
                            'disc1' => $item->disc1,
                            'disc2' => $item->disc2,
                            'disc3' => $item->disc3,
                        ];
                    })->toArray());
                @endphp
                @include('transactions._form', ['items' => $items, 'transaction' => $transaction])
                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('transactions.show', $transaction->id) }}" class="btn btn-secondary">Back</a>
                </div>
            </form>
        </div>
    </div>
@endsection
