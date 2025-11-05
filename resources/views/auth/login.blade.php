@extends('layouts.app')

@section('content')
<h2 class="auth-title mb-4">Login</h2>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('login') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required autofocus>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">Masuk</button>

    <div class="text-center mt-3">
        <p>Belum punya akun? <a href="{{ route('register.form') }}">Daftar di sini</a></p>
    </div>
</form>
@endsection
