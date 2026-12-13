<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VOYAGERS — AR Maritime Board Game</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #0d1b2a; color: #e0e1dd; }
        .hero { background: linear-gradient(135deg, #1b263b 0%, #0d1b2a 100%); border-bottom: 2px solid #d4a373; }
        .gold-text { color: #e9c46a; }
        .card-voyager { background-color: #1b263b; border: 1px solid #415a77; color: #e0e1dd; }
        .badge-target { background-color: #e76f51; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark border-bottom border-secondary sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold gold-text" href="{{ route('home') }}">⚓ VOYAGERS AR</a>
        <div class="d-flex gap-2">
            <a href="#sinopsis" class="btn btn-sm btn-outline-light">Sinopsis</a>
            <a href="#guide" class="btn btn-sm btn-outline-light">Game Guide</a>
            <a href="#katalog" class="btn btn-sm btn-outline-light">Katalog Kartu</a>
            <a href="{{ route('cards.index') }}" class="btn btn-sm btn-warning fw-bold">Kelola Kartu (Admin)</a>
        </div>
    </div>
</nav>

<!-- HERO & SINOPSIS -->
<section id="sinopsis" class="hero py-5 text-center">
    <div class="container py-3">
        <span class="badge bg-warning text-dark mb-2">Interactive AR Board Game</span>
        <h1 class="display-4 fw-bold gold-text">VOYAGERS</h1>
        <p class="lead mx-auto mt-3" style="max-width: 750px; white-space: pre-line;">
            {{ $guides['Sinopsis'][0]->content ?? '' }}
        </p>
        <div class="mt-4">
            <a href="#katalog" class="btn btn-warning btn-lg fw-bold me-2">Jelajahi Kartu AR</a>
            <a href="#guide" class="btn btn-outline-light btn-lg">Baca Aturan Main</a>
        </div>
    </div>
</section>

<!-- GAME GUIDE -->
<section id="guide" class="container py-5">
    <h2 class="text-center fw-bold gold-text mb-4">📜 Panduan Permainan (Game Guide)</h2>
    <div class="row g-4">
        @foreach(['Setup', 'Movement', 'Checkpoints', 'Scoring'] as $sec)
            @if(isset($guides[$sec]))
                @foreach($guides[$sec] as $item)
                <div class="col-md-6">
                    <div class="card card-voyager h-100 p-3">
                        <div class="card-body">
                            <span class="badge bg-info text-dark mb-2">{{ $item->section }}</span>
                            <h5 class="card-title gold-text fw-bold">{{ $item->title }}</h5>
                            <p class="card-text mt-2" style="white-space: pre-line;">{{ $item->content }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            @endif
        @endforeach
    </div>
</section>

<!-- KATALOG KARTU & AR MARKERS -->
<section id="katalog" class="container py-5 border-top border-secondary">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold gold-text mb-1">🃏 Katalog Kartu & Target AR</h2>
            <p class="text-secondary mb-0">Pindai kartu fisik menggunakan aplikasi AR Voyagers untuk memunculkan efek 3D.</p>
        </div>
        <!-- Filter Kategori -->
        <div class="d-flex gap-2 mt-2 mt-md-0">
            <a href="{{ route('home') }}#katalog" class="btn btn-sm {{ !request('category') ? 'btn-warning' : 'btn-outline-light' }}">Semua</a>
            @foreach($categories as $cat)
                <a href="{{ route('home', ['category' => $cat->id]) }}#katalog"
                   class="btn btn-sm {{ request('category') == $cat->id ? 'btn-warning' : 'btn-outline-light' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="row g-4">
        @foreach($cards as $card)
        <div class="col-md-4 col-lg-3">
            <div class="card card-voyager h-100">
                @if($card->image)
                    <img src="{{ asset('storage/' . $card->image) }}" class="card-img-top" alt="{{ $card->name }}" style="height: 200px; object-fit: cover;">
                @else
                    <div class="bg-dark d-flex align-items-center justify-content-center" style="height: 200px;">
                        <span class="text-secondary">AR Target: {{ $card->target_name }}</span>
                    </div>
                @endif
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-primary">{{ $card->category->name }}</span>
                        <span class="badge badge-target">AR: {{ $card->target_name }}</span>
                    </div>
                    <h5 class="card-title gold-text fw-bold">{{ $card->name }}</h5>
                    <p class="card-text small flex-grow-1">{{ $card->effect }}</p>
                    @if($card->point_or_coin > 0)
                        <div class="mt-2 pt-2 border-top border-secondary small fw-bold text-warning">
                            Nilai Koin / Poin: +{{ $card->point_or_coin }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<footer class="text-center py-4 border-top border-secondary text-secondary small">
    VOYAGERS Board Game & AR Companion — Powered by Laravel REST API & Unity
</footer>

</body>
</html>