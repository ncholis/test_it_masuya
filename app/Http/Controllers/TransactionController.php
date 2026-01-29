<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transactions = Transaction::with('customer')
            ->orderByDesc('invoice_date')
            ->orderByDesc('id')
            ->paginate(10);

        return view('transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::orderBy('code')->get();
        $products = Product::orderBy('code')->get();
        $productsJson = $products->map(function ($p) {
            return [
                'id' => $p->id,
                'code' => $p->code,
                'name' => $p->name,
                'price' => $p->price,
                'stock' => $p->stock,
            ];
        })->values();

        return view('transactions.create', compact('customers', 'products', 'productsJson'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateTransaction($request);

        $transaction = DB::transaction(function () use ($validated) {
            $customer = Customer::findOrFail($validated['customer_id']);
            $invoiceDate = Carbon::parse($validated['invoice_date']);
            $invoiceNo = $this->generateInvoiceNo($invoiceDate);

            $items = $validated['items'];
            $products = Product::whereIn('id', collect($items)->pluck('product_id')->all())
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $this->assertStockAvailability($items, $products);

            $transaction = Transaction::create([
                'invoice_no' => $invoiceNo,
                'customer_id' => $customer->id,
                'customer_code' => $customer->code,
                'customer_name' => $customer->name,
                'customer_address' => $this->formatCustomerAddress($customer),
                'invoice_date' => $invoiceDate->toDateString(),
                'total' => 0,
            ]);

            $total = 0;
            foreach ($items as $item) {
                $product = $products[$item['product_id']];
                $calc = $this->calculateItem(
                    $item['price'],
                    $item['qty'],
                    $item['disc1'] ?? 0,
                    $item['disc2'] ?? 0,
                    $item['disc3'] ?? 0
                );
                $total += $calc['amount'];

                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'invoice_no' => $invoiceNo,
                    'product_id' => $product->id,
                    'product_code' => $product->code,
                    'product_name' => $product->name,
                    'qty' => $item['qty'],
                    'price' => $item['price'],
                    'disc1' => $item['disc1'] ?? 0,
                    'disc2' => $item['disc2'] ?? 0,
                    'disc3' => $item['disc3'] ?? 0,
                    'net_price' => $calc['net_price'],
                    'amount' => $calc['amount'],
                ]);

                $product->decrement('stock', $item['qty']);
            }

            $transaction->update(['total' => $total]);

            return $transaction;
        });

        return redirect()->route('transactions.show', $transaction->id)
            ->with('success', 'Transaction created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $transaction = Transaction::with(['customer', 'items'])->findOrFail($id);

        return view('transactions.show', compact('transaction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $transaction = Transaction::with('items')->findOrFail($id);
        $customers = Customer::orderBy('code')->get();
        $products = Product::orderBy('code')->get();
        $productsJson = $products->map(function ($p) {
            return [
                'id' => $p->id,
                'code' => $p->code,
                'name' => $p->name,
                'price' => $p->price,
                'stock' => $p->stock,
            ];
        })->values();

        return view('transactions.edit', compact('transaction', 'customers', 'products', 'productsJson'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $this->validateTransaction($request);

        $transaction = DB::transaction(function () use ($validated, $id) {
            $transaction = Transaction::with('items')->lockForUpdate()->findOrFail($id);
            $customer = Customer::findOrFail($validated['customer_id']);
            $invoiceDate = Carbon::parse($validated['invoice_date']);

            $items = $validated['items'];
            $products = Product::whereIn('id', collect($items)->pluck('product_id')->all())
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($transaction->items as $oldItem) {
                $oldItem->product->increment('stock', $oldItem->qty);
            }

            $this->assertStockAvailability($items, $products);

            TransactionItem::where('transaction_id', $transaction->id)->delete();

            $total = 0;
            foreach ($items as $item) {
                $product = $products[$item['product_id']];
                $calc = $this->calculateItem(
                    $item['price'],
                    $item['qty'],
                    $item['disc1'] ?? 0,
                    $item['disc2'] ?? 0,
                    $item['disc3'] ?? 0
                );
                $total += $calc['amount'];

                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'invoice_no' => $transaction->invoice_no,
                    'product_id' => $product->id,
                    'product_code' => $product->code,
                    'product_name' => $product->name,
                    'qty' => $item['qty'],
                    'price' => $item['price'],
                    'disc1' => $item['disc1'] ?? 0,
                    'disc2' => $item['disc2'] ?? 0,
                    'disc3' => $item['disc3'] ?? 0,
                    'net_price' => $calc['net_price'],
                    'amount' => $calc['amount'],
                ]);

                $product->decrement('stock', $item['qty']);
            }

            $transaction->update([
                'customer_id' => $customer->id,
                'customer_code' => $customer->code,
                'customer_name' => $customer->name,
                'customer_address' => $this->formatCustomerAddress($customer),
                'invoice_date' => $invoiceDate->toDateString(),
                'total' => $total,
            ]);

            return $transaction;
        });

        return redirect()->route('transactions.show', $transaction->id)
            ->with('success', 'Transaction updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $transaction = Transaction::with('items.product')->findOrFail($id);

        DB::transaction(function () use ($transaction) {
            foreach ($transaction->items as $item) {
                $item->product->increment('stock', $item->qty);
            }

            TransactionItem::where('transaction_id', $transaction->id)->delete();
            $transaction->delete();
        });

        return redirect()->route('transactions.index')->with('success', 'Transaction deleted.');
    }

    private function validateTransaction(Request $request): array
    {
        return $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'invoice_date' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
            'items.*.disc1' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'items.*.disc2' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'items.*.disc3' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ], [
            'items.required' => 'Transaction items are required.',
        ]);
    }

    private function assertStockAvailability(array $items, $products): void
    {
        $qtyByProduct = [];
        foreach ($items as $item) {
            $productId = $item['product_id'];
            $qtyByProduct[$productId] = ($qtyByProduct[$productId] ?? 0) + (int) $item['qty'];
        }

        foreach ($qtyByProduct as $productId => $qty) {
            $product = $products[$productId] ?? null;
            if (!$product) {
                continue;
            }
            if ($qty > $product->stock) {
                throw ValidationException::withMessages([
                    'items' => "Qty for product {$product->code} exceeds available stock.",
                ]);
            }
        }
    }

    private function calculateItem($price, $qty, $disc1, $disc2, $disc3): array
    {
        $d1 = (float) ($disc1 ?? 0);
        $d2 = (float) ($disc2 ?? 0);
        $d3 = (float) ($disc3 ?? 0);

        $net = (float) $price;
        $net *= (1 - ($d1 / 100));
        $net *= (1 - ($d2 / 100));
        $net *= (1 - ($d3 / 100));

        $netPrice = round($net, 2);
        $amount = round($netPrice * (int) $qty, 2);

        return ['net_price' => $netPrice, 'amount' => $amount];
    }

    private function generateInvoiceNo(Carbon $date): string
    {
        $prefix = 'INV/' . $date->format('ym') . '/';
        $lastInvoice = Transaction::where('invoice_no', 'like', $prefix . '%')
            ->orderByDesc('invoice_no')
            ->value('invoice_no');

        $lastNumber = 0;
        if ($lastInvoice) {
            $lastNumber = (int) substr($lastInvoice, -4);
        }

        $nextNumber = str_pad((string) ($lastNumber + 1), 4, '0', STR_PAD_LEFT);

        return $prefix . $nextNumber;
    }

    private function formatCustomerAddress(Customer $customer): string
    {
        return $customer->address_full . ', ' . $customer->subdistrict . ', ' . $customer->district
            . ', ' . $customer->city . ', ' . $customer->province . ' ' . $customer->postal_code;
    }
}
