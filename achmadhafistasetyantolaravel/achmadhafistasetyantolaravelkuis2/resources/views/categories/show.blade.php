{{-- resources/views/categories/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail Kategori')

@section('content')

<div class="page-header d-flex justify-content-between align-items-center">
    <h4><i class="bi bi-tags me-2"></i>Detail Kategori</h4>
    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="mb-0">Info Kategori</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless small">
                    <tr>
                        <td class="text-muted">Nama</td>
                        <td class="fw-semibold">{{ $category->name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Slug</td>
                        <td><code>{{ $category->slug }}</code></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Deskripsi</td>
                        <td>{{ $category->description ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Total Kursus</td>
                        <td>
                            <span class="badge bg-primary">{{ $courses->count() }} kursus</span>
                        </td>
                    </tr>
                </table>
                <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Daftar Kursus dalam Kategori Ini</h6>
                <a href="{{ route('courses.create') }}" class="btn btn-light btn-sm">
                    <i class="bi bi-plus me-1"></i>Tambah Kursus
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Judul Kursus</th>
                                <th>Instruktur</th>
                                <th>Level</th>
                                <th>Harga</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($courses as $course)
                            <tr>
                                <td class="fw-semibold">{{ $course->title }}</td>
                                <td class="text-muted small">{{ $course->instructor }}</td>
                                <td>
                                    <span class="badge badge-level-{{ $course->level }}">
                                        {{ $course->level }}
                                    </span>
                                </td>
                                <td class="small">{{ $course->price_formatted }}</td>
                                <td class="text-center">
                                    <a href="{{ route('courses.show', $course) }}"
                                       class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">
                                    Belum ada kursus di kategori ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
