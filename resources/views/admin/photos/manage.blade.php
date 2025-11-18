<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kelola Foto - {{ $collection->title }}</title>
  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:#0b1120;color:#e5e7eb;margin:0}
    a{color:#93c5fd;text-decoration:none}
    .bar{display:flex;justify-content:space-between;align-items:center;padding:12px 16px;border-bottom:1px solid #1f2937}
    .wrap{max-width:1000px;margin:0 auto;padding:16px}
    .muted{color:#9ca3af}
    label{font-size:13px;color:#9ca3af}
    .control{margin-top:4px;width:100%;padding:8px 10px;border-radius:10px;border:1px solid #1f2937;background:#0f172a;color:#e5e7eb}
    .btn{border:1px solid rgba(56,189,248,.6);background:radial-gradient(circle at top left,#38bdf8,#0ea5e9);color:#020617;border-radius:999px;padding:8px 14px;font-weight:700;cursor:pointer}
    .notice{margin-bottom:10px}
    .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:14px;margin-top:16px}
    .card{border:1px solid #1f2937;border-radius:12px;overflow:hidden;background:#0f172a}
    .thumb{width:100%;aspect-ratio:1/1;object-fit:cover;display:block;background:#111827}
    .card-body{padding:10px}
    .row{display:flex;gap:12px;flex-wrap:wrap}
    .col{flex:1 1 260px}
    .actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
  </style>
</head>
<body>
  <div class="bar">
    <div>Kelola Foto • <span class="muted">{{ $collection->title }}</span></div>
    <div class="actions">
      <a href="{{ route('admin.collections.index') }}">Kembali ke Koleksi</a>
    </div>
  </div>

  <div class="wrap">
    @if (session('ok'))
      <div class="notice" style="color:#86efac;">{{ session('ok') }}</div>
    @endif
    @if ($errors->any())
      <div class="notice" style="color:#fca5a5;">{{ $errors->first() }}</div>
    @endif

    <h3 style="margin:0 0 10px 0;">Tambah Foto (File)</h3>
    <form method="POST" action="{{ route('admin.collections.photos.store', $collection) }}" enctype="multipart/form-data">
      @csrf
      <div class="row">
        <div class="col">
          <label for="image">Pilih Gambar</label>
          <input id="image" name="image" type="file" accept="image/*" class="control" required />
        </div>
        <div class="col">
          <label for="caption">Caption</label>
          <input id="caption" name="caption" type="text" class="control" placeholder="Opsional" />
        </div>
      </div>
      <div class="row" style="margin-top:10px;">
        <div class="col">
          <label for="alt">Alt Text</label>
          <input id="alt" name="alt" type="text" class="control" placeholder="Opsional" />
        </div>
        <div class="col">
          <label for="sort_order">Urutan</label>
          <input id="sort_order" name="sort_order" type="number" class="control" value="0" />
        </div>
      </div>
      <div style="margin-top:14px;">
        <button class="btn" type="submit">Tambah Foto</button>
      </div>
    </form>

    <h3 style="margin:18px 0 10px 0;">Daftar Foto</h3>
    @if ($collection->photos->isEmpty())
      <div class="muted">Belum ada foto.</div>
    @else
      <div class="grid">
        @foreach ($collection->photos as $photo)
          <div class="card">
            <img src="{{ $photo->image_url }}" alt="{{ $photo->alt }}" class="thumb" onerror="this.style.opacity=0.2" />
            <div class="card-body">
              <div style="font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $photo->caption ?? 'Tanpa caption' }}</div>
              <div class="muted" style="font-size:12px;">Urutan: {{ $photo->sort_order ?? 0 }}</div>
              <form method="POST" action="{{ route('admin.photos.destroy', $photo) }}" onsubmit="return confirm('Hapus foto ini?')" style="margin-top:8px;">
                @csrf
                @method('DELETE')
                <button class="btn" type="submit">Hapus</button>
              </form>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</body>
</html>
