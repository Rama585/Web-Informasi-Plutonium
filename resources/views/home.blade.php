@extends('layouts.app')

@section('title', 'Plutonium Cosplay Palu - Komunitas Cosplay Terbesar di Palu')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-3">Selamat Datang di Plutonium Cosplay Palu</h1>
                    <p class="lead mb-4">Komunitas cosplay terbesar di Sulawesi Tengah. Tempat berkumpulnya para pecinta cosplay untuk berbagi passion, kreativitas, dan kebahagiaan.</p>
                    <a href="#latest-posts" class="btn btn-light btn-lg px-4">
                        <i class="bi bi-newspaper"></i> Baca Artikel Terbaru
                    </a>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="data:image/jpeg;base64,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"
                         alt="Cosplay Community" class="img-fluid rounded-circle" style="max-width: 400px;">
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Posts -->
    @if($featuredPosts->count() > 0)
    <section class="container mb-5">
        <h2 class="text-center mb-4">Artikel Unggulan</h2>
        <div class="row">
            <!-- Contoh untuk artikel unggulan -->
@foreach($featuredPosts as $post)
<div class="col-md-4 mb-4">
    <div class="card h-100">
      @if($post->image)
    <div class="card-img-top position-relative" style="height: 200px; overflow: hidden;">
        <img src="{{ $post->image_url }}"
             alt="{{ $post->title }}"
             style="width: 100%; height: 100%; object-fit: cover;">

        <!-- Optional: Badge untuk debug (bisa dihapus nanti) -->
        @if(app()->environment('local'))
            <span style="position: absolute; top: 5px; right: 5px; background: rgba(0,0,0,0.7); color: white; padding: 2px 5px; font-size: 10px; border-radius: 3px;">
                {{ $post->image }}
            </span>
        @endif
    </div>
@else
    <!-- Default image -->
    <div class="card-img-top" style="height: 200px; overflow: hidden;">
        <img src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
             alt="Default cosplay image"
             style="width: 100%; height: 100%; object-fit: cover;">
    </div>
@endif

        <div class="card-body">
            <h5 class="card-title">{{ $post->title }}</h5>
            <p class="card-text">{{ Str::limit($post->excerpt, 100) }}</p>
            <a href="{{ route('post.show', [$post->category->slug, $post->slug]) }}"
               class="btn btn-primary">Baca Selengkapnya</a>
        </div>
    </div>
</div>
@endforeach
        </div>
    </section>
    @endif

    <!-- Latest Posts -->
    <section id="latest-posts" class="container mb-5">
        <h2 class="text-center mb-4">Artikel Terbaru</h2>
        <div class="row">
            @foreach($latestPosts as $post)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <a href="{{ route('category', $post->category->slug) }}" class="category-badge">
                                {{ $post->category->name }}
                            </a>
                            <span class="badge bg-secondary">
                                <i class="bi bi-eye"></i> {{ $post->views }}
                            </span>
                        </div>
                        <h5 class="card-title">{{ Str::limit($post->title, 60) }}</h5>
                        <p class="card-text text-muted small">{{ Str::limit($post->excerpt, 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                <small class="text-muted">
                                    <i class="bi bi-person"></i> {{ $post->user->name }}
                                </small>
                                <small class="text-muted ms-2">
                                    <i class="bi bi-calendar"></i> {{ $post->formattedDateAttribute }}
                                </small>
                            </div>
                            <a href="{{ $post->url }}" class="btn btn-sm btn-outline-primary">
                                Baca <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if($latestPosts->count() == 6)
        <div class="text-center mt-4">
            <a href="{{ route('category', $categories->first()->slug ?? 'berita') }}" class="btn btn-purple btn-lg">
                <i class="bi bi-collection"></i> Lihat Semua Artikel
            </a>
        </div>
        @endif
    </section>

    <!-- Categories Section -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-4">Kategori Artikel</h2>
            <div class="row">
                @foreach($categories as $category)
                    @if($category->posts_count > 0)
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="card-body text-center">
                                <h5 class="card-title">{{ $category->name }}</h5>
                                <p class="card-text text-muted small">{{ $category->description }}</p>
                                <div class="mt-3">
                                    <span class="badge bg-primary rounded-pill">{{ $category->posts_count }} Artikel</span>
                                    <a href="{{ route('category', $category->slug) }}" class="btn btn-sm btn-outline-primary ms-2">
                                        Lihat Artikel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2>Tentang Plutonium Cosplay</h2>
                <p class="lead">Komunitas yang didirikan pada tahun 2023 dengan tujuan menghimpun para pecinta cosplay di wilayah Palu dan sekitarnya.</p>
                <ul class="list-unstyled">
                    <li><i class="bi bi-check-circle text-success"></i> Workshop rutin setiap bulan</li>
                    <li><i class="bi bi-check-circle text-success"></i> Photoshoot bersama</li>
                    <li><i class="bi bi-check-circle text-success"></i> Kompetisi cosplay tahunan</li>
                    <li><i class="bi bi-check-circle text-success"></i> Sharing session dengan cosplayer berpengalaman</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1534423861386-85a16f5d13fd?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                     alt="Cosplay Community" class="img-fluid rounded">
            </div>
        </div>
    </section>
@endsection
