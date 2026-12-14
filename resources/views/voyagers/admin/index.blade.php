<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Kartu — VOYAGERS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #0b2538;
            color: #f7eedc;
        }
        .font-cinzel { font-family: 'Cinzel', serif; }
        .parchment-table-box {
            background: #f7eedc;
            color: #3e2723;
            border: 3px solid #6d4c41;
            border-radius: 14px;
            overflow: hidden;
        }
        .btn-gold {
            background: linear-gradient(135deg, #f3c64f, #d4a017);
            color: #3e2723;
            border: 2px solid #3e2723;
            font-weight: 700;
        }
        .admin-pills .nav-link {
            color: #f7eedc;
            border: 1px solid rgba(212, 160, 23, 0.45);
            background: rgba(255,255,255,0.06);
        }
        .admin-pills .nav-link.active {
            background: #f3c64f;
            color: #3e2723;
            font-weight: 700;
            border-color: #3e2723;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <span class="badge bg-warning text-dark mb-1">Ruang Kendali Kapten</span>
            <h2 class="font-cinzel fw-bold text-warning mb-0">Kelola Data Kartu VOYAGERS</h2>
            <small class="text-light opacity-75">Tersinkron langsung dengan Web Katalog & REST API Unity</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('home') }}" class="btn btn-outline-light">Lihat Web Produk</a>
            <a href="{{ route('cards.create') }}" class="btn btn-gold">+ Tambah Kartu</a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-outline-danger">Logout</button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success fw-semibold">{{ session('success') }}</div>
    @endif

    <!-- TAB FILTER KATEGORI -->
    <ul class="nav nav-pills admin-pills mb-3 gap-2">
        <li class="nav-item">
            <a class="nav-link {{ !request('category') ? 'active' : '' }}" href="{{ route('cards.index') }}">
                Semua ({{ $totalAll }})
            </a>
        </li>
        @foreach($categories as $cat)
        <li class="nav-item">
            <a class="nav-link {{ request('category') == $cat->id ? 'active' : '' }}"
               href="{{ route('cards.index', ['category' => $cat->id]) }}">
                {{ $cat->name }} ({{ $cat->cards_count }})
            </a>
        </li>
        @endforeach
    </ul>

    <div class="parchment-table-box shadow-lg">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #3e2723; color: #f3c64f;">
                    <tr>
                        <th>Target AR</th>
                        <th>Gambar</th>
                        <th>Nama Kartu</th>
                        <th>Kategori</th>
                        <th>Koin/Poin</th>
                        <th>Efek</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cards as $card)
                    <tr>
                        <td><span class="badge bg-danger">{{ $card->target_name }}</span></td>
                        <td>
                            @if($card->image)
                                <img src="{{ asset('storage/' . $card->image) }}" width="48" height="48" class="rounded border border-secondary" style="object-fit: cover;">
                            @else
                                <span class="badge bg-secondary">No Img</span>
                            @endif
                        </td>
                        <td class="fw-bold">{{ $card->name }}</td>
                        <td><span class="badge bg-dark text-warning">{{ $card->category->name }}</span></td>
                        <td class="fw-bold">{{ $card->point_or_coin }}</td>
                        <td style="max-width: 320px;">{{ $card->effect }}</td>
                        <td class="text-end">
                            <a href="{{ route('cards.edit', $card->id) }}" class="btn btn-sm btn-warning fw-semibold">Edit</a>
                            <form action="{{ route('cards.destroy', $card->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus kartu ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada kartu pada kategori ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>