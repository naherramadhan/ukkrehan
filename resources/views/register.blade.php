<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sign Up - Rehan Gallery</title>
    <style>
        :root {
            --bg: #050816;
            --primary: #38bdf8;
            --text: #e5e7eb;
            --muted: #9ca3af;
            --border: #1f2937;
            --card: #020617;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: radial-gradient(circle at top, #020617 0, #020617 45%, #000 100%);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .shell {
            width: 100%;
            max-width: 460px;
            border-radius: 24px;
            border: 1px solid rgba(31,41,55,0.95);
            background: radial-gradient(circle at top, #0b1120, #020617);
            box-shadow: 0 30px 80px rgba(15,23,42,0.9);
            padding: 24px 22px 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .brand-logo {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            background: conic-gradient(from 160deg,#38bdf8,#a855f7,#22c55e,#38bdf8);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-logo span {
            font-size: 18px;
            font-weight: 700;
            color: #020617;
        }

        .brand-text {
            font-size: 13px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .title {
            font-size: 22px;
            margin-bottom: 4px;
        }

        .subtitle {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 18px;
        }

        .field-group {
            display: grid;
            gap: 10px;
            margin-bottom: 16px;
            font-size: 13px;
        }

        label {
            font-size: 12px;
            color: var(--muted);
        }

        .control {
            margin-top: 4px;
            border-radius: 12px;
            border: 1px solid var(--border);
            background: rgba(15,23,42,0.96);
            padding: 8px 10px;
            color: var(--text);
            width: 100%;
            outline: none;
            font-size: 13px;
        }

        .control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 1px rgba(56,189,248,0.5);
        }

        .row-inline {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .terms {
            margin-top: 4px;
            font-size: 11px;
            color: var(--muted);
        }

        .btn-primary {
            width: 100%;
            border-radius: 999px;
            padding: 9px 16px;
            border: 1px solid rgba(56,189,248,0.6);
            background: radial-gradient(circle at top left,#38bdf8,#0ea5e9);
            color: #020617;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-primary:hover {
            filter: brightness(1.05);
        }

        .meta {
            margin-top: 14px;
            font-size: 12px;
            color: var(--muted);
            text-align: center;
        }

        .meta a {
            color: var(--primary);
        }
    </style>
</head>
<body>
<div class="shell">
    <div class="brand">
        <div class="brand-logo"><span>RG</span></div>
        <div class="brand-text">Rehan Gallery</div>
    </div>

    <h1 class="title">Buat akun baru</h1>
    <p class="subtitle">Daftar untuk menyimpan koleksi favorit dan mengelola portfolio kamu.</p>

    <form method="POST" action="{{ route('register.post') }}">
        @csrf
        <div class="field-group">
            <div class="row-inline">
                <div>
                    <label for="name">Nama lengkap</label>
                    <input id="name" name="name" type="text" class="control" placeholder="Nama kamu" value="{{ old('name') }}" />
                </div>
                <div>
                    <label for="username">Username</label>
                    <input id="username" name="username" type="text" class="control" placeholder="@username" value="{{ old('username') }}" />
                </div>
            </div>
            <div>
                <label for="email">Email</label>
                <input id="email" name="email" type="email" class="control" placeholder="email@contoh.com" value="{{ old('email') }}" />
            </div>
            <div class="row-inline">
                <div>
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" class="control" placeholder="••••••••" />
                </div>
                <div>
                    <label for="password_confirmation">Konfirmasi</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="control" placeholder="Ulangi password" />
                </div>
            </div>
            <div class="terms">
                <input id="terms" name="terms" type="checkbox" style="accent-color:#38bdf8; margin-right:4px;" />
                <label for="terms">Saya setuju dengan syarat & ketentuan Rehan Gallery.</label>
            </div>
        </div>

        <button type="submit" class="btn-primary">Daftar</button>
    </form>

    @if ($errors->any())
        <div class="meta" style="margin-top:8px; color:#fca5a5;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="meta" style="margin-top:10px;">
        Sudah punya akun? <a href="{{ route('login') }}">Login</a>
    </div>
</div>
</body>
</html>
