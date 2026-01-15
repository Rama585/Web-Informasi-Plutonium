@extends('layouts.admin')

@section('title', 'Kelola Kategori')
@section('page-title', 'Kelola Kategori')

@section('page-actions')
    @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.categories.create') }}" class="btn btn-purple">
            <i class="bi bi-plus-circle"></i> Tambah Kategori
        </a>
    @endif
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            @if($categories->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover data-table">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th>Nama Kategori</th>
                                <th>Slug</th>
                                <th>Jumlah Artikel</th>
                                <th>Deskripsi</th>
                                <th>Dibuat</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $category->name }}</strong>
                                </td>
                                <td>
                                    <code>{{ $category->slug }}</code>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $category->posts_count }}</span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ Str::limit($category->description, 50) }}</small>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $category->created_at->format('d/m/Y') }}</small>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        @if(auth()->user()->isAdmin())
                                            <a href="{{ route('admin.categories.edit', $category->id) }}"
                                               class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                                  method="POST" class="d-inline" id="delete-form-{{ $category->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                        onclick="confirmDelete('delete-form-{{ $category->id }}', 'Hapus kategori {{ $category->name }}? Artikel dalam kategori ini akan kehilangan kategori.')"
                                                        class="btn btn-sm btn-outline-danger" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('category', $category->slug) }}"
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
            @else
                <div class="text-center py-5">
                    <i class="bi bi-tags display-1 text-muted"></i>
                    <h4 class="mt-3">Belum ada kategori</h4>
                    <p class="text-muted mb-4">Mulai dengan membuat kategori pertama Anda</p>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.categories.create') }}" class="btn btn-purple">
                            <i class="bi bi-plus-circle"></i> Buat Kategori Pertama
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        $('.data-table').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Indonesian.json"
            },
            "order": [[0, 'asc']],
            "columnDefs": [
                { "orderable": false, "targets": [6] }
            ]
        });
    });
</script>
@endpush
