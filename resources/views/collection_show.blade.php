<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $collection->title }} - Rehan Gallery</title>
  <style>
    :root{--bg:#050816;--text:#e5e7eb;--muted:#9ca3af;--border:#1f2937;--primary:#38bdf8}
    *{box-sizing:border-box}
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:#0b1120;color:var(--text);margin:0}
    a{color:inherit;text-decoration:none}
    .page{max-width:1120px;margin:0 auto;padding:24px 20px 40px}
    .nav{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px}
    .hero{display:grid;grid-template-columns: 1.2fr 1fr;gap:16px;align-items:start}
    .cover{width:100%;border-radius:14px;border:1px solid var(--border);background:#0f172a;overflow:hidden}
    .cover img{width:100%;height:100%;object-fit:cover;display:block}
    .meta h1{margin:0 0 8px 0;font-size:clamp(22px,3vw,30px)}
    .muted{color:var(--muted)}
    .grid{margin-top:20px;display:grid;grid-template-columns: repeat(4,minmax(0,1fr));gap:12px}
    .ph{aspect-ratio:1/1;border:1px solid var(--border);border-radius:12px;overflow:hidden;background:#0f172a}
    .ph img{width:100%;height:100%;object-fit:cover;display:block}
    @media(max-width:900px){.hero{grid-template-columns:1fr}.grid{grid-template-columns: repeat(3,minmax(0,1fr));}}
    @media(max-width:640px){.grid{grid-template-columns: repeat(2,minmax(0,1fr));}}
  </style>
</head>
<body>
  <div class="page">
    <header class="nav">
      <div><a href="/gallery" style="color:#93c5fd">← Kembali ke Koleksi</a></div>
      <div class="muted">Rehan Gallery</div>
    </header>

    <section class="hero">
      <div class="cover">
        @if ($collection->cover_url)
          <img src="{{ $collection->cover_url }}" alt="{{ $collection->title }}" />
        @else
          <div style="padding:30px" class="muted">Tidak ada cover</div>
        @endif
      </div>
      <div class="meta">
        <div class="muted">{{ $collection->category ?? 'Koleksi' }}</div>
        <h1>{{ $collection->title }}</h1>
        @if($collection->description)
          <p class="muted">{{ $collection->description }}</p>
        @endif
        <div class="muted" style="margin-top:6px;">Total foto: {{ $collection->photos->count() }}</div>
      </div>
    </section>

    <section class="grid">
      @forelse($collection->photos as $p)
        <figure class="ph">
          <img src="{{ $p->image_url }}" alt="{{ $p->alt ?? $p->caption ?? $collection->title }}" onerror="this.style.opacity=0.2" />
        </figure>
      @empty
        <div class="muted">Belum ada foto pada koleksi ini.</div>
      @endforelse
    </section>
  </div>
</body>
</html>
