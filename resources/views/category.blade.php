@extends('layouts.app')

@section('title', $category->name . ' - Plutonium Cosplay Palu')

@section('content')
    <!-- Category Header -->
    <section class="bg-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white">Beranda</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">{{ $category->name }}</li>
                        </ol>
                    </nav>
                    <h1 class="display-5 fw-bold">{{ $category->name }}</h1>
                    <p class="lead">{{ $category->description }}</p>
                    <span class="badge bg-light text-primary fs-6">{{ $posts->total() }} Artikel</span>
                </div>
                <div class="col-md-4 text-end">
                    <i class="bi bi-collection display-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Posts Grid -->
    <section class="container py-5">
        @if($posts->count() > 0)
            <div class="row">
                @foreach($posts as $post)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100">
                        @if($post->image)
                            <img src="{{ asset('storage/posts/' . $post->image) }}" class="card-img-top" alt="{{ $post->title }}" style="height: 200px; object-fit: cover;">
                        @else
                            <img src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                                 class="card-img-top" alt="{{ $post->title }}" style="height: 200px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ Str::limit($post->title, 70) }}</h5>
                            <p class="card-text text-muted small">{{ Str::limit(strip_tags($post->excerpt), 120) }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div>
                                    <small class="text-muted">
                                        <i class="bi bi-person"></i> {{ $post->user->name }}
                                    </small>
                                    <small class="text-muted ms-2">
                                        <i class="bi bi-calendar"></i> {{ $post->formattedDateAttribute }}
                                    </small>
                                </div>
                                <span class="badge bg-secondary">
                                    <i class="bi bi-eye"></i> {{ $post->views }}
                                </span>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-top-0">
                            <a href="{{ $post->url }}" class="btn btn-sm btn-purple w-100">
                                Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-5">
                {{ $posts->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-file-text display-1 text-muted mb-3"></i>
                <h3>Belum ada artikel di kategori ini</h3>
                <p class="text-muted">Silakan kembali lagi nanti atau lihat kategori lainnya.</p>
                <a href="{{ route('home') }}" class="btn btn-purple">Kembali ke Beranda</a>
            </div>
        @endif
    </section>

    <!-- Other Categories -->
    @php
        $otherCategories = \App\Models\Category::where('id', '!=', $category->id)
            ->withCount(['posts' => function($q) {
                $q->where('status', 'published');
            }])
            ->having('posts_count', '>', 0)
            ->take(3)
            ->get();
    @endphp

    @if($otherCategories->count() > 0)
    <section class="bg-light py-5">
        <div class="container">
            <h3 class="text-center mb-4">Kategori Lainnya</h3>
            <div class="row">
                @foreach($otherCategories as $otherCat)
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h5 class="card-title">{{ $otherCat->name }}</h5>
                            <p class="card-text text-muted small">{{ $otherCat->description }}</p>
                            <div class="mt-3">
                                <span class="badge bg-primary rounded-pill">{{ $otherCat->posts_count }} Artikel</span>
                                <a href="{{ route('category', $otherCat->slug) }}" class="btn btn-sm btn-outline-primary ms-2">
                                    Lihat
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endsection
