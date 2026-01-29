<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        $year = (int) ($request->query('year') ?? Carbon::now()->year);

        $rows = Transaction::select([
                DB::raw('YEAR(invoice_date) as year'),
                DB::raw('MONTH(invoice_date) as month'),
                DB::raw('SUM(total) as total'),
            ])
            ->whereYear('invoice_date', $year)
            ->groupBy(DB::raw('YEAR(invoice_date)'), DB::raw('MONTH(invoice_date)'))
            ->orderBy(DB::raw('YEAR(invoice_date)'))
            ->orderBy(DB::raw('MONTH(invoice_date)'))
            ->get();

        $totals = [];
        foreach ($rows as $row) {
            $totals[(int) $row->month] = (float) $row->total;
        }

        $months = [];
        for ($m = 1; $m <= 12; $m++) {
            $months[] = [
                'month' => $m,
                'label' => Carbon::create($year, $m, 1)->format('F'),
                'total' => $totals[$m] ?? 0,
            ];
        }

        return view('reports.sales', [
            'year' => $year,
            'months' => $months,
        ]);
    }
}
