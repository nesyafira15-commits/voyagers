<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kartu — VOYAGERS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width: 650px;">
    <h3 class="fw-bold mb-4">Edit Kartu: {{ $card->name }}</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('cards.update', $card->id) }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-bold">Kategori Kartu</label>
            <select name="category_id" class="form-select" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $card->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Nama Image Target Unity (Unik)</label>
            <input type="text" name="target_name" class="form-control" value="{{ old('target_name', $card->target_name) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Nama Kartu</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $card->name) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Nilai Koin / Poin</label>
            <input type="number" name="point_or_coin" class="form-control" value="{{ old('point_or_coin', $card->point_or_coin) }}">
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Deskripsi Efek / Misi</label>
            <textarea name="effect" rows="3" class="form-control" required>{{ old('effect', $card->effect) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Ganti Gambar Kartu (Opsional)</label>
            <input type="file" name="image" class="form-control">
        </div>
        <div class="d-flex justify-content-between">
            <a href="{{ route('cards.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-warning fw-bold">Update Kartu</button>
        </div>
    </form>
</div>
</body>
</html>