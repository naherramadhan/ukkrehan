<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ubah Password Admin</title>
  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:#0b1120;color:#e5e7eb;margin:0}
    a{color:#93c5fd;text-decoration:none}
    .bar{display:flex;justify-content:space-between;align-items:center;padding:12px 16px;border-bottom:1px solid #1f2937}
    .wrap{max-width:720px;margin:0 auto;padding:16px}
    label{font-size:13px;color:#9ca3af}
    .control{margin-top:4px;width:100%;padding:8px 10px;border-radius:10px;border:1px solid #1f2937;background:#0f172a;color:#e5e7eb}
    .btn{border:1px solid rgba(56,189,248,.6);background:radial-gradient(circle at top left,#38bdf8,#0ea5e9);color:#020617;border-radius:999px;padding:8px 14px;font-weight:700;cursor:pointer}
    .muted{color:#9ca3af}
    .notice{margin-bottom:10px}
  </style>
</head>
<body>
  <div class="bar">
    <div>Ubah Password Admin</div>
    <div>
      <a href="{{ route('admin.dashboard') }}">Kembali</a>
    </div>
  </div>

  <div class="wrap">
    @if (session('ok'))
      <div class="notice" style="color:#86efac;">{{ session('ok') }}</div>
    @endif
    @if ($errors->any())
      <div class="notice" style="color:#fca5a5;">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.settings.password.update') }}">
      @csrf
      <div>
        <label for="current_password">Password saat ini</label>
        <input id="current_password" name="current_password" type="password" class="control" />
      </div>
      <div style="margin-top:10px;">
        <label for="password">Password baru</label>
        <input id="password" name="password" type="password" class="control" />
      </div>
      <div style="margin-top:10px;">
        <label for="password_confirmation">Konfirmasi password baru</label>
        <input id="password_confirmation" name="password_confirmation" type="password" class="control" />
      </div>
      <div style="margin-top:14px;">
        <button class="btn" type="submit">Simpan Password</button>
      </div>
    </form>
  </div>
</body>
</html>
