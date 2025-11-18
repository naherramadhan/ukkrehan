<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tambah Koleksi</title>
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
    <div>Tambah Koleksi</div>
    <div>
      <a href="{{ route('admin.collections.index') }}">Kembali</a>
    </div>
  </div>
  <div class="wrap">
    @if ($errors->any())
      <div class="muted">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ route('admin.collections.store') }}" enctype="multipart/form-data">
      @csrf
      <div>
        <label for="title">Judul</label>
        <input id="title" name="title" class="control" placeholder="Judul koleksi" value="{{ old('title') }}" />
      </div>
      <div class="row">
        <div>
          <label for="category">Kategori</label>
          <input id="category" name="category" class="control" placeholder="Landscape, City, Portrait" value="{{ old('category') }}" />
        </div>
        <div>
          <label for="cover">Cover (File)</label>
          <img id="cover_preview" src="" alt="Preview" style="display:none;width:120px;height:120px;object-fit:cover;border-radius:10px;border:1px solid #1f2937;background:#111827;margin:6px 0;" />
          <input id="cover" name="cover" type="file" accept="image/*" class="control" />
        </div>
      </div>
      <div>
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" class="control" rows="4" placeholder="Deskripsi singkat">{{ old('description') }}</textarea>
      </div>
      <div class="row" style="align-items:center;">
        <div>
          <label><input type="checkbox" name="is_published" value="1" {{ old('is_published')?'checked':'' }}> Published</label>
        </div>
        <div>
          <label><input type="checkbox" name="is_featured" value="1" {{ old('is_featured')?'checked':'' }}> Featured</label>
        </div>
      </div>
      <div>
        <label for="sort_order">Urutan</label>
        <input id="sort_order" name="sort_order" class="control" type="number" value="{{ old('sort_order',0) }}" />
      </div>
      <div style="margin-top:12px;">
        <button class="btn" type="submit">Simpan</button>
      </div>
    </form>
  </div>
  <script>
    (function(){
      const input = document.getElementById('cover');
      const img = document.getElementById('cover_preview');
      if(input){
        input.addEventListener('change', function(){
          const file = this.files && this.files[0];
          if(!file){ img.style.display='none'; img.src=''; return; }
          const url = URL.createObjectURL(file);
          img.src = url;
          img.style.display = 'block';
        });
      }
    })();
  </script>
</body>
</html>
