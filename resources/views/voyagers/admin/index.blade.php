<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Kartu — VOYAGERS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Kelola Data Kartu VOYAGERS</h2>
            <small class="text-muted">Data di sini otomatis tersinkron ke Web Katalog & REST API Unity</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('home') }}" class="btn btn-outline-secondary">Lihat Web Produk</a>
            <a href="{{ route('cards.create') }}" class="btn btn-primary">+ Tambah Kartu</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- TAB FILTER KATEGORI -->
    <ul class="nav nav-pills mb-3 gap-2">
        <li class="nav-item">
            <a class="nav-link {{ !request('category') ? 'active fw-bold' : 'bg-white text-dark border' }}"
               href="{{ route('cards.index') }}">
                Semua ({{ $totalAll }})
            </a>
        </li>
        @foreach($categories as $cat)
        <li class="nav-item">
            <a class="nav-link {{ request('category') == $cat->id ? 'active fw-bold' : 'bg-white text-dark border' }}"
               href="{{ route('cards.index', ['category' => $cat->id]) }}">
                {{ $cat->name }} ({{ $cat->cards_count }})
            </a>
        </li>
        @endforeach
    </ul>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Target AR</th>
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
                        <td class="fw-bold">{{ $card->name }}</td>
                        <td><span class="badge bg-info text-dark">{{ $card->category->name }}</span></td>
                        <td>{{ $card->point_or_coin }}</td>
                        <td style="max-width: 320px;">{{ $card->effect }}</td>
                        <td class="text-end">
                            <a href="{{ route('cards.edit', $card->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('cards.destroy', $card->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus kartu ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Belum ada kartu pada kategori ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>