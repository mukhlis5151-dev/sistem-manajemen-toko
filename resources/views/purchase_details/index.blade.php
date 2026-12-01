
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pembelian</title>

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
            max-width: 1100px;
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

        .info-card, .table-container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
        }

        .info-row {
            display: grid;
            grid-template-columns: 190px 1fr;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #E2E8F0;
            font-size: 18px;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 700;
        }

        .section-title {
            color: #172554;
            font-size: 24px;
            margin: 30px 0 18px;
        }

        .table-container {
            padding: 0;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #172554;
            color: white;
            padding: 16px 14px;
            font-size: 18px;
            text-align: left;
        }

        td {
            padding: 16px 14px;
            font-size: 18px;
            color: #334155;
            border-bottom: 1px solid #E2E8F0;
        }

        .total-card {
            background: white;
            padding: 22px 25px;
            border-radius: 10px;
            text-align: right;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .total-card h2 {
            margin: 0;
            color: #172554;
            font-size: 25px;
        }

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

        @media (max-width: 650px) {
            body {
                padding: 15px;
            }

            .header h1 {
                font-size: 26px;
            }

            .info-row {
                grid-template-columns: 1fr;
                gap: 6px;
                font-size: 16px;
            }

            .table-container {
                overflow-x: auto;
            }

            table {
                min-width: 650px;
            }

            th, td {
                font-size: 15px;
                padding: 12px 10px;
            }

            .total-card h2 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="header">
            <h1>Detail Pembelian</h1>
        </div>

        <div class="info-card">
            <div class="info-row">
                <div class="info-label">ID Pembelian</div>
                <div>{{ $purchase->id }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Pemasok</div>
                <div>{{ $purchase->supplier->name }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Tanggal Pembelian</div>
                <div>{{ $purchase->purchase_date }}</div>
            </div>
        </div>

        <h2 class="section-title">Produk yang Dibeli</h2>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Jumlah</th>
                        <th>Harga Beli</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($purchase->details as $detail)
                        <tr>
                            <td>{{ $detail->product->name }}</td>
                            <td>{{ $detail->quantity }}</td>
                            <td>Rp{{ number_format($detail->purchase_price, 0, ',', '.') }}</td>
                            <td>Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="total-card">
            <h2>
                Total Pembelian:
                Rp{{ number_format($purchase->total_amount, 0, ',', '.') }}
            </h2>
        </div>

        <a href="/purchases" class="back-link">← Kembali ke Daftar Pembelian</a>

    </div>
</body>
</html>
