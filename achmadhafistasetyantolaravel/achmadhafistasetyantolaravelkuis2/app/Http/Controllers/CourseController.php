<?php
// app/Http/Controllers/CourseController.php
// Buat dengan: php artisan make:controller CourseController --resource

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // Tampilkan semua kursus (dengan relasi kategori)
    public function index()
    {
        $courses = Course::with('category')->latest()->paginate(10);
        return view('courses.index', compact('courses'));
    }

    // Form tambah kursus
    public function create()
    {
        $categories = Category::all();
        return view('courses.create', compact('categories'));
    }

    // Simpan kursus baru
    public function store(Request $request)
    {
        $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'title'          => 'required|string|max:200',
            'instructor'     => 'required|string|max:100',
            'description'    => 'nullable|string',
            'price'          => 'required|numeric|min:0',
            'duration_hours' => 'required|integer|min:1',
            'level'          => 'required|in:Pemula,Menengah,Lanjutan',
        ], [
            'category_id.required'    => 'Pilih kategori kursus.',
            'title.required'          => 'Judul kursus wajib diisi.',
            'instructor.required'     => 'Nama instruktur wajib diisi.',
            'price.required'          => 'Harga kursus wajib diisi.',
            'duration_hours.required' => 'Durasi kursus wajib diisi.',
            'level.required'          => 'Level kursus wajib dipilih.',
        ]);

        Course::create($request->all());

        return redirect()->route('courses.index')
                         ->with('success', 'Kursus berhasil ditambahkan!');
    }

    // Detail kursus + relasi kategori
    public function show(Course $course)
    {
        $course->load('category');
        return view('courses.show', compact('course'));
    }

    // Form edit kursus
    public function edit(Course $course)
    {
        $categories = Category::all();
        return view('courses.edit', compact('course', 'categories'));
    }

    // Update data kursus
    public function update(Request $request, Course $course)
    {
        $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'title'          => 'required|string|max:200',
            'instructor'     => 'required|string|max:100',
            'description'    => 'nullable|string',
            'price'          => 'required|numeric|min:0',
            'duration_hours' => 'required|integer|min:1',
            'level'          => 'required|in:Pemula,Menengah,Lanjutan',
        ]);

        $course->update($request->all());

        return redirect()->route('courses.index')
                         ->with('success', 'Kursus berhasil diperbarui!');
    }

    // Hapus kursus
    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('courses.index')
                         ->with('success', 'Kursus berhasil dihapus!');
    }
}
