
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pembelian</title>

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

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

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 17px;
            font-weight: 700;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            font-family: inherit;
            font-size: 16px;
            color: #1E293B;
            background: white;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #172554;
        }

        .section-title {
            font-size: 22px;
            margin: 30px 0 20px;
            color: #172554;
        }

        .product-row {
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            background: #F8FAFC;
        }

        .product-row hr {
            display: none;
        }

        .product-row .form-group:last-child {
            margin-bottom: 0;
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

        .add-button:hover {
            background: #475569;
        }

        .submit-button {
            display: block;
            width: 100%;
            background: #172554;
            color: white;
        }

        .submit-button:hover {
            background: #1E3A8A;
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #172554;
            font-size: 24px;
            font-weight: 700;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .form-container {
                padding: 20px;
            }

            .header h1 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="header">
            <h1>Tambah Pembelian</h1>
        </div>

        <div class="form-container">
            <form action="/purchases" method="POST">
                @csrf
                <div class="form-group">
                    <label>Pemasok:</label>
                    <select name="supplier_id" required>
                        <option value="">Pilih Pemasok</option>

                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Pembelian:</label>
                    <input type="date" name="purchase_date" value="{{ date('Y-m-d') }}" required>
                </div>

                <h3 class="section-title">Detail Produk</h3>

                <div id="product-rows">
                    <div class="product-row">
                        <div class="form-group">
                            <label>Jenis Produk:</label>
                            <select name="items[0][type]" onchange="toggleProductType(this)" required>
                                <option value="existing">Pilih Produk yang Sudah Ada</option>
                                <option value="new">Tambah Produk Baru</option>
                            </select>
                        </div>

                        <div class="existing-product">
                            <div class="form-group">
                                <label>Produk:</label>
                                <select name="items[0][product_id]" required>
                                    <option value="">Pilih Produk</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="new-product" style="display: none;">
                            <div class="form-group">
                                <label>Kategori:</label>
                                <select name="items[0][category_id]" disabled>
                                    <option value="">Pilih Kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Nama Produk Baru:</label>
                                <input type="text" name="items[0][name]" disabled>
                            </div>

                            <div class="form-group">
                                <label>Harga Jual (Rp):</label>
                                <input type="number" name="items[0][price]" min="0" step="1" disabled>
                            </div>

                            <div class="form-group">
                                <label>Deskripsi:</label>
                                <textarea name="items[0][description]" disabled></textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Jumlah:</label>
                            <input type="number" name="items[0][quantity]" min="1" required>
                        </div>

                        <div class="form-group">
                            <label>Harga Beli per Item (Rp):</label>
                            <input type="number" name="items[0][purchase_price]" min="0" step="1" required>
                        </div>
                    </div>
                </div>

                <button type="button" class="add-button" onclick="addProductRow()">
                    + Tambah Produk Lain
                </button>

                <button type="submit" class="submit-button">
                    Simpan Pembelian
                </button>

                <script>
                    let rowIndex = 1;

                    function toggleProductType(select) {
                        const row = select.closest('.product-row');
                        const isNew = select.value === 'new';

                        row.querySelector('.existing-product').style.display =
                            isNew ? 'none' : 'block';

                        row.querySelector('.new-product').style.display =
                            isNew ? 'block' : 'none';

                        row.querySelectorAll('.existing-product input, .existing-product select')
                            .forEach(input => {
                                input.disabled = isNew;
                                input.required = !isNew && input.name.includes('product_id');
                            });

                        row.querySelectorAll('.new-product input, .new-product select, .new-product textarea')
                            .forEach(input => {
                                input.disabled = !isNew;
                                input.required = isNew &&
                                    (input.name.includes('category_id') ||
                                    input.name.includes('[name]') ||
                                    input.name.includes('[price]'));
                            });
                    }

                    function addProductRow() {
                        const container = document.getElementById('product-rows');
                        const newRow = document.createElement('div');

                        newRow.classList.add('product-row');

                        newRow.innerHTML = `
                            <div class="form-group">
                                <label>Jenis Produk:</label>
                                <select name="items[${rowIndex}][type]" onchange="toggleProductType(this)" required>
                                    <option value="existing">Pilih Produk yang Sudah Ada</option>
                                    <option value="new">Tambah Produk Baru</option>
                                </select>
                            </div>

                            <div class="existing-product">
                                <div class="form-group">
                                    <label>Produk:</label>
                                    <select name="items[${rowIndex}][product_id]" required>
                                        <option value="">Pilih Produk</option>
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="new-product" style="display: none;">
                                <div class="form-group">
                                    <label>Kategori:</label>
                                    <select name="items[${rowIndex}][category_id]" disabled>
                                        <option value="">Pilih Kategori</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Nama Produk Baru:</label>
                                    <input type="text" name="items[${rowIndex}][name]" disabled>
                                </div>

                                <div class="form-group">
                                    <label>Harga Jual (Rp):</label>
                                    <input type="number" name="items[${rowIndex}][price]" min="0" step="1" disabled>
                                </div>

                                <div class="form-group">
                                    <label>Deskripsi:</label>
                                    <textarea name="items[${rowIndex}][description]" disabled></textarea>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Jumlah:</label>
                                <input type="number" name="items[${rowIndex}][quantity]" min="1" required>
                            </div>

                            <div class="form-group">
                                <label>Harga Beli per Item (Rp):</label>
                                <input type="number" name="items[${rowIndex}][purchase_price]" min="0" step="1" required>
                            </div>
                        `;

                        container.appendChild(newRow);
                        rowIndex++;
                    }
                </script>
            </form>
        </div>

        <a href="/purchases" class="back-link">← Kembali ke Daftar Pembelian</a>
    </div>
</body>
</html>
