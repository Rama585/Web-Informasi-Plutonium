@extends('layouts.admin')

@section('title', 'Tambah Kategori Baru')
@section('page-title', 'Tambah Kategori Baru')

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Form Kategori Baru</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.categories.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Kategori *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name') }}"
                                   placeholder="Contoh: Tutorial Cosplay" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Nama kategori akan muncul di website</small>
                        </div>

                        <div class="mb-3">
                            <label for="slug" class="form-label">Slug *</label>
                            <input type="text" class="form-control @error('slug') is-invalid @enderror"
                                   id="slug" name="slug" value="{{ old('slug') }}"
                                   placeholder="tutorial-cosplay" required>
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Slug adalah versi URL-friendly dari nama kategori</small>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description" name="description" rows="4"
                                      placeholder="Deskripsi singkat tentang kategori ini">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Deskripsi akan muncul di halaman kategori</small>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-purple">
                                <i class="bi bi-save"></i> Simpan Kategori
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Informasi</h6>
                </div>
                <div class="card-body">
                    <h6>Tips membuat kategori:</h6>
                    <ul class="mb-0">
                        <li>Gunakan nama yang singkat dan jelas</li>
                        <li>Setiap artikel harus memiliki kategori</li>
                        <li>Slug akan otomatis dibuat dari nama</li>
                        <li>Kategori dapat diedit kapan saja</li>
                    </ul>
                    <hr>
                    <h6>Kategori yang sudah ada:</h6>
                    <ul class="list-unstyled mb-0">
                        @php
                            $existingCategories = \App\Models\Category::latest()->take(5)->get();
                        @endphp
                        @foreach($existingCategories as $cat)
                            <li class="mb-1">
                                <i class="bi bi-tag text-primary"></i> {{ $cat->name }}
                                <span class="badge bg-light text-dark float-end">{{ $cat->posts_count }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Auto generate slug from name
    document.getElementById('name').addEventListener('input', function() {
        const name = this.value;
        const slug = document.getElementById('slug');

        if (!slug.value || slug.value === slug.defaultValue) {
            slug.value = name.toLowerCase()
                .replace(/[^\w\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/--+/g, '-')
                .trim();
        }
    });
</script>
@endpush
