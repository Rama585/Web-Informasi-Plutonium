@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori: ' . $category->name)

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Form Edit Kategori</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Kategori *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name', $category->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="slug" class="form-label">Slug *</label>
                            <input type="text" class="form-control @error('slug') is-invalid @enderror"
                                   id="slug" name="slug" value="{{ old('slug', $category->slug) }}" required>
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Ubah slug dengan hati-hati, dapat mempengaruhi URL</small>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description" name="description" rows="4">{{ old('description', $category->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <div>
                                <button type="submit" class="btn btn-purple">
                                    <i class="bi bi-save"></i> Update Kategori
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Statistik Kategori</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold text-primary">{{ $category->posts_count }}</h2>
                        <p class="text-muted">Total Artikel</p>
                    </div>

                    <hr>

                    <h6>Artikel terbaru:</h6>
                    <ul class="list-unstyled">
                        @php
                            $recentPosts = $category->posts()->latest()->take(3)->get();
                        @endphp
                        @foreach($recentPosts as $post)
                            <li class="mb-2">
                                <a href="{{ route('admin.posts.edit', $post->id) }}" class="text-decoration-none">
                                    <i class="bi bi-file-text text-primary"></i> {{ Str::limit($post->title, 40) }}
                                </a>
                                <br>
                                <small class="text-muted">{{ $post->created_at->diffForHumans() }}</small>
                            </li>
                        @endforeach
                    </ul>

                    <hr>

                    <div class="d-grid gap-2">
                        <a href="{{ route('category', $category->slug) }}" target="_blank" class="btn btn-outline-primary">
                            <i class="bi bi-eye"></i> Lihat di Website
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
