{{-- resources/views/courses/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail Kursus')

@section('content')

<div class="page-header d-flex justify-content-between align-items-center">
    <h4><i class="bi bi-play-circle me-2"></i>Detail Kursus</h4>
    <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-md-7 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between">
                <h6 class="mb-0">Info Kursus</h6>
                <span class="badge badge-level-{{ $course->level }}">{{ $course->level }}</span>
            </div>
            <div class="card-body">
                <h5 class="fw-bold">{{ $course->title }}</h5>
                <p class="text-muted">{{ $course->description ?? 'Tidak ada deskripsi.' }}</p>

                <hr>
                <div class="row text-center">
                    <div class="col-4">
                        <div class="fw-bold text-primary">{{ $course->price_formatted }}</div>
                        <small class="text-muted">Harga</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-success">{{ $course->duration_hours }} Jam</div>
                        <small class="text-muted">Durasi</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-warning">{{ $course->level }}</div>
                        <small class="text-muted">Level</small>
                    </div>
                </div>
                <hr>

                <table class="table table-borderless small">
                    <tr>
                        <td class="text-muted" width="130">Instruktur</td>
                        <td class="fw-semibold">{{ $course->instructor }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Ditambahkan</td>
                        <td>{{ $course->created_at->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Diperbarui</td>
                        <td>{{ $course->updated_at->format('d M Y') }}</td>
                    </tr>
                </table>

                <div class="d-flex gap-2 mt-3">
                    <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    <form id="del-show-{{ $course->id }}"
                          action="{{ route('courses.destroy', $course) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="button" class="btn btn-danger btn-sm"
                            onclick="confirmDelete('del-show-{{ $course->id }}', '{{ $course->title }}')">
                            <i class="bi bi-trash me-1"></i>Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- TAMPILKAN DATA RELASI (belongsTo) --}}
    <div class="col-md-5 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-tags me-2"></i>Informasi Kategori</h6>
            </div>
            <div class="card-body">
                @if($course->category)
                    <h5 class="fw-bold text-primary">{{ $course->category->name }}</h5>
                    <p class="text-muted small">
                        {{ $course->category->description ?? 'Tidak ada deskripsi.' }}
                    </p>
                    <a href="{{ route('categories.show', $course->category) }}"
                       class="btn btn-outline-primary btn-sm mt-2">
                        <i class="bi bi-eye me-1"></i>Lihat Kategori
                    </a>
                @else
                    <p class="text-muted">Kategori tidak ditemukan.</p>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
