@extends('layouts.app')

@section('title', 'Monthly Sales Report')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Monthly Sales Report</h1>
        <form method="GET" action="{{ route('reports.sales') }}" class="d-flex gap-2">
            <input type="number" name="year" class="form-control" style="max-width: 120px" value="{{ $year }}">
            <button type="submit" class="btn btn-outline-primary">Filter</button>
        </form>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Month</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($months as $row)
                        <tr>
                            <td>{{ $row['label'] }}</td>
                            <td class="text-end">{{ number_format($row['total'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
