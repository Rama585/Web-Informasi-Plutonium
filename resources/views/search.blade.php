@extends('layouts.app')

@section('title', 'Pencarian Artikel - Plutonium Cosplay Palu')

@section('content')
    <!-- Search Header -->
    <section class="bg-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white">Beranda</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Pencarian</li>
                        </ol>
                    </nav>
                    <h1 class="display-5 fw-bold">Hasil Pencarian</h1>
                    <p class="lead">
                        @if($query)
                            Menampilkan hasil untuk: "<strong>{{ $query }}</strong>"
                        @else
                            Silakan masukkan kata kunci pencarian
                        @endif
                    </p>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Cari Artikel</h6>
                            <form action="{{ route('search') }}" method="GET">
                                <div class="input-group">
                                    <input type="text" class="form-control"
                                           name="q" placeholder="Kata kunci..."
                                           value="{{ $query }}">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Search Results -->
    <section class="container py-5">
        @if($query)
            @if($posts->count() > 0)
                <div class="row mb-4">
                    <div class="col">
                        <p class="text-muted">Ditemukan <strong>{{ $posts->total() }}</strong> artikel untuk kata kunci "<strong>{{ $query }}</strong>"</p>
                    </div>
                </div>

                <div class="row">
                    @foreach($posts as $post)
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

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-5">
                    {{ $posts->appends(['q' => $query])->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-search display-1 text-muted mb-3"></i>
                    <h3>Tidak ditemukan artikel</h3>
                    <p class="text-muted mb-4">Tidak ada artikel yang sesuai dengan kata kunci "<strong>{{ $query }}</strong>"</p>
                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Tips Pencarian:</h5>
                                    <ul class="text-start">
                                        <li>Gunakan kata kunci yang lebih umum</li>
                                        <li>Coba kata kunci yang berbeda</li>
                                        <li>Periksa ejaan kata kunci</li>
                                        <li>Lihat semua kategori artikel</li>
                                    </ul>
                                    <a href="{{ route('home') }}" class="btn btn-purple w-100">
                                        <i class="bi bi-house-door"></i> Kembali ke Beranda
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @else
            <div class="text-center py-5">
                <i class="bi bi-search display-1 text-muted mb-3"></i>
                <h3>Masukkan kata kunci pencarian</h3>
                <p class="text-muted">Silakan gunakan form di atas untuk mencari artikel yang Anda inginkan.</p>
            </div>
        @endif
    </section>

    <!-- Popular Categories -->
    @php
        $popularCategories = \App\Models\Category::withCount(['posts' => function($q) {
            $q->where('status', 'published');
        }])->orderBy('posts_count', 'desc')->take(6)->get();
    @endphp

    @if($popularCategories->count() > 0)
    <section class="bg-light py-5">
        <div class="container">
            <h3 class="text-center mb-4">Kategori Populer</h3>
            <div class="row">
                @foreach($popularCategories as $category)
                <div class="col-md-4 col-lg-2 mb-3">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <h6 class="card-title">{{ $category->name }}</h6>
                            <span class="badge bg-primary rounded-pill">{{ $category->posts_count }}</span>
                            <a href="{{ route('category', $category->slug) }}" class="stretched-link"></a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endsection
