
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>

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

        .toolbar {
            margin-bottom: 22px;
        }

        .button {
            display: inline-block;
            background-color: #172554;
            color: white;
            padding: 16px 25px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 20px;
            font-weight: 700;
            box-shadow: 0 4px 10px rgba(23, 37, 84, 0.2);
            transition: 0.2s;
        }

        .button:hover {
            background-color: #1E3A8A;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 7px 16px rgba(23, 37, 84, 0.3);
            cursor: pointer;
        }

        .table-container {
            background-color: white;
            border-radius: 14px;
            padding: 0;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 20px 24px;
            text-align: left;
            font-size: 20px;
            border-bottom: 1px solid #E2E8F0;
        }

        th {
            background-color: #172554;
            color: white;
            font-weight: 800;
        }

        td {
            background-color: white;
            color: #334155;
            font-weight: 500;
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

        .action-link {
            display: inline-block;
            padding: 9px 16px;
            background-color: #172554;
            color: white;
            border-radius: 7px;
            text-decoration: none;
            font-size: 16px;
            font-weight: 700;
            transition: 0.2s;
        }

        .action-link:hover {
            background-color: #1E3A8A;
            color: white;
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

            th, td {
                padding: 13px;
                font-size: 15px;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <h1>Daftar Produk</h1>
    </div>

    <div class="toolbar">
        <a href="/products/create" class="button">+ Tambah Produk</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>ID</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        <a href="/products/{{ $product->id }}" class="action-link">
                            Detail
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
