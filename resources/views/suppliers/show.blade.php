
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pemasok</title>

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
            max-width: 850px;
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

        .detail-container {
            background-color: white;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.05);
        }

        .detail-row {
            display: grid;
            grid-template-columns: 190px 1fr;
            gap: 15px;
            padding: 17px 0;
            border-bottom: 1px solid #E2E8F0;
            font-size: 18px;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 700;
            color: #1E293B;
        }

        .detail-value {
            color: #334155;
            font-weight: 500;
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

            .detail-container {
                padding: 22px;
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
            <h1>Detail Pemasok</h1>
        </div>

        <div class="detail-container">

            <div class="detail-row">
                <div class="detail-label">ID Pemasok</div>
                <div class="detail-value">{{ $supplier->id }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Nama Pemasok</div>
                <div class="detail-value">{{ $supplier->name }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Contact Person</div>
                <div class="detail-value">{{ $supplier->contact_person }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Telepon</div>
                <div class="detail-value">{{ $supplier->phone }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Email</div>
                <div class="detail-value">{{ $supplier->email }}</div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Alamat</div>
                <div class="detail-value">{{ $supplier->address }}</div>
            </div>

        </div>

        <a href="/suppliers" class="back-link">← Kembali ke Daftar Pemasok</a>

    </div>
</body>
</html>
