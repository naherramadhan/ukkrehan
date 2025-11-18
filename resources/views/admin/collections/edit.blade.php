<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Koleksi</title>
  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:#0b1120;color:#e5e7eb;margin:0}
    a{color:#93c5fd;text-decoration:none}
    .bar{display:flex;justify-content:space-between;align-items:center;padding:12px 16px;border-bottom:1px solid #1f2937}
    .wrap{max-width:800px;margin:0 auto;padding:16px}
    label{font-size:13px;color:#9ca3af}
    .control{margin-top:4px;width:100%;padding:8px 10px;border-radius:10px;border:1px solid #1f2937;background:#0f172a;color:#e5e7eb}
    .row{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
    .btn{border:1px solid rgba(56,189,248,.6);background:radial-gradient(circle at top left,#38bdf8,#0ea5e9);color:#020617;border-radius:999px;padding:8px 14px;font-weight:700;cursor:pointer}
    .muted{color:#9ca3af}
  </style>
</head>
<body>
  <div class="bar">
    <div>Edit Koleksi</div>
    <div>
      <a href="{{ route('admin.collections.index') }}">Kembali</a>
    </div>
  </div>
  <div class="wrap">
    @if ($errors->any())
      <div class="muted">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ route('admin.collections.update', $collection) }}" enctype="multipart/form-data">
      @csrf @method('PUT')
      <div>
        <label for="title">Judul</label>
        <input id="title" name="title" class="control" value="{{ old('title', $collection->title) }}" />
      </div>
      <div class="row">
        <div>
          <label for="category">Kategori</label>
          <input id="category" name="category" class="control" value="{{ old('category', $collection->category) }}" />
        </div>
        <div>
          <label for="cover">Cover (File)</label>
          @if ($collection->cover_url)
            <img src="{{ $collection->cover_url }}" alt="{{ $collection->title }}" style="width:120px;height:120px;object-fit:cover;border-radius:10px;border:1px solid #1f2937;background:#111827;display:block;margin:6px 0;" />
            <div class="muted" style="margin-bottom:6px;">Saat ini: {{ $collection->cover_url }}</div>
          @endif
          <input id="cover" name="cover" type="file" accept="image/*" class="control" />
        </div>
      </div>
      <div>
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" class="control" rows="4">{{ old('description', $collection->description) }}</textarea>
      </div>
      <div class="row" style="align-items:center;">
        <div>
          <label><input type="checkbox" name="is_published" value="1" {{ old('is_published', $collection->is_published)?'checked':'' }}> Published</label>
        </div>
        <div>
          <label><input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $collection->is_featured)?'checked':'' }}> Featured</label>
        </div>
      </div>
      <div>
        <label for="sort_order">Urutan</label>
        <input id="sort_order" name="sort_order" class="control" type="number" value="{{ old('sort_order',$collection->sort_order) }}" />
      </div>
      <div style="margin-top:12px;">
        <button class="btn" type="submit">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</body>
</html>
