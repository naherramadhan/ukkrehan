<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Login - Rehan Gallery</title>
    <style>
        :root {
            --bg: #050816;
            --primary: #38bdf8;
            --accent: #a855f7;
            --text: #e5e7eb;
            --muted: #9ca3af;
            --border: #1f2937;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
            min-height: 100vh;
            background: radial-gradient(circle at top, #0b1120, #020617 60%, #000 100%);
            color: var(--text);
            display: grid;
            place-items: center;
            padding: 24px 16px;
        }
        .wrap {
            width: 100%;
            max-width: 460px;
        }
        .card {
            border: 1px solid rgba(31,41,55,.95);
            border-radius: 20px;
            background: radial-gradient(circle at top, #0b1120, #020617);
            box-shadow: 0 30px 80px rgba(15,23,42,.9);
            overflow: hidden;
        }
        .head {
            padding: 18px 20px;
            border-bottom: 1px solid rgba(31,41,55,.9);
            display:flex; align-items:center; justify-content:space-between;
        }
        .brand { display:flex; align-items:center; gap:10px; }
        .logo { width:36px; height:36px; border-radius:999px; display:grid; place-items:center;
            background: conic-gradient(from 160deg, var(--primary), var(--accent), #22c55e, var(--primary)); }
        .logo span { font-weight:800; color:#020617; }
        .brand-text { font-size:12px; letter-spacing:.12em; text-transform:uppercase; color: var(--muted); }
        .badge { font-size:11px; padding:4px 8px; border-radius:999px; border:1px solid rgba(56,189,248,.5); background: rgba(56,189,248,.08); color:#e0f2fe; }
        .body { padding: 20px; }
        .title { font-size:22px; margin-bottom:6px; }
        .subtitle { font-size:13px; color:var(--muted); margin-bottom:16px; }
        label { font-size:12px; color:var(--muted); }
        .control { margin-top:4px; width:100%; font-size:13px; color:var(--text); outline:none;
            border:1px solid var(--border); border-radius:12px; background: rgba(15,23,42,.96); padding:9px 10px; }
        .control:focus { border-color: var(--primary); box-shadow: 0 0 0 1px rgba(56,189,248,.45); }
        .field { margin-bottom:12px; }
        .row { display:flex; align-items:center; justify-content:space-between; margin: 6px 0 16px; font-size:12px; color:var(--muted); }
        .btn { width:100%; border-radius:999px; padding:10px 16px; border:1px solid rgba(56,189,248,.6); background: radial-gradient(circle at top left, #38bdf8, #0ea5e9); color:#020617; font-weight:700; cursor:pointer; }
        .btn:hover { filter:brightness(1.05); }
        .note { margin-top:12px; font-size:11px; color:var(--muted); text-align:center; }
        .hint { margin-top:10px; font-size:11px; color:#93c5fd; text-align:center; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="card">
        <div class="head">
            <div class="brand">
                <div class="logo"><span>RG</span></div>
                <div>
                    <div class="brand-text">Rehan Gallery</div>
                </div>
            </div>
            <span class="badge">Admin Access</span>
        </div>
        <div class="body">
            <h1 class="title">Masuk sebagai Admin</h1>
            <p class="subtitle">Gunakan kredensial admin untuk mengakses panel pengelolaan.</p>

            <!-- Proses login admin aktif menggunakan route bernama admin.login.post -->
            <form method="POST" action="{{ route('admin.login.post') }}">
                @csrf
                <div class="field">
                    <label for="admin_email">Email admin</label>
                    <input id="admin_email" name="email" type="email" class="control" placeholder="admin@domain.com" value="{{ old('email') }}" />
                </div>
                <div class="field">
                    <label for="admin_password">Password</label>
                    <input id="admin_password" name="password" type="password" class="control" placeholder="••••••••" />
                </div>
                <div class="row">
                    <div>
                        <input id="remember" name="remember" type="checkbox" style="accent-color:#38bdf8; margin-right:4px;" />
                        <label for="remember">Ingat saya</label>
                    </div>
                    <a href="#" style="color:#93c5fd;">Lupa password?</a>
                </div>
                <button class="btn" type="submit">Login Admin</button>
            </form>

            <div class="note">Link ini privat. Jangan bagikan ke publik.</div>
            <div class="hint">URL: /login/admin</div>
            @if ($errors->any())
                <div class="hint" style="color:#fca5a5;">{{ $errors->first() }}</div>
            @endif
        </div>
    </div>
</div>
</body>
</html>
