<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Koleksi - Rehan Gallery</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.ico" />
    <style>
        :root {
            --bg: #050816;
            --bg-soft: #0f172a;
            --primary: #38bdf8;
            --primary-soft: rgba(56, 189, 248, 0.12);
            --text: #e5e7eb;
            --muted: #9ca3af;
            --border: #1f2937;
            --card: #020617;
            --accent: #a855f7;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: radial-gradient(circle at top, #020617 0, #020617 50%, #000 100%);
            color: var(--text);
            min-height: 100vh;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .page {
            max-width: 1120px;
            margin: 0 auto;
            padding: 24px 20px 60px;
        }

        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-logo {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            background: conic-gradient(from 160deg, #38bdf8, #a855f7, #22c55e, #38bdf8);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-logo span {
            font-size: 18px;
            font-weight: 700;
            color: #020617;
        }

        .nav-title {
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .nav-links {
            display: flex;
            gap: 16px;
            font-size: 13px;
            color: var(--muted);
        }

        .nav-links a:hover {
            color: var(--text);
        }

        .btn {
            border-radius: 999px;
            padding: 7px 16px;
            font-size: 13px;
            border: 1px solid rgba(55,65,81,0.9);
            background: rgba(15,23,42,0.9);
            color: var(--muted);
            cursor: pointer;
        }

        .btn:hover {
            border-color: var(--primary);
            color: var(--text);
        }

        .hero-collection {
            margin-bottom: 28px;
        }

        .hero-kicker {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.16em;
            color: var(--muted);
            margin-bottom: 8px;
        }

        .hero-title {
            font-size: clamp(26px, 3vw, 32px);
            margin-bottom: 8px;
        }

        .hero-title span {
            background: linear-gradient(to right, #38bdf8, #a855f7);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero-subtitle {
            font-size: 13px;
            color: var(--muted);
            max-width: 520px;
        }

        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }

        .filter-pill {
            font-size: 11px;
            padding: 5px 10px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: rgba(15,23,42,0.96);
            color: var(--muted);
            cursor: pointer;
        }

        .filter-pill--active {
            border-color: rgba(56,189,248,0.7);
            background: rgba(56,189,248,0.12);
            color: #e0f2fe;
        }

        .collection-grid {
            margin-top: 26px;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .collection-card {
            position: relative;
            border-radius: 18px;
            overflow: hidden;
            background: radial-gradient(circle at top, #1f2937, #020617);
            border: 1px solid rgba(31,41,55,0.95);
            min-height: 150px;
            display: flex;
            flex-direction: column;
        }

        .collection-thumb {
            position: relative;
            flex: 1;
        }

        .collection-thumb::before {
            content: "";
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            background-image: var(--img);
            opacity: 0.9;
            mix-blend-mode: screen;
        }

        .collection-body {
            padding: 10px 12px 11px;
            border-top: 1px solid rgba(30,64,175,0.6);
            background: linear-gradient(to top, rgba(15,23,42,0.98), rgba(15,23,42,0.94));
            font-size: 11px;
        }

        .collection-label {
            color: var(--muted);
        }

        .collection-title {
            margin-top: 2px;
            font-size: 13px;
            font-weight: 500;
        }

        .collection-meta {
            margin-top: 6px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--muted);
        }

        .collection-meta span {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge {
            padding: 2px 8px;
            border-radius: 999px;
            border: 1px solid rgba(55,65,81,0.9);
            font-size: 10px;
            color: var(--muted);
        }

        .badge-primary {
            border-color: rgba(56,189,248,0.7);
            background: rgba(56,189,248,0.08);
            color: #e0f2fe;
        }

        .footer-top {
            margin-top: 30px;
            padding-top: 16px;
            border-top: 1px solid rgba(31,41,55,0.9);
            display: flex;
            justify-content: space-between;
            gap: 16px;
            font-size: 12px;
            color: var(--muted);
        }

        .footer-bottom {
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 11px;
            color: var(--muted);
        }

        .footer-links {
            display: flex;
            gap: 10px;
        }

        .footer-links a:hover {
            color: var(--text);
        }

        @media (max-width: 900px) {
            .collection-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .page {
                padding-inline: 16px;
            }

            .nav-links {
                display: none;
            }

            .collection-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .footer-top {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
<div class="page">
    <header class="nav">
        <div class="nav-left">
            <div class="nav-logo">
                <span>RG</span>
            </div>
            <div>
                <div class="nav-title">Rehan Gallery</div>
            </div>
        </div>
        <nav class="nav-links">
            <a href="/">Beranda</a>
            <a href="/gallery">Koleksi</a>
            <a href="/#about">Tentang</a>
            <a href="/#contact">Kontak</a>
            <a href="/login">Login</a>
            <a href="/register">Sign Up</a>
        </nav>
    </header>

    <section class="hero-collection">
        <div class="hero-kicker">Koleksi</div>
        <h1 class="hero-title">Koleksi <span>Terbaru</span></h1>
        <p class="hero-subtitle">Jelajahi kumpulan koleksi yang dipublikasikan. Klik kartu untuk melihat detail dan foto di dalamnya.</p>
    </section>

    <section>
        <form method="GET" action="{{ route('gallery.index') }}" style="margin-bottom:16px;display:flex;gap:10px;flex-wrap:wrap;align-items:center">
            <input type="text" name="q" value="{{ $q ?? request('q') }}" placeholder="Cari judul koleksi..." style="flex:1;min-width:220px;border:1px solid var(--border);background:#0f172a;color:var(--text);padding:8px 10px;border-radius:10px" />
            <select name="sort" style="border:1px solid var(--border);background:#0f172a;color:var(--text);padding:8px 10px;border-radius:10px">
                <option value="latest" {{ ($sort ?? request('sort'))=='latest'?'selected':'' }}>Terbaru</option>
                <option value="oldest" {{ ($sort ?? request('sort'))=='oldest'?'selected':'' }}>Terlama</option>
                <option value="name" {{ ($sort ?? request('sort'))=='name'?'selected':'' }}>Judul (A-Z)</option>
                <option value="featured" {{ ($sort ?? request('sort'))=='featured'?'selected':'' }}>Featured</option>
            </select>
            <button class="btn" type="submit">Terapkan</button>
        </form>
        <div class="collection-grid">
            @forelse(($collections ?? []) as $c)
                <a class="collection-card" href="{{ route('gallery.show', $c) }}">
                    <div class="collection-thumb" style="--img: url('{{ $c->cover_url ?? '' }}');"></div>
                    <div class="collection-body">
                        <div class="collection-title">{{ $c->title }}</div>
                        <div class="collection-meta">
                            <span>{{ $c->photos_count ?? ($c->photos->count() ?? 0) }} foto</span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="muted">Belum ada koleksi dipublikasikan.</div>
            @endforelse
        </div>
        <div style="margin-top:16px">
            @if(method_exists($collections,'links'))
                {{ $collections->links() }}
            @endif
        </div>
    </section>

    

    <footer class="footer-bottom">
        <span>© <span id="year"></span> Rehan Gallery. Koleksi foto.</span>
        <div class="footer-links">
            <a href="/">Kembali ke beranda</a>
        </div>
    </footer>
</div>

<script>
    document.getElementById('year').textContent = new Date().getFullYear();
</script>
</body>
</html>
