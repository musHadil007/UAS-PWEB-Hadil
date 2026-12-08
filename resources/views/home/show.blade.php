@extends('layouts.app')

@section('title', $post->title . ' - LaravelBlog')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card p-4">
            <div class="mb-2">
                <span class="badge badge-category">{{ $post->category->name }}</span>
            </div>
            <h2 class="mb-2">{{ $post->title }}</h2>
            <p class="text-muted small mb-4">
                Oleh <strong>{{ $post->user->name }}</strong> &middot; {{ $post->created_at->format('d M Y') }}
            </p>
            <div style="line-height: 1.9;">
                {!! nl2br(e($post->body)) !!}
            </div>
            <hr class="my-4">
            <div>
                <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
            </div>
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
