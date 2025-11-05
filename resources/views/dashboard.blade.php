@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">Dashboard User</h2>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    </div>

    <div class="alert alert-success">
        Halo, <strong>{{ Auth::user()->name }}</strong>! Selamat datang di Website Baca Buku 
    </div>

    <div class="row g-4 mt-4">
        <!-- Kartu 1 -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5 class="card-title text-primary fw-bold">📚 Data Buku</h5>
                    <p class="card-text text-muted">Lihat dan kelola daftar buku yang tersedia.</p>
                    <a href="#" class="
