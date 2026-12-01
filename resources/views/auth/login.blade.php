<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <title>Masuk - Sistem Informasi Manajemen Toko</title>
    <style>
        :root {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #172554;
            background: #f3f6fb;
            font-synthesis: none;
        }

        * { box-sizing: border-box; }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 28px;
            background:
                radial-gradient(ellipse at 12% 12%, rgba(147, 197, 253, .3), transparent 34%),
                radial-gradient(ellipse at 90% 88%, rgba(191, 219, 254, .42), transparent 35%),
                #f3f6fb;
        }

        .layout {
            width: min(100%, 980px);
            min-height: 580px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            border: 1px solid #e3eaf4;
            border-radius: 24px;
            background: white;
            box-shadow: 0 28px 80px rgba(30, 58, 95, .12);
        }

        .welcome {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            padding: 42px;
            color: white;
            background: linear-gradient(145deg, #10275c 0%, #1d4b8f 58%, #3479b9 100%);
        }

        .welcome::after {
            position: absolute;
            right: -120px;
            bottom: -180px;
            width: 390px;
            height: 390px;
            border: 1px solid rgba(255,255,255,.16);
            border-radius: 50%;
            box-shadow: 0 0 0 34px rgba(255,255,255,.035), 0 0 0 72px rgba(255,255,255,.03);
            content: "";
            pointer-events: none;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .brand-mark {
            display: grid;
            width: 38px;
            height: 38px;
            place-items: center;
            border: 1px solid rgba(255,255,255,.27);
            border-radius: 12px;
            background: rgba(255,255,255,.12);
            font-size: 18px;
        }

        .welcome-copy { position: relative; z-index: 1; margin: auto 0; }
        .eyebrow { color: #bfdbfe; font-size: 12px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
        .welcome h1 { max-width: 360px; margin: 14px 0; font-size: clamp(32px, 4vw, 46px); line-height: 1.12; letter-spacing: -.04em; }
        .welcome-copy p { max-width: 340px; margin: 0; color: #dbeafe; font-size: 15px; line-height: 1.75; }
        .welcome-foot { position: relative; z-index: 1; color: #bfdbfe; font-size: 12px; }

        .form-side { display: flex; align-items: center; padding: 52px; }
        .form-content { width: 100%; max-width: 370px; margin: 0 auto; }
        .form-content h2 { margin: 0 0 8px; color: #172554; font-size: 28px; letter-spacing: -.035em; }
        .subtitle { margin: 0 0 32px; color: #64748b; font-size: 14px; line-height: 1.6; }
        .field { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #263750; font-size: 13px; font-weight: 650; }
        input {
            width: 100%;
            height: 48px;
            padding: 0 14px;
            border: 1px solid #d6deea;
            border-radius: 10px;
            outline: none;
            color: #172554;
            background: white;
            font: inherit;
            font-size: 14px;
            transition: border-color .16s, box-shadow .16s;
        }
        input::placeholder { color: #9aa8bb; }
        input:focus { border-color: #3479b9; box-shadow: 0 0 0 3px rgba(52,121,185,.14); }
        .error { margin: 7px 0 0; color: #b42318; font-size: 12px; line-height: 1.5; }
        .alert {
            margin-bottom: 20px;
            padding: 11px 13px;
            border: 1px solid #fecaca;
            border-radius: 9px;
            color: #991b1b;
            background: #fef2f2;
            font-size: 13px;
            line-height: 1.5;
        }
        button {
            width: 100%;
            height: 48px;
            margin-top: 6px;
            border: 0;
            border-radius: 10px;
            color: white;
            background: #1d4b8f;
            cursor: pointer;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            transition: background .16s, transform .16s;
        }
        button:hover { background: #173d77; }
        button:active { transform: translateY(1px); }
        button:focus-visible { outline: 3px solid #93c5fd; outline-offset: 3px; }
        .secure-note { margin: 22px 0 0; color: #8492a6; font-size: 12px; text-align: center; }

        @media (max-width: 700px) {
            body { padding: 16px; }
            .layout { max-width: 460px; min-height: auto; grid-template-columns: 1fr; border-radius: 18px; }
            .welcome { min-height: 190px; padding: 25px; }
            .welcome-copy { margin: 28px 0 8px; }
            .welcome h1 { max-width: none; margin: 8px 0; font-size: 28px; }
            .welcome-copy p, .welcome-foot { display: none; }
            .form-side { padding: 32px 25px 36px; }
        }
    </style>
</head>
<body>
    <main class="layout">
        <section class="welcome" aria-label="Informasi aplikasi">
            <div class="brand"><span class="brand-mark" aria-hidden="true">S</span> Sistem Manajemen Toko</div>
            <div class="welcome-copy">
                <div class="eyebrow">Ruang kerja Anda</div>
                <h1>Kelola toko dengan lebih mudah.</h1>
                <p>Masuk untuk mengelola produk, pelanggan, pemasok, dan transaksi toko Anda.</p>
            </div>
            <div class="welcome-foot">Sistem Informasi Manajemen Toko</div>
        </section>

        <section class="form-side" aria-labelledby="login-title">
            <div class="form-content">
                <h2 id="login-title">Selamat datang</h2>
                <p class="subtitle">Masukkan akun administrator Anda untuk melanjutkan.</p>

                @if ($errors->any())
                    <div class="alert" role="alert">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="admin@example.com" autocomplete="username" required autofocus>
                        @error('email')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="field">
                        <label for="password">Kata sandi</label>
                        <input id="password" name="password" type="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                        @error('password')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit">Masuk ke dashboard</button>
                </form>

                <p class="secure-note">Akses aman untuk administrator.</p>
            </div>
        </section>
    </main>
</body>
</html>
