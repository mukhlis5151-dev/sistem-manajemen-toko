
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pembelian</title>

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

        .content {
            max-width: 1200px;
            margin: auto;
        }

        .add-button {
            display: inline-block;
            background: #172554;
            color: white;
            padding: 12px 20px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .add-button:hover {
            background: #1E3A8A;
        }

        .table-container {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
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

        .detail-button {
            display: inline-block;
            background: #172554;
            color: white;
            padding: 9px 15px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 16px;
            font-weight: 700;
        }

        .detail-button:hover {
            background: #1E3A8A;
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #2563EB;
            font-size: 24px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.2s;
        }

        .back-link:hover {
            color: #1E40AF;
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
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

            .header h1 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>
    <div class="content">

        <div class="header">
            <h1>Daftar Pembelian</h1>
        </div>

        <a href="/purchases/create" class="add-button">
            + Tambah Pembelian
        </a>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID</th>
                        <th>Pemasok</th>
                        <th>Tanggal Pembelian</th>
                        <th>Total Pembelian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($purchases as $purchase)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $purchase->id }}</td>
                            <td>{{ $purchase->supplier->name }}</td>
                            <td>{{ $purchase->purchase_date }}</td>
                            <td>Rp{{ number_format($purchase->total_amount, 0, ',', '.') }}</td>
                            <td>
                                <a href="/purchases/{{ $purchase->id }}/details" class="detail-button">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <a href="/" class="back-link">← Kembali ke Dashboard</a>

    </div>
</body>
</html>
