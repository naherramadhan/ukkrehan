<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Gallery Landing Page</title>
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
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI",
                sans-serif;
            background: radial-gradient(circle at top, #1e293b 0, #020617 45%, #000 100%);
            color: var(--text);
            line-height: 1.6;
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

        /* NAVBAR */
        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 40px;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-logo {
            width: 38px;
            height: 38px;
            border-radius: 999px;
            background: conic-gradient(from 160deg, #38bdf8, #a855f7, #22c55e, #38bdf8);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 24px rgba(56, 189, 248, 0.7);
        }

        .nav-logo span {
            font-weight: 700;
            font-size: 20px;
            color: #0b1020;
        }

        .nav-title {
            font-weight: 600;
            letter-spacing: 0.06em;
            font-size: 14px;
            text-transform: uppercase;
            color: var(--muted);
        }

        .nav-links {
            display: flex;
            gap: 18px;
            font-size: 14px;
            color: var(--muted);
        }

        .nav-links a {
            position: relative;
            padding-bottom: 2px;
        }

        .nav-links a::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 1px;
            background: linear-gradient(to right, var(--primary), var(--accent));
            transition: width 0.2s ease;
        }

        .nav-links a:hover {
            color: var(--text);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        /* HERO */
        .hero {
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr);
            gap: 36px;
            align-items: center;
            margin-bottom: 64px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 4px 10px;
            border-radius: 999px;
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(51, 65, 85, 0.9);
            margin-bottom: 16px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--muted);
        }

        .hero-badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 999px;
            background: #22c55e;
            box-shadow: 0 0 10px rgba(34, 197, 94, 0.8);
        }

        .hero-title {
            font-size: clamp(32px, 4vw, 40px);
            line-height: 1.1;
            margin-bottom: 12px;
        }

        .hero-title span {
            background: linear-gradient(to right, #38bdf8, #a855f7);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero-subtitle {
            font-size: 14px;
            color: var(--muted);
            max-width: 460px;
        }

        .hero-subtitle strong {
            color: #e5e7eb;
            font-weight: 500;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 24px;
        }

        .btn {
            border-radius: 999px;
            padding: 9px 18px;
            font-size: 13px;
            border: 1px solid transparent;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            background: none;
            color: inherit;
        }

        .btn-primary {
            background: radial-gradient(circle at top left, #38bdf8, #0ea5e9);
            border-color: rgba(56,189,248,0.5);
            color: #0b1020;
            font-weight: 600;
            box-shadow: 0 10px 30px rgba(56, 189, 248, 0.4);
        }

        .btn-primary:hover {
            filter: brightness(1.05);
            transform: translateY(-1px);
        }

        .btn-ghost {
            border-color: rgba(75, 85, 99, 0.9);
            background: rgba(15, 23, 42, 0.9);
            color: var(--muted);
        }

        .btn-ghost:hover {
            border-color: var(--primary);
            color: var(--text);
        }

        .btn-icon {
            font-size: 16px;
        }

        .hero-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 26px;
            font-size: 12px;
            color: var(--muted);
        }

        .hero-meta-item b {
            display: block;
            color: var(--text);
            font-size: 13px;
            margin-bottom: 2px;
        }

        .hero-right {
            position: relative;
        }

        .hero-card {
            position: relative;
            border-radius: 24px;
            background: radial-gradient(circle at top left, #1d283a, #020617);
            border: 1px solid rgba(51, 65, 85, 0.9);
            padding: 18px;
            box-shadow:
                0 30px 80px rgba(15, 23, 42, 0.9),
                0 0 0 1px rgba(15, 23, 42, 1);
            overflow: hidden;
        }

        .hero-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .hero-card-title {
            font-size: 13px;
            color: var(--muted);
        }

        .hero-card-title b {
            display: block;
            color: var(--text);
            font-size: 14px;
        }

        .hero-card-tags {
            display: flex;
            gap: 8px;
        }

        .tag {
            font-size: 10px;
            padding: 3px 8px;
            border-radius: 999px;
            border: 1px solid rgba(55, 65, 81, 0.9);
            color: var(--muted);
            background: rgba(15, 23, 42, 0.9);
        }

        .tag-primary {
            border-color: rgba(56,189,248,0.7);
            background: rgba(56, 189, 248, 0.08);
            color: #bae6fd;
        }

        .hero-photo-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 6px;
        }

        .hero-photo {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            background: linear-gradient(135deg, #38bdf8, #a855f7);
            height: 82px;
        }

        .hero-photo::after {
            content: "";
            position: absolute;
            inset: 1px;
            border-radius: 11px;
            background-size: cover;
            background-position: center;
            filter: grayscale(10%) contrast(1.02);
            mix-blend-mode: screen;
        }

        .hero-photo:nth-child(1)::after {
            background-image: linear-gradient(135deg, #020617, #0f172a);
        }
        .hero-photo:nth-child(2)::after {
            background-image: linear-gradient(135deg, #020617, #111827);
        }
        .hero-photo:nth-child(3)::after {
            background-image: linear-gradient(135deg, #020617, #020617);
        }
        .hero-photo:nth-child(4)::after {
            background-image: linear-gradient(135deg, #020617, #0b1120);
        }
        .hero-photo:nth-child(5)::after {
            background-image: linear-gradient(135deg, #020617, #030712);
        }
        .hero-photo:nth-child(6)::after {
            background-image: linear-gradient(135deg, #020617, #020617);
        }

        .hero-card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 14px;
            font-size: 11px;
            color: var(--muted);
        }

        .hero-card-footer span {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .hero-glow {
            position: absolute;
            inset: -40%;
            background: radial-gradient(circle at top, rgba(56,189,248,0.18), transparent 60%);
            opacity: 0.8;
            pointer-events: none;
        }

        /* GALLERY SECTION */
        .section {
            margin-bottom: 60px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 10px;
            margin-bottom: 20px;
        }

        .section-kicker {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: var(--muted);
        }

        .section-title {
            font-size: 22px;
            font-weight: 600;
        }

        .section-subtitle {
            font-size: 13px;
            color: var(--muted);
            max-width: 360px;
        }

        .pill {
            font-size: 11px;
            padding: 5px 10px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: rgba(15, 23, 42, 0.9);
            color: var(--muted);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
        }

        .gallery-item {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            background: radial-gradient(circle at top, #1f2937, #020617);
            border: 1px solid rgba(31, 41, 55, 0.9);
            min-height: 120px;
        }

        .gallery-thumb {
            position: relative;
            height: 100%;
        }

        .gallery-thumb::before {
            content: "";
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            background-image: var(--img);
            mix-blend-mode: screen;
            opacity: 0.9;
        }

        .gallery-item:nth-child(1) .gallery-thumb::before {
            background-image: url("https://images.pexels.com/photos/2837909/pexels-photo-2837909.jpeg?auto=compress&cs=tinysrgb&w=800");
        }
        .gallery-item:nth-child(2) .gallery-thumb::before {
            background-image: url("https://images.pexels.com/photos/2706379/pexels-photo-2706379.jpeg?auto=compress&cs=tinysrgb&w=800");
        }
        .gallery-item:nth-child(3) .gallery-thumb::before {
            background-image: url("https://images.pexels.com/photos/466685/pexels-photo-466685.jpeg?auto=compress&cs=tinysrgb&w=800");
        }
        .gallery-item:nth-child(4) .gallery-thumb::before {
            background-image: url("https://images.pexels.com/photos/918327/pexels-photo-918327.jpeg?auto=compress&cs=tinysrgb&w=800");
        }
        .gallery-item:nth-child(5) .gallery-thumb::before {
            background-image: url("https://images.pexels.com/photos/196667/pexels-photo-196667.jpeg?auto=compress&cs=tinysrgb&w=800");
        }
        .gallery-item:nth-child(6) .gallery-thumb::before {
            background-image: url("https://images.pexels.com/photos/290595/pexels-photo-290595.jpeg?auto=compress&cs=tinysrgb&w=800");
        }
        .gallery-item:nth-child(7) .gallery-thumb::before {
            background-image: url("https://images.pexels.com/photos/1590549/pexels-photo-1590549.jpeg?auto=compress&cs=tinysrgb&w=800");
        }
        .gallery-item:nth-child(8) .gallery-thumb::before {
            background-image: url("https://images.pexels.com/photos/1034662/pexels-photo-1034662.jpeg?auto=compress&cs=tinysrgb&w=800");
        }

        .gallery-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(15,23,42,0.95), transparent);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 12px 12px 10px;
            font-size: 11px;
        }

        .gallery-label {
            color: var(--muted);
        }

        .gallery-title {
            font-size: 13px;
            font-weight: 500;
        }

        .gallery-meta {
            margin-top: 4px;
            color: var(--muted);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 6px;
        }

        .gallery-meta span {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        /* ABOUT SECTION */
        .about-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr);
            gap: 26px;
        }

        .about-card {
            border-radius: 18px;
            padding: 18px 18px 16px;
            background: rgba(15, 23, 42, 0.98);
            border: 1px solid rgba(31, 41, 55, 1);
        }

        .about-text-main {
            font-size: 14px;
            color: var(--muted);
        }

        .about-text-main strong {
            color: var(--text);
        }

        .about-list {
            margin-top: 14px;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            font-size: 12px;
        }

        .about-item b {
            display: block;
            color: var(--text);
            margin-bottom: 2px;
        }

        .stats-row {
            display: flex;
            gap: 10px;
            margin-top: 10px;
            font-size: 11px;
            color: var(--muted);
        }

        .stat-pill {
            flex: 1;
            border-radius: 999px;
            border: 1px dashed rgba(55, 65, 81, 1);
            padding: 6px 10px;
            display: flex;
            justify-content: space-between;
        }

        .stat-pill b {
            color: var(--text);
        }

        .about-side-card {
            border-radius: 18px;
            padding: 16px 16px 14px;
            background: radial-gradient(circle at top, #0b1120, #020617);
            border: 1px solid rgba(31, 41, 55, 1);
            font-size: 12px;
            color: var(--muted);
        }

        .about-side-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .dot-row {
            display: flex;
            gap: 4px;
        }

        .dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
        }

        .dot.red { background: #f97373; }
        .dot.yellow { background: #facc15; }
        .dot.green { background: #4ade80; }

        .about-side-title {
            font-size: 11px;
            color: var(--muted);
        }

        .about-side-title b {
            color: var(--text);
        }

        .timeline {
            margin-top: 10px;
            display: grid;
            gap: 8px;
        }

        .timeline-item {
            display: flex;
            gap: 10px;
            align-items: flex-start;
        }

        .timeline-badge {
            margin-top: 3px;
            width: 10px;
            height: 10px;
            border-radius: 999px;
            background: radial-gradient(circle at top, #38bdf8, #0ea5e9);
            box-shadow: 0 0 12px rgba(56,189,248,0.7);
        }

        .timeline-content b {
            color: var(--text);
        }

        .timeline-content span {
            display: block;
            color: var(--muted);
            font-size: 11px;
        }

        /* CONTACT / FOOTER */
        .footer {
            border-top: 1px solid rgba(31, 41, 55, 1);
            padding-top: 20px;
            margin-top: 20px;
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr);
            gap: 20px;
            font-size: 12px;
            color: var(--muted);
        }

        .footer h3 {
            font-size: 15px;
            margin-bottom: 6px;
        }

        .footer-form {
            display: grid;
            gap: 8px;
        }

        .field-group {
            display: grid;
            gap: 6px;
        }

        .field-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .field-label {
            font-size: 11px;
            color: var(--muted);
        }

        .field-input,
        .field-textarea {
            width: 100%;
            border-radius: 10px;
            border: 1px solid rgba(31, 41, 55, 1);
            background: rgba(15, 23, 42, 0.98);
            padding: 7px 9px;
            font-size: 12px;
            color: var(--text);
            outline: none;
        }

        .field-input:focus,
        .field-textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 1px rgba(56, 189, 248, 0.5);
        }

        .field-textarea {
            resize: vertical;
            min-height: 70px;
        }

        .footer-meta {
            font-size: 11px;
            color: var(--muted);
        }

        .footer-meta span {
            display: block;
        }

        .footer-meta strong {
            color: var(--text);
        }

        .footer-bottom {
            margin-top: 12px;
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 11px;
        }

        .footer-links {
            display: flex;
            gap: 10px;
        }

        .footer-links a {
            color: var(--muted);
        }

        .footer-links a:hover {
            color: var(--text);
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .hero {
                grid-template-columns: minmax(0, 1fr);
            }

            .hero-right {
                order: -1;
            }

            .about-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .gallery-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .footer {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 640px) {
            .page {
                padding-inline: 16px;
            }

            .nav-links {
                display: none;
            }

            .hero {
                margin-bottom: 44px;
            }

            .section {
                margin-bottom: 46px;
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .gallery-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .about-list {
                grid-template-columns: minmax(0, 1fr);
            }

            .field-row {
                grid-template-columns: minmax(0, 1fr);
            }

            .hero-meta {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        /* Reveal animation */
        .reveal {opacity:0; transform: translateY(12px); transition: opacity .5s ease, transform .5s ease;}
        .reveal.show {opacity:1; transform: none;}
        .badge-corner{position:absolute;top:8px;left:8px;font-size:10px;padding:3px 8px;border-radius:999px;border:1px solid rgba(56,189,248,.7);background:rgba(56,189,248,.1);color:#e0f2fe}
    </style>
</head>
<body>
<div class="page">
    <!-- NAVBAR -->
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
            <a href="/gallery">Koleksi</a>
            <a href="/#about">Tentang</a>
            <a href="#contact">Kontak</a>
            <a href="/login">Login</a>
            <a href="/register">Sign Up</a>
        </nav>
    </header>

    <!-- HERO -->
    <section class="hero reveal" style="grid-template-columns: 1fr; text-align:left;">
        <div>
            <div class="hero-badge">
                <span class="hero-badge-dot"></span>
                Visual terbaik, setiap hari
            </div>
            <h1 class="hero-title" style="font-size:clamp(38px,6vw,56px);line-height:1.05;max-width:900px;">
                Cerita visual yang <span>menghidupkan</span> karya kamu.
            </h1>
            <p class="hero-subtitle" style="font-size:15px;max-width:640px;">
                Platform galeri modern untuk menampilkan fotografi dan artwork secara elegan.
                Fokus pada kualitas, performa, dan pengalaman yang menyenangkan.
            </p>

            <div class="hero-actions">
                <a class="btn btn-primary" href="/gallery">
                    Mulai Jelajah
                    <span class="btn-icon">➜</span>
                </a>
                <button class="btn btn-ghost" onclick="document.getElementById('contact').scrollIntoView({behavior:'smooth'})">
                    Kontak & Kolaborasi
                </button>
            </div>

            <div style="margin-top:26px;display:flex;gap:12px;flex-wrap:wrap;font-size:12px;color:var(--muted)">
                <span class="pill">Kualitas tinggi</span>
                <span class="pill">Responsif</span>
                <span class="pill">Siap publikasi</span>
            </div>

            <!-- subtle visual strip -->
            <div style="margin-top:28px;display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:8px">
                <div style="height:58px;border-radius:12px;background:linear-gradient(135deg,#38bdf8,#a855f7);"></div>
                <div style="height:58px;border-radius:12px;background:linear-gradient(135deg,#a855f7,#22c55e);"></div>
                <div style="height:58px;border-radius:12px;background:linear-gradient(135deg,#22c55e,#38bdf8);"></div>
                <div style="height:58px;border-radius:12px;background:linear-gradient(135deg,#38bdf8,#0ea5e9);"></div>
                <div style="height:58px;border-radius:12px;background:linear-gradient(135deg,#0ea5e9,#a855f7);"></div>
                <div style="height:58px;border-radius:12px;background:linear-gradient(135deg,#a855f7,#38bdf8);"></div>
            </div>
        </div>
    </section>

    <!-- FEATURED PREVIEW -->
    <section class="section reveal" aria-label="Featured Collections">
        <div class="section-header">
            <div>
                <div class="section-kicker">Featured</div>
                <h2 class="section-title">Koleksi Pilihan</h2>
                <p class="section-subtitle">Cuplikan grid sederhana. Lihat semua koleksi di halaman Gallery.</p>
            </div>
            <a href="/gallery" class="pill">Lihat semua →</a>
        </div>
        <div class="gallery-grid">
            @forelse(($featured ?? []) as $c)
                <a href="{{ route('gallery.show', $c) }}" class="gallery-item">
                    <div class="gallery-thumb" style="--img:url('{{ $c->cover_url ?? '' }}')"></div>
                    <div class="gallery-overlay">
                        @if($c->is_featured)
                            <span class="badge-corner">Featured</span>
                        @endif
                        <div class="gallery-title">{{ $c->title }}</div>
                        <div class="gallery-meta">
                            <span>{{ $c->photos_count }} foto</span>
                            <span>›</span>
                        </div>
                    </div>
                </a>
            @empty
                <a href="/gallery" class="gallery-item"><div class="gallery-thumb"></div><div class="gallery-overlay"><div class="gallery-title">Landscape</div><div class="gallery-meta"><span>lihat</span><span>›</span></div></div></a>
                <a href="/gallery" class="gallery-item"><div class="gallery-thumb"></div><div class="gallery-overlay"><div class="gallery-title">City</div><div class="gallery-meta"><span>lihat</span><span>›</span></div></div></a>
                <a href="/gallery" class="gallery-item"><div class="gallery-thumb"></div><div class="gallery-overlay"><div class="gallery-title">Portrait</div><div class="gallery-meta"><span>lihat</span><span>›</span></div></div></a>
                <a href="/gallery" class="gallery-item"><div class="gallery-thumb"></div><div class="gallery-overlay"><div class="gallery-title">BW</div><div class="gallery-meta"><span>lihat</span><span>›</span></div></div></a>
                <a href="/gallery" class="gallery-item"><div class="gallery-thumb"></div><div class="gallery-overlay"><div class="gallery-title">Nature</div><div class="gallery-meta"><span>lihat</span><span>›</span></div></div></a>
                <a href="/gallery" class="gallery-item"><div class="gallery-thumb"></div><div class="gallery-overlay"><div class="gallery-title">Studio</div><div class="gallery-meta"><span>lihat</span><span>›</span></div></div></a>
                @auth
                    @if (auth()->user()->is_admin ?? false)
                        <div style="grid-column: 1 / -1; margin-top:10px;">
                            <a href="{{ route('admin.collections.create') }}" class="btn btn-primary">Buat Koleksi Baru</a>
                        </div>
                    @endif
                @endauth
            @endforelse
        </div>
    </section>

    <!-- ABOUT -->
    <section class="section reveal" id="about">
        <div class="section-header">
            <div>
                <div class="section-kicker">About</div>
                <h2 class="section-title">Tentang Rehan Gallery</h2>
                <p class="section-subtitle">
                    Dibangun untuk fotografer, kreator, dan brand yang ingin menampilkan karya
                    secara profesional, dengan pengalaman browsing yang halus dan fokus.
                </p>
            </div>
        </div>

        <div class="about-grid">
            <div class="about-card">
                <p class="about-text-main">
                    <strong>Rehan Gallery</strong> adalah landing page yang dapat kamu gunakan sebagai
                    basis portfolio online. Layout responsif, fokus pada visual, dan mudah
                    disesuaikan dengan style fotografi atau brand kamu.
                </p>

                <div class="about-list">
                    <div class="about-item">
                        <b>Fokus pada visual</b>
                        Grid dan kartu gallery dirancang agar gambar tetap dominan, dengan teks
                        pendukung yang minimal.
                    </div>
                    <div class="about-item">
                        <b>Clean & modern</b>
                        Palet warna gelap modern dengan aksen biru & ungu, cocok untuk mood gallery
                        yang sinematik.
                    </div>
                    <div class="about-item">
                        <b>Siap diintegrasi</b>
                        Mudah dihubungkan ke backend atau CMS jika suatu saat kamu ingin
                        membuat sistem upload dinamis.
                    </div>
                    <div class="about-item">
                        <b>Mobile friendly</b>
                        Desain responsif sehingga enak dilihat di smartphone, tablet, maupun desktop.
                    </div>
                </div>

                <div class="stats-row">
                    <div class="stat-pill">
                        <span>Collection siap</span>
                        <b>8+</b>
                    </div>
                    <div class="stat-pill">
                        <span>Detik hingga load</span>
                        <b>Ringan</b>
                    </div>
                </div>
            </div>

            <aside class="about-side-card">
                <div class="about-side-header">
                    <div class="dot-row">
                        <span class="dot red"></span>
                        <span class="dot yellow"></span>
                        <span class="dot green"></span>
                    </div>
                    <div class="about-side-title">
                        Panel info
                        <b>Penggunaan cepat</b>
                    </div>
                </div>

                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-badge"></div>
                        <div class="timeline-content">
                            <b>1. Ganti identitas brand</b>
                            <span>
                                Cari teks "Rehan Gallery" dan ubah sesuai nama studio / brand kamu.
                            </span>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-badge"></div>
                        <div class="timeline-content">
                            <b>2. Ubah koleksi gambar</b>
                            <span>
                                Di bagian CSS, ganti URL gambar dengan link foto kamu sendiri.
                            </span>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-badge"></div>
                        <div class="timeline-content">
                            <b>3. Sesuaikan teks seri</b>
                            <span>
                                Ubah judul dan deskripsi koleksi agar sesuai dengan tema pemotretan.
                            </span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <!-- CONTACT / FOOTER -->
    <footer class="footer reveal" id="contact">
        <div>
            <h3>Siap bekerja sama?</h3>
            <p>
                Isi form singkat di sebelah kanan untuk permintaan pemotretan, lisensi
                penggunaan gambar, atau kolaborasi kreatif lainnya.
            </p>
            <div class="footer-meta" style="margin-top: 12px;">
                <span><strong>Email contoh:</strong> hello@rehan-gallery.com</span>
                <span><strong>Instagram:</strong> @rehan.gallery</span>
            </div>
        </div>

        <form class="footer-form" onsubmit="event.preventDefault(); alert('Form ini hanya contoh. Integrasikan dengan backend/email sesuai kebutuhan kamu.');">
            <div class="field-group">
                <div class="field-row">
                    <div>
                        <label class="field-label" for="name">Nama</label>
                        <input class="field-input" id="name" type="text" placeholder="Nama kamu" />
                    </div>
                    <div>
                        <label class="field-label" for="email">Email</label>
                        <input class="field-input" id="email" type="email" placeholder="email@contoh.com" />
                    </div>
                </div>
                <div>
                    <label class="field-label" for="subject">Jenis permintaan</label>
                    <input class="field-input" id="subject" type="text" placeholder="Pemotretan, lisensi, kolaborasi, dll" />
                </div>
                <div>
                    <label class="field-label" for="message">Pesan</label>
                    <textarea class="field-textarea" id="message" placeholder="Tuliskan detail singkat kebutuhan kamu di sini..."></textarea>
                </div>
            </div>
            <button class="btn btn-primary" type="submit" style="align-self:flex-start;">
                Kirim pesan
            </button>
        </form>

        <div class="footer-bottom">
            <span>© <span id="year"></span> Rehan Gallery. All rights reserved.</span>
            <div class="footer-links">
                <a href="#" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;">Kembali ke atas</a>
                <a href="/gallery">Gallery</a>
            </div>
        </div>
    </footer>
</div>

<script>
    document.getElementById('year').textContent = new Date().getFullYear();
    // IntersectionObserver for reveal animations
    const io = new IntersectionObserver((entries)=>{
        entries.forEach(e=>{ if(e.isIntersecting){ e.target.classList.add('show'); io.unobserve(e.target); } });
    },{threshold:0.12});
    document.querySelectorAll('.reveal').forEach(el=>io.observe(el));
</script>
</body>
</html>