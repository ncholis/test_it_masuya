<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {
            $products = [
                ['code' => 'P001', 'name' => 'Keyboard Mechanical', 'price' => 650000, 'stock' => 50],
                ['code' => 'P002', 'name' => 'Mouse Wireless', 'price' => 250000, 'stock' => 100],
                ['code' => 'P003', 'name' => 'Monitor 24 Inch', 'price' => 1800000, 'stock' => 30],
                ['code' => 'P004', 'name' => 'Headset Gaming', 'price' => 450000, 'stock' => 60],
            ];

            foreach ($products as $data) {
                Product::updateOrCreate(['code' => $data['code']], $data);
            }

            $customers = [
                [
                    'code' => 'C001',
                    'name' => 'PT Maju Jaya',
                    'address_full' => 'Jl. Merdeka No. 10',
                    'province' => 'Jawa Barat',
                    'city' => 'Bandung',
                    'district' => 'Coblong',
                    'subdistrict' => 'Dago',
                    'postal_code' => '40135',
                ],
                [
                    'code' => 'C002',
                    'name' => 'CV Sinar Terang',
                    'address_full' => 'Jl. Sudirman No. 88',
                    'province' => 'DKI Jakarta',
                    'city' => 'Jakarta',
                    'district' => 'Tanah Abang',
                    'subdistrict' => 'Bendungan Hilir',
                    'postal_code' => '10210',
                ],
            ];

            foreach ($customers as $data) {
                Customer::updateOrCreate(['code' => $data['code']], $data);
            }

            $customer = Customer::where('code', 'C001')->first();
            $product1 = Product::where('code', 'P001')->first();
            $product2 = Product::where('code', 'P002')->first();

            if ($customer && $product1 && $product2) {
                $invoiceDate = Carbon::now()->startOfMonth()->addDays(2);
                $invoiceNo = $this->generateInvoiceNo($invoiceDate);

                $transaction = Transaction::create([
                    'invoice_no' => $invoiceNo,
                    'customer_id' => $customer->id,
                    'customer_code' => $customer->code,
                    'customer_name' => $customer->name,
                    'customer_address' => $this->formatCustomerAddress($customer),
                    'invoice_date' => $invoiceDate->toDateString(),
                    'total' => 0,
                ]);

                $items = [
                    ['product' => $product1, 'qty' => 2, 'price' => $product1->price, 'disc1' => 5, 'disc2' => 0, 'disc3' => 0],
                    ['product' => $product2, 'qty' => 3, 'price' => $product2->price, 'disc1' => 0, 'disc2' => 0, 'disc3' => 0],
                ];

                $total = 0;
                foreach ($items as $item) {
                    $calc = $this->calculateItem($item['price'], $item['qty'], $item['disc1'], $item['disc2'], $item['disc3']);
                    $total += $calc['amount'];

                    TransactionItem::create([
                        'transaction_id' => $transaction->id,
                        'invoice_no' => $transaction->invoice_no,
                        'product_id' => $item['product']->id,
                        'product_code' => $item['product']->code,
                        'product_name' => $item['product']->name,
                        'qty' => $item['qty'],
                        'price' => $item['price'],
                        'disc1' => $item['disc1'],
                        'disc2' => $item['disc2'],
                        'disc3' => $item['disc3'],
                        'net_price' => $calc['net_price'],
                        'amount' => $calc['amount'],
                    ]);

                    $item['product']->decrement('stock', $item['qty']);
                }

                $transaction->update(['total' => $total]);
            }
        });
    }

    private function calculateItem($price, $qty, $disc1, $disc2, $disc3): array
    {
        $net = (float) $price;
        $net *= (1 - ($disc1 / 100));
        $net *= (1 - ($disc2 / 100));
        $net *= (1 - ($disc3 / 100));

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
