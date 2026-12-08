@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card p-3">
            <div class="text-muted small">Total Artikel</div>
            <h2 class="fw-bold mb-0">{{ $totalPosts }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3">
            <div class="text-muted small">Total Kategori</div>
            <h2 class="fw-bold mb-0">{{ $totalCategories }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3">
            <div class="text-muted small">Total User</div>
            <h2 class="fw-bold mb-0">{{ $totalUsers }}</h2>
        </div>
    </div>
</div>

<div class="card p-3">
    <h5 class="mb-3">Artikel Terbaru</h5>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($latestPosts as $post)
                    <tr>
                        <td>{{ $post->title }}</td>
                        <td><span class="badge bg-primary">{{ $post->category->name }}</span></td>
                        <td>{{ $post->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Belum ada artikel.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
