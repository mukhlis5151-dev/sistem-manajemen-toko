
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Informasi Manajemen Toko</title>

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
            padding: 35px;
            border-radius: 18px;
            margin-bottom: 35px;
            width: 100%;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.18);
        }

        .header h1 {
            font-size: 40px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0;
        }

        .header p {
            margin: 0;
            color: #DBEAFE;
            font-size: 15px;
        }

        .logout-form {
            margin-top: 18px;
        }

        .logout-button {
            padding: 9px 14px;
            border: 1px solid rgba(255, 255, 255, 0.45);
            border-radius: 8px;
            color: white;
            background: transparent;
            cursor: pointer;
            font: inherit;
        }

        .logout-button:hover {
            background: rgba(255, 255, 255, 0.12);
        }

        .section-title {
            font-size: 30px;
            font-weight: 800;
            margin: 35px 0 22px;
            color: #1E293B;
        }

        .menu {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 22px rgba(15, 23, 42, 0.12);
        }

        .card h3 {
            margin: 0 0 14px;
            font-size: 27px;
            font-weight: 700;
        }

        .card p {
            margin: 0;
            color: #334155;
            font-size: 19px;
            font-weight: 500;
            line-height: 1.6;
        }

        .card {
            display: block;
            background-color: white;
            padding: 23px;
            border-radius: 14px;
            text-decoration: none;
            color: #1E293B;
            border-left: 5px solid #3B82F6;
            border-right: 5px solid #3B82F6;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.05);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .footer {
            margin-top: 40px;
            color: #94A3B8;
            font-size: 13px;
            text-align: center;
        }

        @media (max-width: 650px) {
            body {
                padding: 18px;
            }

            .header {
                padding: 25px;
            }

            .header h1 {
                font-size: 23px;
            }

            .menu {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Sistem Informasi Manajemen Toko</h1>
            <form class="logout-form" method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-button" type="submit">Keluar</button>
            </form>
        </div>

        <h2 class="section-title">Data Master</h2>
        <div class="menu">
            <a href="/categories" class="card">
                <h3>Kategori</h3>
                <p>Kelola kategori produk toko.</p>
            </a>
            <a href="/products" class="card">
                <h3>Produk</h3>
                <p>Kelola informasi dan stok produk.</p>
            </a>
            <a href="/customers" class="card">
                <h3>Pelanggan</h3>
                <p>Kelola informasi pelanggan toko.</p>
            </a>
            <a href="/suppliers" class="card">
                <h3>Pemasok</h3>
                <p>Kelola informasi pemasok barang.</p>
            </a>
        </div>

        <h2 class="section-title">Transaksi</h2>
        <div class="menu">
            <a href="/purchases" class="card pink">
                <h3>Pembelian</h3>
                <p>Catat pembelian barang dari pemasok.</p>
            </a>
            <a href="/sales" class="card teal">
                <h3>Penjualan</h3>
                <p>Catat penjualan barang kepada pelanggan.</p>
            </a>
        </div>
    </div>
</body>
</html>