@extends('layouts.app')

@section('title', 'LaravelBlog - Artikel Terbaru')

@section('content')
<div class="row">
    <div class="col-md-8">
        <h3 class="mb-4">Artikel Terbaru</h3>

        @forelse($posts as $post)
            <div class="card mb-3 p-3">
                <div class="card-body">
                    <span class="badge badge-category mb-2">{{ $post->category->name }}</span>
                    <h5 class="card-title">
                        <a href="{{ route('post.show', $post->slug) }}" class="text-decoration-none text-dark">
                            {{ $post->title }}
                        </a>
                    </h5>
                    <p class="card-text text-muted">
                        {{ Str::limit(strip_tags($post->body), 120) }}
                    </p>
                    <small class="text-secondary">
                        Oleh {{ $post->user->name }} &middot; {{ $post->created_at->diffForHumans() }}
                    </small>
                </div>
            </div>
        @empty
            <div class="card p-4 text-center text-muted">
                Belum ada artikel.
            </div>
        @endforelse

        <div class="mt-3">
            {{ $posts->links() }}
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3">
            <h5 class="mb-3">🏷️ Kategori</h5>
            <ul class="list-group list-group-flush">
                @foreach($categories as $category)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span>{{ $category->name }}</span>
                        <span class="badge bg-secondary rounded-pill">{{ $category->posts_count }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
