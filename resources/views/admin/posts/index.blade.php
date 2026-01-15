@extends('layouts.admin')

@section('title', 'Kelola Artikel')
@section('page-title', 'Kelola Artikel')

@section('page-actions')
    <a href="{{ route('admin.posts.create') }}" class="btn btn-purple">
        <i class="bi bi-plus-circle"></i> Tambah Artikel
    </a>
@endsection

@section('content')
    <!-- Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="category" class="form-label">Filter Kategori</label>
                    <select name="category" id="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach(\App\Models\Category::all() as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="status" class="form-label">Filter Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="search" class="form-label">Pencarian</label>
                    <div class="input-group">
                        <input type="text" class="form-control" name="search"
                               placeholder="Cari judul..." value="{{ request('search') }}">
                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                        @if(request()->hasAny(['category', 'status', 'search']))
                            <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Posts Table -->
    <div class="card">
        <div class="card-body">
            @if($posts->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th width="40%">Judul</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Penulis</th>
                                <th>Dibuat</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($posts as $post)
                            <tr>
                                <td>{{ $loop->iteration + (($posts->currentPage() - 1) * $posts->perPage()) }}</td>
                                <td>
                                    <strong>{{ Str::limit($post->title, 60) }}</strong>
                                    <br>
                                    <small class="text-muted">{{ Str::limit($post->excerpt, 80) }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark">
                                        {{ $post->category->name }}
                                    </span>
                                </td>
                                <td>
                                    @if($post->status == 'published')
                                        <span class="badge badge-published">Published</span>
                                        <br>
                                        <small class="text-muted">{{ $post->formattedDateAttribute }}</small>
                                    @else
                                        <span class="badge badge-draft">Draft</span>
                                    @endif
                                </td>
                                <td>
                                    <small>{{ $post->user->name }}</small>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $post->created_at->format('d/m/Y') }}</small>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.posts.edit', $post->id) }}"
                                           class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('admin.posts.destroy', $post->id) }}"
                                              method="POST" class="d-inline" id="delete-form-{{ $post->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmDelete('delete-form-{{ $post->id }}', 'Hapus artikel {{ $post->title }}?')"
                                                    class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                        <a href="{{ route('post.show', [$post->category->slug, $post->slug]) }}"
                                           target="_blank" class="btn btn-sm btn-outline-info" title="Lihat">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $posts->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-file-text display-1 text-muted"></i>
                    <h4 class="mt-3">Belum ada artikel</h4>
                    <p class="text-muted mb-4">Mulai dengan membuat artikel pertama Anda</p>
                    <a href="{{ route('admin.posts.create') }}" class="btn btn-purple">
                        <i class="bi bi-plus-circle"></i> Buat Artikel Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
