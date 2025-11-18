<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard - Rehan Gallery</title>
    <style>
        :root { --bg:#050816; --text:#e5e7eb; --muted:#9ca3af; --border:#1f2937; --primary:#38bdf8; }
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:radial-gradient(circle at top,#0b1120,#020617);color:var(--text);min-height:100vh}
        .bar{display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid rgba(31,41,55,.95);padding:12px 16px}
        .brand{display:flex;align-items:center;gap:10px}
        .logo{width:30px;height:30px;border-radius:999px;background:conic-gradient(from 160deg,#38bdf8,#a855f7,#22c55e,#38bdf8)}
        .main{max-width:1100px;margin:0 auto;padding:20px}
        .cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-top:16px}
        .card{border:1px solid rgba(31,41,55,.95);border-radius:16px;background:rgba(15,23,42,.9);padding:14px}
        .muted{color:var(--muted);font-size:12px}
        .btn{border:1px solid rgba(56,189,248,.6);background:radial-gradient(circle at top left,#38bdf8,#0ea5e9);color:#020617;border-radius:999px;padding:7px 12px;font-weight:700;cursor:pointer;display:inline-block;margin:4px 6px 0 0}
        .actions{display:flex;flex-wrap:wrap;gap:8px}
        form{display:inline}
    </style>
</head>
<body>
    <div class="bar">
        <div class="brand">
            <div class="logo"></div>
            <div>Admin Dashboard</div>
        </div>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn" type="submit">Logout</button></form>
    </div>

    <div class="main">
        <h1>Selamat datang, {{ auth()->user()->name }}</h1>
        <p class="muted">Ini adalah halaman admin sederhana. Kamu bisa menambahkan menu manajemen koleksi, pengguna, dll.</p>

        <div class="cards">
            <div class="card">
                <div class="muted">Status</div>
                <div>Aplikasi aktif</div>
            </div>
            <div class="card">
                <div class="muted">User login</div>
                <div>{{ \App\Models\User::count() }} pengguna</div>
            </div>
            <div class="card">
                <div class="muted">Navigasi</div>
                <div class="actions">
                    <a class="btn" href="/">Lihat beranda</a>
                    <a class="btn" href="/gallery">Lihat gallery</a>
                    <a class="btn" href="{{ route('admin.collections.index') }}">Kelola koleksi</a>
                    <a class="btn" href="{{ route('admin.settings.password') }}">Ubah password</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
