{{-- resources/views/courses/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Daftar Kursus')

@section('content')

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4><i class="bi bi-play-circle me-2"></i>Daftar Kursus</h4>
        <small class="text-muted">Total: {{ $courses->total() }} kursus</small>
    </div>
    <a href="{{ route('courses.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Tambah Kursus
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>Judul Kursus</th>
                        <th>Kategori</th>      {{-- Tampilkan relasi data --}}
                        <th>Instruktur</th>
                        <th>Level</th>
                        <th>Harga</th>
                        <th>Durasi</th>
                        <th width="140" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($courses as $i => $course)
                    <tr>
                        <td class="text-muted small">
                            {{ ($courses->currentPage() - 1) * $courses->perPage() + $i + 1 }}
                        </td>
                        <td>
                            <strong>{{ $course->title }}</strong>
                            <br><small class="text-muted">{{ Str::limit($course->description, 50) }}</small>
                        </td>
                        <td>
                            {{-- DATA RELASI: course->category (belongsTo) --}}
                            @if($course->category)
                                <span class="badge bg-secondary">
                                    {{ $course->category->name }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="small">{{ $course->instructor }}</td>
                        <td>
                            <span class="badge badge-level-{{ $course->level }}">
                                {{ $course->level }}
                            </span>
                        </td>
                        <td class="small">{{ $course->price_formatted }}</td>
                        <td class="small">{{ $course->duration_hours }} jam</td>
                        <td class="text-center">
                            <a href="{{ route('courses.show', $course) }}"
                               class="btn btn-sm btn-outline-info" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('courses.edit', $course) }}"
                               class="btn btn-sm btn-outline-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form id="del-course-{{ $course->id }}"
                                  action="{{ route('courses.destroy', $course) }}"
                                  method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                    onclick="confirmDelete('del-course-{{ $course->id }}', '{{ $course->title }}')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Belum ada kursus.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($courses->hasPages())
    <div class="card-footer">
        {{ $courses->links() }}
    </div>
    @endif
</div>

@endsection
