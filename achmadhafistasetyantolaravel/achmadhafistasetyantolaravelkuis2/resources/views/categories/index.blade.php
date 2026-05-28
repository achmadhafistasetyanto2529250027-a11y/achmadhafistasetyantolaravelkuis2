{{-- resources/views/categories/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Daftar Kategori')

@section('content')

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4><i class="bi bi-tags me-2"></i>Kategori Kursus</h4>
        <small class="text-muted">Total: {{ $categories->total() }} kategori</small>
    </div>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th width="120" class="text-center">Jumlah Kursus</th>
                        <th width="160" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $i => $category)
                    <tr>
                        <td class="text-muted small">
                            {{ ($categories->currentPage() - 1) * $categories->perPage() + $i + 1 }}
                        </td>
                        <td>
                            <strong>{{ $category->name }}</strong>
                            <br><small class="text-muted">{{ $category->slug }}</small>
                        </td>
                        <td class="text-muted small">
                            {{ Str::limit($category->description, 60, '...') ?? '-' }}
                        </td>
                        <td class="text-center">
                            <span class="badge bg-primary rounded-pill">
                                {{ $category->courses_count }} kursus
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('categories.show', $category) }}"
                               class="btn btn-sm btn-outline-info" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('categories.edit', $category) }}"
                               class="btn btn-sm btn-outline-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form id="del-cat-{{ $category->id }}"
                                  action="{{ route('categories.destroy', $category) }}"
                                  method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                    onclick="confirmDelete('del-cat-{{ $category->id }}', '{{ $category->name }}')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Belum ada kategori.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($categories->hasPages())
    <div class="card-footer">
        {{ $categories->links() }}
    </div>
    @endif
</div>

@endsection
