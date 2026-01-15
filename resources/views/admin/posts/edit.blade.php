@extends('layouts.admin')

@section('title', 'Edit Artikel')
@section('page-title', 'Edit Artikel: ' . Str::limit($post->title, 50))

@push('styles')
<!-- Summernote CSS -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<style>
    .note-editor .note-editing-area {
        min-height: 300px;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.posts.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label">Judul Artikel *</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                               id="title" name="title" value="{{ old('title', $post->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug *</label>
                        <div class="input-group">
                            <input type="text" class="form-control @error('slug') is-invalid @enderror"
                                   id="slug" name="slug" value="{{ old('slug', $post->slug) }}" required>
                            <button type="button" class="btn btn-outline-secondary" onclick="generateSlug()">
                                Regenerate
                            </button>
                        </div>
                        @error('slug')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Ubah dengan hati-hati, dapat mempengaruhi URL</small>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="category_id" class="form-label">Kategori *</label>
                            <select class="form-select @error('category_id') is-invalid @enderror"
                                    id="category_id" name="category_id" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label">Status *</label>
                            <select class="form-select @error('status') is-invalid @enderror"
                                    id="status" name="status" required>
                                <option value="draft" {{ old('status', $post->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ old('status', $post->status) == 'published' ? 'selected' : '' }}>Published</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Gambar Utama</label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror"
                               id="image" name="image" accept="image/*" onchange="previewImage(this)">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if($post->image)
                            <div class="mt-2">
                                <p>Gambar saat ini:</p>
                                <img src="{{ asset('storage/posts/' . $post->image) }}"
                                     class="img-fluid rounded" style="max-height: 200px;">
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" name="remove_image" id="remove_image" value="1">
                                    <label class="form-check-label" for="remove_image">
                                        Hapus gambar ini
                                    </label>
                                </div>
                            </div>
                        @endif
                        <small class="text-muted">Ukuran maksimal 2MB. Format: JPG, PNG, GIF</small>
                    </div>

                    <div class="mb-3">
                        <label for="excerpt" class="form-label">Ringkasan (Excerpt)</label>
                        <textarea class="form-control @error('excerpt') is-invalid @enderror"
                                  id="excerpt" name="excerpt" rows="3">{{ old('excerpt', $post->excerpt) }}</textarea>
                        @error('excerpt')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Konten *</label>
                        <textarea class="form-control @error('content') is-invalid @enderror"
                                  id="content" name="content" rows="15" required>{{ old('content', $post->content) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <div>
                            <button type="submit" class="btn btn-purple">
                                <i class="bi bi-save"></i> Update Artikel
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Informasi Artikel</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Penulis:</strong><br>
                    {{ $post->user->name }}
                </div>
                <div class="mb-3">
                    <strong>Dibuat:</strong><br>
                    {{ $post->created_at->format('d F Y H:i') }}
                </div>
                <div class="mb-3">
                    <strong>Diupdate:</strong><br>
                    {{ $post->updated_at->format('d F Y H:i') }}
                </div>
                @if($post->published_at)
                    <div class="mb-3">
                        <strong>Dipublish:</strong><br>
                        {{ $post->published_at->format('d F Y H:i') }}
                    </div>
                @endif
                <div class="mb-3">
                    <strong>Views:</strong><br>
                    {{ number_format($post->views) }} kali
                </div>
                <hr>
                <div class="d-grid gap-2">
                    <a href="{{ route('post.show', [$post->category->slug, $post->slug]) }}"
                       target="_blank" class="btn btn-outline-primary">
                        <i class="bi bi-eye"></i> Lihat di Website
                    </a>
                    <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" id="delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="button" onclick="confirmDelete('delete-form', 'Hapus artikel ini?')"
                                class="btn btn-outline-danger w-100">
                            <i class="bi bi-trash"></i> Hapus Artikel
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Preview Gambar</h6>
            </div>
            <div class="card-body text-center">
                @if($post->image)
                    <img src="{{ asset('storage/posts/' . $post->image) }}"
                         id="imagePreviewImg" class="img-fluid rounded" style="max-height: 200px;">
                @else
                    <img src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80"
                         id="imagePreviewImg" class="img-fluid rounded" style="max-height: 200px;">
                    <p class="text-muted mt-2 mb-0">Belum ada gambar</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Summernote JS -->
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize Summernote
        $('#content').summernote({
            height: 300,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['fontname', ['fontname']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });

        // Auto generate slug from title
        $('#title').on('input', function() {
            generateSlug();
        });
    });

    function generateSlug() {
        let title = $('#title').val();
        if (title) {
            let slug = title.toLowerCase()
                .replace(/[^\w\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/--+/g, '-')
                .trim();

            // Add timestamp to make it unique
            let timestamp = Date.now();
            $('#slug').val(slug + '-' + timestamp);
        }
    }

    function previewImage(input) {
        if (input.files && input.files[0]) {
            let reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreviewImg').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
