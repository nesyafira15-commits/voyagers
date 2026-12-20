<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VOYAGERS — Nusantara Maritime AR Board Game</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sea-deep: #091f2f;
            --sea-teal: #134e6f;
            --sea-cerulean: #1e6f9f;
            --parchment-light: #f7eedc;
            --parchment-mid: #ead7b7;
            --wood-dark: #3e2723;
            --wood-border: #6d4c41;
            --gold-accent: #f4c859;
            --gold-bright: #f3c64f;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--sea-deep);
            color: var(--parchment-light);
            background-image: radial-gradient(circle at 20% 20%, rgba(30, 111, 159, 0.25) 0%, transparent 50%),
                              radial-gradient(circle at 80% 70%, rgba(19, 78, 111, 0.3) 0%, transparent 50%);
        }
        h1, h2, h3, .font-cinzel { font-family: 'Cinzel', serif; }

        /* Navbar */
        .navbar-voyagers {
            background: rgba(11, 37, 56, 0.92);
            backdrop-filter: blur(8px);
            border-bottom: 2px solid var(--gold-accent);
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(180deg, #3682ae 0%, #0b2538 100%);
            border-bottom: 3px solid var(--wood-border);
            position: relative;
            overflow: hidden;
        }
        .ship-showcase {
            max-width: 580px;
            filter: drop-shadow(0 18px 25px rgba(0, 0, 0, 0.55));
            animation: floatShip 4.5s ease-in-out infinite;
        }
        @keyframes floatShip {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        /* Parchment Box Style */
        .parchment-panel {
            background: linear-gradient(145deg, var(--parchment-light), var(--parchment-mid));
            color: var(--wood-dark);
            border: 3px solid var(--wood-border);
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35), inset 0 0 24px rgba(139, 90, 43, 0.18);
        }

        /* Guide Tabs */
        .guide-pills .nav-link {
            font-family: 'Cinzel', serif;
            font-weight: 700;
            color: var(--parchment-light);
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(212, 160, 23, 0.4);
            border-radius: 10px;
            padding: 10px 20px;
            transition: all 0.2s;
        }
        .guide-pills .nav-link.active, .guide-pills .nav-link:hover {
            background: linear-gradient(135deg, var(--gold-bright), var(--gold-accent));
            color: var(--wood-dark);
            border-color: var(--wood-dark);
        }

        /* Card Item */
        .voyager-card {
            background: linear-gradient(160deg, var(--parchment-light), var(--parchment-mid));
            color: var(--wood-dark);
            border: 3px solid var(--wood-border);
            border-radius: 14px;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            overflow: hidden;
        }
        .voyager-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 28px rgba(212, 160, 23, 0.28);
            border-color: var(--gold-bright);
        }
        .card-img-wrapper {
            background: radial-gradient(circle, #1e6f9f 0%, #0b2538 100%);
            height: 210px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 2px solid var(--wood-border);
            position: relative;
        }
        .btn-gold {
            background: linear-gradient(135deg, var(--gold-bright), var(--gold-accent));
            color: var(--wood-dark);
            border: 2px solid var(--wood-dark);
            font-weight: 700;
        }
        .btn-gold:hover {
            background: var(--gold-bright);
            color: #000;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-voyagers sticky-top py-3">
    <div class="container">
        <a class="navbar-brand font-cinzel fw-bold fs-4 text-warning" href="{{ route('home') }}">
            🧭 VOYAGERS
        </a>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <a href="#sinopsis" class="btn btn-sm btn-outline-light">Sinopsis</a>
            <a href="#guide" class="btn btn-sm btn-outline-light">Game Guide</a>
            <a href="#katalog" class="btn btn-sm btn-outline-light">Katalog Kartu</a>
            <a href="{{ route('ar.scanner') }}" class="btn btn-sm btn-warning fw-bold">📷 Scan AR</a>
            @auth
                <a href="{{ route('cards.index') }}" class="btn btn-sm btn-gold">Dashboard Admin</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-warning">Login Admin</a>
            @endauth
        </div>
    </div>
</nav>

<!-- HERO & SINOPSIS -->
<section id="sinopsis" class="hero-section py-5">
    <div class="container py-3">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark px-3 py-2 mb-3 fw-bold">⚓ Nusantara AR Board Game</span>
                <h1 class="display-4 fw-bold text-warning mb-3">Taklukkan Samudra, Rebut Lima Artefak</h1>
                <div class="parchment-panel p-4 mt-3">
                    <h5 class="font-cinzel fw-bold mb-2">📜 Kisah Pelayaran</h5>
                    <p class="mb-0" style="white-space: pre-line; line-height: 1.7;">{{ $guides['Sinopsis'][0]->content ?? '' }}</p>
                </div>
                <div class="mt-4 d-flex flex-wrap gap-3">
                    <a href="#katalog" class="btn btn-gold btn-lg px-4">Jelajahi Kartu AR</a>
                    <a href="#guide" class="btn btn-outline-light btn-lg px-4">Pelajari Aturan Main</a>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <img src="{{ asset('storage/images/hero-ship.png') }}"
                     onerror="this.style.display='none'"
                     alt="Kapal Voyagers"
                     class="img-fluid ship-showcase rounded-4">
            </div>
        </div>
    </div>
</section>

<!-- GAME GUIDE (INTERACTIVE TABS) -->
<section id="guide" class="container py-5">
    <div class="text-center mb-4">
        <span class="text-warning fw-semibold text-uppercase small">Buku Panduan Kapten</span>
        <h2 class="fw-bold text-warning mt-1">Aturan & Mekanik Permainan</h2>
    </div>

    <ul class="nav nav-pills justify-content-center guide-pills gap-2 mb-4" id="guideTab" role="tablist">
        @foreach(['Setup', 'Movement', 'Checkpoints', 'Scoring', 'Battle' , 'Cards'] as $idx => $sec)
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $idx === 0 ? 'active' : '' }}"
                        id="tab-{{ $sec }}"
                        data-bs-toggle="pill"
                        data-bs-target="#pane-{{ $sec }}"
                        type="button" role="tab">
                    {{ $sec }}
                </button>
            </li>
        @endforeach
    </ul>

    <div class="tab-content mx-auto" style="max-width: 850px;">
        @foreach(['Setup', 'Movement', 'Checkpoints', 'Scoring', 'Battle','Cards'] as $idx => $sec)
            <div class="tab-pane fade {{ $idx === 0 ? 'show active' : '' }}" id="pane-{{ $sec }}" role="tabpanel">
                @if(isset($guides[$sec]))
                    @foreach($guides[$sec] as $item)
                    <div class="parchment-panel p-4 p-md-5">
                        <span class="badge bg-dark text-warning mb-2">{{ $item->section }}</span>
                        <h3 class="fw-bold mb-3">{{ $item->title }}</h3>
                        <p class="mb-0 fs-6" style="white-space: pre-line; line-height: 1.8;">{{ $item->content }}</p>
                    </div>
                    @endforeach
                @endif
            </div>
        @endforeach
    </div>
</section>

<!-- KATALOG KARTU & TARGET AR -->
<section id="katalog" class="container py-5 border-top border-secondary">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
        <div>
            <span class="text-warning fw-semibold text-uppercase small">Database Terintegrasi Unity AR</span>
            <h2 class="fw-bold text-warning mb-1">Katalog Kartu & Artefak</h2>
            <p class="text-light opacity-75 mb-0">Arahkan kamera aplikasi AR Voyagers ke kartu untuk memunculkan efek 3D.</p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('home') }}#katalog"
               class="btn btn-sm {{ !request('category') ? 'btn-gold' : 'btn-outline-light' }}">
               Semua Kartu
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('home', ['category' => $cat->id]) }}#katalog"
                   class="btn btn-sm {{ request('category') == $cat->id ? 'btn-gold' : 'btn-outline-light' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="row g-4">
        @foreach($cards as $card)
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="voyager-card h-100 d-flex flex-column">
                <div class="card-img-wrapper">
                    @if($card->image)
                        <img src="{{ asset('storage/' . $card->image) }}" alt="{{ $card->name }}" class="w-100 h-100" style="object-fit: cover;">
                    @else
                        <div class="text-center px-3">
                            <div class="fs-1 mb-1">🃏</div>
                            <span class="badge bg-dark text-warning">Marker: {{ $card->target_name }}</span>
                        </div>
                    @endif
                    <span class="badge bg-danger position-absolute top-0 end-0 m-2 shadow">AR: {{ $card->target_name }}</span>
                </div>

                <div class="p-3 d-flex flex-column flex-grow-1">
                    <div class="mb-2">
                        <span class="badge bg-dark text-warning">{{ $card->category->name }}</span>
                    </div>
                    <h5 class="font-cinzel fw-bold mb-2">{{ $card->name }}</h5>
                    <p class="small flex-grow-1 mb-3" style="line-height: 1.55;">{{ $card->effect }}</p>

                    @if($card->point_or_coin > 0)
                        <div class="pt-2 border-top border-dark-subtle fw-bold small d-flex justify-content-between">
                            <span>Nilai Bonus:</span>
                            <span class="text-success">+{{ $card->point_or_coin }} Koin / Poin</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<footer class="text-center py-4 mt-4 border-top border-secondary text-light opacity-75 small">
    ⚓ VOYAGERS Board Game & AR Companion — Laravel MVC, REST API & Unity
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>