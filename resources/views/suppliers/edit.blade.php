
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pemasok</title>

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

        .form-container {
            background-color: white;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.05);
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 9px;
            color: #1E293B;
        }

        input, textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            font-family: 'Roboto', sans-serif;
            font-size: 17px;
            color: #334155;
            background-color: white;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #172554;
            box-shadow: 0 0 0 3px rgba(23, 37, 84, 0.1);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .error {
            color: #B91C1C;
            font-size: 15px;
            margin-top: 7px;
        }

        .button {
            display: inline-block;
            background-color: #172554;
            color: white;
            padding: 13px 24px;
            border: none;
            border-radius: 7px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        .button:hover {
            background-color: #1E3A8A;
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

            .form-container {
                padding: 22px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Edit Pemasok</h1>
        </div>

        <div class="form-container">
            <form action="/suppliers/{{ $supplier->id }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Nama Pemasok:</label>
                    <input type="text" name="name"
                           value="{{ old('name', $supplier->name) }}">
                    @error('name')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Contact Person:</label>
                    <input type="text" name="contact_person"
                           value="{{ old('contact_person', $supplier->contact_person) }}">
                </div>

                <div class="form-group">
                    <label>Telepon:</label>
                    <input type="text" name="phone"
                           value="{{ old('phone', $supplier->phone) }}">
                </div>

                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email"
                           value="{{ old('email', $supplier->email) }}">
                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Alamat:</label>
                    <textarea name="address">{{ old('address', $supplier->address) }}</textarea>
                </div>

                <button type="submit" class="button">Simpan Perubahan</button>
            </form>
        </div>

        <a href="/suppliers" class="back-link">← Kembali ke Daftar Pemasok</a>
    </div>
</body>
</html>
