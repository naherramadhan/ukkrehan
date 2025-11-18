<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin · Koleksi</title>
    <style>
        body{font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:#0b1120;color:#e5e7eb;margin:0}
        a{color:#93c5fd;text-decoration:none}
        .bar{display:flex;justify-content:space-between;align-items:center;padding:12px 16px;border-bottom:1px solid #1f2937}
        .wrap{max-width:1100px;margin:0 auto;padding:16px}
        table{width:100%;border-collapse:collapse;border:1px solid #1f2937}
        th,td{padding:8px 10px;border-bottom:1px solid #1f2937;font-size:14px}
        .btn{display:inline-block;border:1px solid rgba(56,189,248,.6);background:radial-gradient(circle at top left,#38bdf8,#0ea5e9);color:#020617;border-radius:999px;padding:6px 10px;font-weight:700}
        .muted{color:#9ca3af}
        form{display:inline}
    </style>
</head>
<body>
    <div class="bar">
        <div>Admin · Koleksi</div>
        <div>
            <a class="btn" href="{{ route('admin.collections.create') }}">Tambah Koleksi</a>
            <a class="btn" href="{{ route('admin.dashboard') }}" style="margin-left:8px;">Dashboard</a>
        </div>
    </div>
    <div class="wrap">
        @if (session('ok'))
            <div class="muted">{{ session('ok') }}</div>
        @endif
        <table>
            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Published</th>
                    <th>Featured</th>
                    <th>Urutan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($collections as $c)
                    <tr>
                        <td>
                            @if ($c->cover_url)
                                <img src="{{ $c->cover_url }}" alt="{{ $c->title }}" style="width:56px;height:56px;object-fit:cover;border-radius:8px;border:1px solid #1f2937;background:#111827" />
                            @else
                                <span class="muted">-</span>
                            @endif
                        </td>
                        <td>{{ $c->title }}</td>
                        <td class="muted">{{ $c->category }}</td>
                        <td>{{ $c->is_published ? 'Ya' : 'Tidak' }}</td>
                        <td>{{ $c->is_featured ? 'Ya' : 'Tidak' }}</td>
                        <td>{{ $c->sort_order }}</td>
                        <td>
                            <a href="{{ route('admin.collections.edit', $c) }}">Edit</a>
                            · <a href="{{ route('admin.collections.photos.manage', $c) }}">Foto</a>
                            · <form method="POST" action="{{ route('admin.collections.destroy', $c) }}" onsubmit="return confirm('Hapus koleksi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" style="background:none;border:none;color:#fca5a5;cursor:pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted">Belum ada koleksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
