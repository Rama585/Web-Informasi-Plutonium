@extends('layouts.app')

@section('title', $post->title . ' - Plutonium Cosplay Palu')

@section('content')
    <!-- Post Header -->
    <section class="container py-5">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('category', $post->category->slug) }}">{{ $post->category->name }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($post->title, 50) }}</li>
            </ol>
        </nav>

        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <article>
                    <!-- Category Badge -->
                    <a href="{{ route('category', $post->category->slug) }}" class="category-badge mb-3">
                        {{ $post->category->name }}
                    </a>

                    <!-- Title -->
                    <h1 class="display-5 fw-bold mb-3">{{ $post->title }}</h1>

                    <!-- Meta Info -->
                    <div class="d-flex align-items-center mb-4 text-muted">
                        <div class="d-flex align-items-center me-3">
                            <i class="bi bi-person-circle me-2"></i>
                            <span>{{ $post->user->name }}</span>
                        </div>
                        <div class="d-flex align-items-center me-3">
                            <i class="bi bi-calendar me-2"></i>
                            <span>{{ $post->formattedDateAttribute }}</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-eye me-2"></i>
                            <span>{{ $post->views }} kali dilihat</span>
                        </div>
                    </div>

                    <!-- Gambar artikel -->
            @if($post->image)
    <div class="mb-4">
        <img src="{{ $post->image_url }}"
             alt="{{ $post->title }}"
             class="img-fluid rounded"
             style="max-height: 500px; width: 100%; object-fit: cover;">
    </div>
@endif

                    <!-- Content -->
                    <div class="post-content mb-5">
                        {!! $post->content !!}
                    </div>

                    <!-- Tags (optional) -->
                    @if($post->category)
                        <div class="mb-5">
                            <span class="text-muted me-2"><i class="bi bi-tags"></i> Tag:</span>
                            <a href="{{ route('category', $post->category->slug) }}" class="badge bg-light text-dark border">
                                {{ $post->category->name }}
                            </a>
                        </div>
                    @endif

                    <!-- Share Buttons -->
                    <div class="card mb-5">
                        <div class="card-body">
                            <h6 class="card-title"><i class="bi bi-share"></i> Bagikan Artikel</h6>
                            <div class="d-flex gap-2">
                                <a href="https://facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                   target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-facebook"></i> Facebook
                                </a>
                                <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ urlencode(url()->current()) }}"
                                   target="_blank" class="btn btn-outline-info btn-sm">
                                    <i class="bi bi-twitter"></i> Twitter
                                </a>
                                <a href="https://wa.me/?text={{ urlencode($post->title . ' ' . url()->current()) }}"
                                   target="_blank" class="btn btn-outline-success btn-sm">
                                    <i class="bi bi-whatsapp"></i> WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- Related Posts -->
                @if($relatedPosts->count() > 0)
                <div class="mb-5">
                    <h3 class="mb-4">Artikel Terkait</h3>
                    <div class="row">
                        @foreach($relatedPosts as $related)
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h6 class="card-title">{{ Str::limit($related->title, 60) }}</h6>
                                    <p class="card-text text-muted small">{{ Str::limit($related->excerpt, 80) }}</p>
                                    <a href="{{ $related->url }}" class="btn btn-sm btn-outline-primary">
                                        Baca Selengkapnya
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- About Card -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-info-circle"></i> Tentang Penulis</h5>
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3">
                                <i class="bi bi-person-circle fs-1 text-primary"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">{{ $post->user->name }}</h6>
                                <small class="text-muted">{{ ucfirst($post->user->role) }}</small>
                            </div>
                        </div>
                        <p class="card-text small">Penulis aktif di komunitas Plutonium Cosplay Palu sejak {{ $post->user->created_at->format('Y') }}.</p>
                    </div>
                </div>

                <!-- Category List -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-grid"></i> Kategori</h5>
                        <ul class="list-unstyled mb-0">
                            @php
                                $categories = \App\Models\Category::withCount(['posts' => function($q) {
                                    $q->where('status', 'published');
                                }])->get();
                            @endphp

                            @foreach($categories as $cat)
                                @if($cat->posts_count > 0)
                                <li class="mb-2">
                                    <a href="{{ route('category', $cat->slug) }}"
                                       class="text-decoration-none d-flex justify-content-between align-items-center">
                                        <span>{{ $cat->name }}</span>
                                        <span class="badge bg-primary rounded-pill">{{ $cat->posts_count }}</span>
                                    </a>
                                </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Latest Posts -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-clock-history"></i> Terbaru</h5>
                        <ul class="list-unstyled">
                            @php
                                $latestPosts = \App\Models\Post::published()
                                    ->with('category')
                                    ->orderBy('published_at', 'desc')
                                    ->take(5)
                                    ->get();
                            @endphp

                            @foreach($latestPosts as $latest)
                            <li class="mb-3 pb-2 border-bottom">
                                <a href="{{ $latest->url }}" class="text-decoration-none">
                                    <h6 class="mb-1">{{ Str::limit($latest->title, 50) }}</h6>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar"></i> {{ $latest->formattedDateAttribute }}
                                    </small>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
<style>
    .post-content {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #333;
    }

    .post-content h2 {
        font-size: 1.8rem;
        margin-top: 2rem;
        margin-bottom: 1rem;
        color: var(--primary);
    }

    .post-content h3 {
        font-size: 1.5rem;
        margin-top: 1.5rem;
        margin-bottom: 1rem;
    }

    .post-content p {
        margin-bottom: 1.5rem;
    }

    .post-content ul, .post-content ol {
        margin-bottom: 1.5rem;
        padding-left: 2rem;
    }

    .post-content img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        margin: 1rem 0;
    }

    .post-content blockquote {
        border-left: 4px solid var(--primary);
        padding-left: 1rem;
        margin: 1.5rem 0;
        color: #666;
        font-style: italic;
    }
</style>
@endpush
