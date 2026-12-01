<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk</title>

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
            max-width: 800px;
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

        .detail-card {
            background-color: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.05);
        }

        .detail-row {
            display: grid;
            grid-template-columns: 190px 1fr;
            gap: 15px;
            padding: 18px 0;
            border-bottom: 1px solid #E2E8F0;
            font-size: 19px;
        }

        .detail-label {
            font-weight: 700;
            color: #1E293B;
        }

        .detail-value {
            color: #334155;
            overflow-wrap: anywhere;
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #2563EB;
            text-decoration: none;
            font-size: 24px;
            font-weight: 700;
            transition: 0.2s;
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

            .detail-card {
                padding: 20px;
            }

            .detail-row {
                grid-template-columns: 1fr;
                gap: 7px;
                font-size: 16px;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <h1>Detail Produk</h1>
    </div>

    <div class="detail-card">

        <div class="detail-row">
            <div class="detail-label">ID Produk</div>
            <div class="detail-value">{{ $product->id }}</div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Nama Produk</div>
            <div class="detail-value">{{ $product->name }}</div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Kategori</div>
            <div class="detail-value">{{ $product->category->name }}</div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Harga (per Satuan)</div>
            <div class="detail-value">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Stok</div>
            <div class="detail-value">{{ $product->stock }}</div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Deskripsi</div>
            <div class="detail-value">
                {{ $product->description ?: '-' }}
            </div>
        </div>

    </div>

    <a href="/products" class="back-link">← Kembali ke Daftar Produk</a>

</div>

</body>
</html>
