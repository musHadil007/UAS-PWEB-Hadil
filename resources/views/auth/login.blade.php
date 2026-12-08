@extends('layouts.app')

@section('title', 'Login - LaravelBlog')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card p-4">
            <h4 class="mb-3 text-center">Login</h4>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Masuk</button>
            </form>

            <p class="text-center mt-3 mb-2 small">
                Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
            </p>
            <div class="alert alert-light border small text-muted mb-0">
                Demo — Admin: <code>admin@blog.com</code> / <code>password</code><br>
                User: <code>user@blog.com</code> / <code>password</code>
            </div>
        </div>
    </div>
</div>
@endsection
