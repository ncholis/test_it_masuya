@extends('layouts.app')

@section('title', 'Transaction Details')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Transaction {{ $transaction->invoice_no }}</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('transactions.edit', $transaction->id) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-1"><strong>Customer Code:</strong> {{ $transaction->customer_code }}</p>
                    <p class="mb-1"><strong>Customer Name:</strong> {{ $transaction->customer_name }}</p>
                    <p class="mb-0"><strong>Customer Address:</strong> {{ $transaction->customer_address }}</p>
                </div>
                <div class="col-md-6">
                    <p class="mb-1"><strong>Invoice Date:</strong> {{ $transaction->invoice_date->format('Y-m-d') }}</p>
                    <p class="mb-0"><strong>Total:</strong> {{ number_format($transaction->total, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Product Code</th>
                        <th>Product Name</th>
                        <th class="text-end">Qty</th>
                        <th class="text-end">Price</th>
                        <th class="text-end">Disc 1</th>
                        <th class="text-end">Disc 2</th>
                        <th class="text-end">Disc 3</th>
                        <th class="text-end">Net Price</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaction->items as $item)
                        <tr>
                            <td>{{ $item->product_code }}</td>
                            <td>{{ $item->product_name }}</td>
                            <td class="text-end">{{ $item->qty }}</td>
                            <td class="text-end">{{ number_format($item->price, 2) }}</td>
                            <td class="text-end">{{ number_format($item->disc1, 2) }}</td>
                            <td class="text-end">{{ number_format($item->disc2, 2) }}</td>
                            <td class="text-end">{{ number_format($item->disc3, 2) }}</td>
                            <td class="text-end">{{ number_format($item->net_price, 2) }}</td>
                            <td class="text-end">{{ number_format($item->amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
