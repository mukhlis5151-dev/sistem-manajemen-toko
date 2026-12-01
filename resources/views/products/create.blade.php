
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk</title>

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #F1F5F9;
            margin: 0;
            padding: 35px;
            color: #1E293B;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            background-color: #172554;
            color: white;
            padding: 30px 35px;
            border-radius: 18px;
            margin-bottom: 30px;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.18);
        }

        .header h1 {
            font-size: 32px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0;
        }

        .form-container {
            background-color: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.05);
            max-width: 700px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #1E293B;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            font-family: 'Roboto', sans-serif;
            font-size: 17px;
            color: #334155;
            background-color: white;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #2563EB;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .error {
            color: #DC2626;
            font-size: 15px;
            margin-top: 7px;
        }

        .button {
            display: inline-block;
            background-color: #172554;
            color: white;
            padding: 14px 24px;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        .button:hover {
            background-color: #1E3A8A;
            transform: translateY(-2px);
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #2563EB;
            text-decoration: none;
            font-size: 24px;
            font-weight: 700;
        }

        .back-link:hover {
            color: #1E40AF;
            text-decoration: underline;
        }

        @media (max-width: 650px) {
            body {
                padding: 18px;
            }

            .header {
                padding: 25px;
            }

            .header h1 {
                font-size: 25px;
            }

            .form-container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Tambah Produk</h1>
        </div>

        <div class="form-container">
            <form action="/products" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nama Produk:</label>
                    <input type="text" name="name" value="{{ old('name') }}">
                    @error('name')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Kategori:</label>
                    <select name="category_id">
                        <option value="">Pilih Kategori</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Harga:</label>
                    <input type="number" name="price" value="{{ old('price') }}">
                    @error('price')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Stok:</label>
                    <input type="number" name="stock" value="{{ old('stock') }}">

                    @error('stock')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Deskripsi:</label>
                    <textarea name="description">{{ old('description') }}</textarea>
                </div>
                <button type="submit" class="button">Simpan Produk</button>
            </form>
        </div>
        
        <a href="/products" class="back-link">← Kembali ke Daftar Produk</a>
    </div>
</body>
</html>
