@php
    $transaction = $transaction ?? null;
@endphp

<div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label">Customer</label>
        <select name="customer_id" class="form-select" required>
            <option value="">-- Select Customer --</option>
            @foreach ($customers as $customer)
                <option value="{{ $customer->id }}" @selected(old('customer_id', $transaction?->customer_id ?? '') == $customer->id)>
                    {{ $customer->code }} - {{ $customer->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Invoice Date</label>
        <input type="date" name="invoice_date" class="form-control" value="{{ old('invoice_date', $transaction?->invoice_date?->format('Y-m-d') ?? date('Y-m-d')) }}" required>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-2">
    <h2 class="h6 mb-0">Items</h2>
    <button type="button" class="btn btn-sm btn-outline-primary" id="add-row">Add Item</button>
</div>

<div class="table-responsive">
    <table class="table table-bordered align-middle" id="items-table">
        <thead class="table-light">
            <tr>
                <th style="min-width: 220px;">Product</th>
                <th class="text-end">Stock</th>
                <th class="text-end">Price</th>
                <th class="text-end">Qty</th>
                <th class="text-end">Disc 1 %</th>
                <th class="text-end">Disc 2 %</th>
                <th class="text-end">Disc 3 %</th>
                <th class="text-end">Net Price</th>
                <th class="text-end">Amount</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @php
                $items = $items ?? [];
                $items = count($items) ? $items : [ [] ];
            @endphp
            @foreach ($items as $index => $item)
                <tr data-index="{{ $index }}">
                    <td>
                        <select name="items[{{ $index }}][product_id]" class="form-select product-select" required>
                            <option value="">-- Select Product --</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}"
                                    @selected((string) ($item['product_id'] ?? '') === (string) $product->id)>
                                    {{ $product->code }} - {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                    </td>
                    <td class="text-end">
                        <input type="text" class="form-control text-end stock-view" value="" readonly>
                    </td>
                    <td>
                        <input type="number" step="0.01" name="items[{{ $index }}][price]" class="form-control text-end price-input" value="{{ $item['price'] ?? '' }}" required>
                    </td>
                    <td>
                        <input type="number" name="items[{{ $index }}][qty]" class="form-control text-end qty-input" value="{{ $item['qty'] ?? '' }}" required>
                    </td>
                    <td>
                        <input type="number" step="0.01" name="items[{{ $index }}][disc1]" class="form-control text-end disc-input" value="{{ $item['disc1'] ?? 0 }}">
                    </td>
                    <td>
                        <input type="number" step="0.01" name="items[{{ $index }}][disc2]" class="form-control text-end disc-input" value="{{ $item['disc2'] ?? 0 }}">
                    </td>
                    <td>
                        <input type="number" step="0.01" name="items[{{ $index }}][disc3]" class="form-control text-end disc-input" value="{{ $item['disc3'] ?? 0 }}">
                    </td>
                    <td>
                        <input type="text" class="form-control text-end net-price" value="" readonly>
                    </td>
                    <td>
                        <input type="text" class="form-control text-end amount" value="" readonly>
                    </td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-row">Remove</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<template id="row-template">
    <tr data-index="__INDEX__">
        <td>
            <select name="items[__INDEX__][product_id]" class="form-select product-select" required>
                <option value="">-- Select Product --</option>
                @foreach ($products as $product)
                    <option value="{{ $product->id }}">{{ $product->code }} - {{ $product->name }}</option>
                @endforeach
            </select>
        </td>
        <td class="text-end">
            <input type="text" class="form-control text-end stock-view" value="" readonly>
        </td>
        <td>
            <input type="number" step="0.01" name="items[__INDEX__][price]" class="form-control text-end price-input" value="" required>
        </td>
        <td>
            <input type="number" name="items[__INDEX__][qty]" class="form-control text-end qty-input" value="" required>
        </td>
        <td>
            <input type="number" step="0.01" name="items[__INDEX__][disc1]" class="form-control text-end disc-input" value="0">
        </td>
        <td>
            <input type="number" step="0.01" name="items[__INDEX__][disc2]" class="form-control text-end disc-input" value="0">
        </td>
        <td>
            <input type="number" step="0.01" name="items[__INDEX__][disc3]" class="form-control text-end disc-input" value="0">
        </td>
        <td>
            <input type="text" class="form-control text-end net-price" value="" readonly>
        </td>
        <td>
            <input type="text" class="form-control text-end amount" value="" readonly>
        </td>
        <td class="text-end">
            <button type="button" class="btn btn-sm btn-outline-danger remove-row">Remove</button>
        </td>
    </tr>
</template>

@push('scripts')
<script>
    const products = @json($productsJson);

    function findProduct(id) {
        return products.find(p => String(p.id) === String(id));
    }

    function recalcRow(row) {
        const price = parseFloat(row.querySelector('.price-input').value || 0);
        const qty = parseInt(row.querySelector('.qty-input').value || 0, 10);
        const d1 = parseFloat(row.querySelector('input[name*="[disc1]"]').value || 0);
        const d2 = parseFloat(row.querySelector('input[name*="[disc2]"]').value || 0);
        const d3 = parseFloat(row.querySelector('input[name*="[disc3]"]').value || 0);

        let net = price;
        net *= (1 - d1 / 100);
        net *= (1 - d2 / 100);
        net *= (1 - d3 / 100);

        const netPrice = Math.round(net * 100) / 100;
        const amount = Math.round(netPrice * qty * 100) / 100;

        row.querySelector('.net-price').value = netPrice.toFixed(2);
        row.querySelector('.amount').value = amount.toFixed(2);
    }

    function syncProduct(row) {
        const productId = row.querySelector('.product-select').value;
        const product = findProduct(productId);
        const stockView = row.querySelector('.stock-view');
        const priceInput = row.querySelector('.price-input');
        const qtyInput = row.querySelector('.qty-input');

        if (product) {
            stockView.value = product.stock;
            if (!priceInput.value) {
                priceInput.value = product.price;
            }
            qtyInput.max = product.stock;
        } else {
            stockView.value = '';
            qtyInput.removeAttribute('max');
        }
        recalcRow(row);
    }

    function attachRowEvents(row) {
        row.querySelector('.product-select').addEventListener('change', () => syncProduct(row));
        row.querySelector('.price-input').addEventListener('input', () => recalcRow(row));
        row.querySelector('.qty-input').addEventListener('input', () => recalcRow(row));
        row.querySelectorAll('.disc-input').forEach(input => {
            input.addEventListener('input', () => recalcRow(row));
        });
        row.querySelector('.remove-row').addEventListener('click', () => {
            const body = document.querySelector('#items-table tbody');
            if (body.querySelectorAll('tr').length > 1) {
                row.remove();
            }
        });
        syncProduct(row);
    }

    document.querySelectorAll('#items-table tbody tr').forEach(row => attachRowEvents(row));

    document.getElementById('add-row').addEventListener('click', () => {
        const template = document.getElementById('row-template').innerHTML;
        const body = document.querySelector('#items-table tbody');
        const nextIndex = body.querySelectorAll('tr').length;
        const html = template.replaceAll('__INDEX__', nextIndex);
        const wrapper = document.createElement('tbody');
        wrapper.innerHTML = html.trim();
        const newRow = wrapper.firstElementChild;
        body.appendChild(newRow);
        attachRowEvents(newRow);
    });
</script>
@endpush
