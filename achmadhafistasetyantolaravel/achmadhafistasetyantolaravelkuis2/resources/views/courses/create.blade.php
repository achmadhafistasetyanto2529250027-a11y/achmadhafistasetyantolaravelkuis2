{{-- resources/views/courses/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Tambah Kursus')

@section('content')

<div class="page-header d-flex justify-content-between align-items-center">
    <h4><i class="bi bi-plus-circle me-2"></i>Tambah Kursus Baru</h4>
    <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h6 class="mb-0"><i class="bi bi-form me-2"></i>Form Kursus Baru</h6>
    </div>
    <div class="card-body" style="max-width: 700px;">
        <form action="{{ route('courses.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Kategori <span class="text-danger">*</span>
                </label>
                <select name="category_id"
                        class="form-select @error('category_id') is-invalid @enderror">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Judul Kursus <span class="text-danger">*</span>
                </label>
                <input type="text" name="title"
                       class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title') }}"
                       placeholder="cth: Belajar Laravel dari Nol">
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Nama Instruktur <span class="text-danger">*</span>
                </label>
                <input type="text" name="instructor"
                       class="form-control @error('instructor') is-invalid @enderror"
                       value="{{ old('instructor') }}"
                       placeholder="cth: Budi Santoso">
                @error('instructor')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="description" rows="3"
                          class="form-control @error('description') is-invalid @enderror"
                          placeholder="Deskripsi kursus...">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">
                        Harga (Rp) <span class="text-danger">*</span>
                    </label>
                    <input type="number" name="price" min="0"
                           class="form-control @error('price') is-invalid @enderror"
                           value="{{ old('price', 0) }}">
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">
                        Durasi (Jam) <span class="text-danger">*</span>
                    </label>
                    <input type="number" name="duration_hours" min="1"
                           class="form-control @error('duration_hours') is-invalid @enderror"
                           value="{{ old('duration_hours', 1) }}">
                    @error('duration_hours')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">
                        Level <span class="text-danger">*</span>
                    </label>
                    <select name="level"
                            class="form-select @error('level') is-invalid @enderror">
                        @foreach(['Pemula', 'Menengah', 'Lanjutan'] as $lvl)
                            <option value="{{ $lvl }}"
                                {{ old('level') == $lvl ? 'selected' : '' }}>
                                {{ $lvl }}
                            </option>
                        @endforeach
                    </select>
                    @error('level')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-check-circle me-1"></i> Simpan Kursus
            </button>
            <a href="{{ route('courses.index') }}" class="btn btn-light ms-2">Batal</a>
        </form>
    </div>
</div>

@endsection
