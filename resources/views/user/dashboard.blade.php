@extends('layouts.app')

@section('title', 'Dashboard User - LaravelBlog')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4 text-center">
            <h3 class="mb-3">Selamat datang, {{ auth()->user()->name }}! 👋</h3>
            <p class="text-muted mb-4">
                Kamu login sebagai User. Kamu bisa membaca semua artikel yang tersedia.
            </p>
            <div>
                <a href="{{ route('home') }}" class="btn btn-primary">📰 Lihat Semua Artikel</a>
            </div>
        </div>
    </div>
</div>
@endsection
