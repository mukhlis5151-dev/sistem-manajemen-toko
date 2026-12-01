<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penjualan</title>

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 30px;
            font-family: 'Roboto', sans-serif;
            background: #F1F5F9;
            color: #1E293B;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        .header {
            background: #172554;
            color: white;
            padding: 25px 30px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            font-size: 32px;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .form-group { margin-bottom: 22px; }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 17px;
            font-weight: 700;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            font-family: inherit;
            font-size: 16px;
            color: #1E293B;
            background: white;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #172554;
        }

        .section-title {
            font-size: 22px;
            margin: 30px 0 20px;
            color: #172554;
        }

        .product-row, .customer-new {
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            background: #F8FAFC;
        }

        .product-row .form-group:last-child {
            margin-bottom: 0;
        }

        .stock-info {
            display: block;
            margin-top: 7px;
            color: #475569;
            font-size: 14px;
        }

        .error-container {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #991B1B;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 22px;
        }

        .error-container strong {
            display: block;
            margin-bottom: 8px;
        }

        .error-container ul {
            margin: 0;
            padding-left: 22px;
        }

        .add-button, .submit-button {
            border: none;
            border-radius: 7px;
            padding: 12px 20px;
            font-family: inherit;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
        }

        .add-button {
            background: #334155;
            color: white;
            margin-bottom: 20px;
        }

        .add-button:hover { background: #475569; }

        .submit-button {
            display: block;
            width: 100%;
            background: #172554;
            color: white;
        }

        .submit-button:hover { background: #1E3A8A; }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #2563EB;
            font-size: 24px;
            font-weight: 700;
            text-decoration: none;
        }

        .back-link:hover {
            color: #1E40AF;
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            body { padding: 15px; }
            .form-container { padding: 20px; }
            .header h1 { font-size: 26px; }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <h1>Tambah Penjualan</h1>
    </div>

    <div class="form-container">

        @if ($errors->any())
            <div class="error-container">
                <strong>Terjadi kesalahan. Silakan periksa kembali:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/sales" method="POST">
            @csrf

            <div class="form-group">
                <label>Jenis Pelanggan:</label>
                <select name="customer_type" id="customer_type"
                    onchange="toggleCustomerType(this)" required>
                    <option value="existing"
                        {{ old('customer_type', 'existing') === 'existing' ? 'selected' : '' }}>
                        Pilih Pelanggan yang Sudah Ada
                    </option>
                    <option value="new"
                        {{ old('customer_type') === 'new' ? 'selected' : '' }}>
                        Tambah Pelanggan Baru
                    </option>
                </select>
            </div>

            <div id="existing-customer">
                <div class="form-group">
                    <label>Pelanggan:</label>
                    <select name="customer_id" id="customer_id">
                        <option value="">Pilih Pelanggan</option>

                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}"
                                {{ (string) old('customer_id') === (string) $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div id="new-customer" class="customer-new" style="display: none;">

                <div class="form-group">
                    <label>Nama Pelanggan:</label>
                    <input type="text" name="customer_name"
                        value="{{ old('customer_name') }}" disabled>
                </div>

                <div class="form-group">
                    <label>Nomor Telepon:</label>
                    <input type="text" name="customer_phone"
                        value="{{ old('customer_phone') }}" disabled>
                </div>

                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="customer_email"
                        value="{{ old('customer_email') }}" disabled>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label>Alamat:</label>
                    <textarea name="customer_address" disabled>{{ old('customer_address') }}</textarea>
                </div>

            </div>

            <div class="form-group">
                <label>Tanggal Penjualan:</label>
                <input type="date" name="sale_date"
                    value="{{ old('sale_date', date('Y-m-d')) }}" required>
            </div>

            <h3 class="section-title">Detail Produk</h3>

            <div id="product-rows"
                data-old-items="{{ json_encode(old('items', [])) }}">
            </div>

            <button type="button" class="add-button" onclick="addProductRow()">
                + Tambah Produk Lain
            </button>

            <button type="submit" class="submit-button">
                Simpan Penjualan
            </button>

            <script>
                function toggleCustomerType(select) {
                    const isNew = select.value === 'new';

                    const existing = document.getElementById('existing-customer');
                    const newCustomer = document.getElementById('new-customer');

                    existing.style.display = isNew ? 'none' : 'block';
                    newCustomer.style.display = isNew ? 'block' : 'none';

                    existing.querySelectorAll('input, select, textarea')
                        .forEach(field => {
                            field.disabled = isNew;
                            field.required = !isNew && field.name === 'customer_id';
                        });

                    newCustomer.querySelectorAll('input, select, textarea')
                        .forEach(field => {
                            field.disabled = !isNew;
                            field.required = isNew && field.name === 'customer_name';
                        });
                }

                function updateStockLimit(select, clampValue = true) {
                    const row = select.closest('.product-row');
                    const quantity = row.querySelector('input[name*="[quantity]"]');
                    const info = row.querySelector('.stock-info');
                    const option = select.options[select.selectedIndex];

                    if (!option || !option.dataset.stock) {
                        quantity.removeAttribute('max');
                        info.textContent = '';
                        return;
                    }

                    const stock = Number(option.dataset.stock);
                    quantity.max = stock;
                    info.textContent = 'Stok tersedia: ' + stock;

                    if (clampValue && quantity.value !== '' &&
                        Number(quantity.value) > stock) {
                        quantity.value = stock;
                    }

                    if (!clampValue && quantity.value !== '' &&
                        Number(quantity.value) > stock) {
                        info.textContent = 'Stok tersedia: ' + stock +
                            '. Jumlah sebelumnya melebihi stok saat ini.';
                    }
                }

                function checkStock(input) {
                    if (input.value === '') return;

                    const max = Number(input.max);

                    if (input.max !== '' && Number(input.value) > max) {
                        input.value = max;
                    }
                }

                const oldItems = JSON.parse(
                    document.getElementById('product-rows').dataset.oldItems || '{}'
                );

                function addProductRow(index, item = {}) {
                    const container = document.getElementById('product-rows');
                    const newRow = document.createElement('div');

                    newRow.classList.add('product-row');

                    newRow.innerHTML = `
                        <div class="form-group">
                            <label>Produk:</label>
                            <select name="items[${index}][product_id]"
                                onchange="updateStockLimit(this)" required>
                                <option value="">Pilih Produk</option>

                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}"
                                        data-stock="{{ $product->stock }}">
                                        {{ $product->name }} (Stok: {{ $product->stock }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Jumlah:</label>
                            <input type="number"
                                name="items[${index}][quantity]"
                                min="1"
                                required
                                oninput="checkStock(this)">
                            <small class="stock-info"></small>
                        </div>

                        <div class="form-group">
                            <label>Harga Jual per Item (Rp):</label>
                            <input type="number"
                                name="items[${index}][selling_price]"
                                min="0"
                                step="1"
                                required>
                        </div>
                    `;

                    container.appendChild(newRow);

                    const productSelect = newRow.querySelector('select');
                    const quantityInput = newRow.querySelector('input[name*="[quantity]"]');
                    const priceInput = newRow.querySelector('input[name*="[selling_price]"]');

                    productSelect.value = item.product_id ?? '';
                    quantityInput.value = item.quantity ?? '';
                    priceInput.value = item.selling_price ?? '';

                    if (productSelect.value !== '') {
                        updateStockLimit(productSelect, false);
                    }
                }

                toggleCustomerType(document.getElementById('customer_type'));

                if (Object.keys(oldItems).length > 0) {
                    Object.entries(oldItems).forEach(([index, item]) => {
                        addProductRow(index, item);
                    });
                } else {
                    addProductRow(0);
                }
            </script>
        </form>
    </div>

    <a href="/sales" class="back-link">← Kembali ke Daftar Penjualan</a>

</div>
</body>
</html>