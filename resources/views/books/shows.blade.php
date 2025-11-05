@extends('layouts.app')
@section('content')
<div class="container mt-4">
  <div class="card">
    <div class="card-header bg-primary text-white">
      Detail Buku
    </div>
    <div class="card-body">
      <h4>{{ $book->title }}</h4>
      <p><strong>Penulis:</strong> {{ $book->author }}</p>
      <p><strong>Deskripsi:</strong> {{ $book->description }}</p>
      <a href="{{ route('books.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
  </div>
</div>
@endsection
