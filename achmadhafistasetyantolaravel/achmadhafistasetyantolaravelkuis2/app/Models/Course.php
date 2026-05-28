<?php
// app/Models/Course.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'instructor',
        'description',
        'price',
        'duration_hours',
        'level',
    ];

    // Relasi: Course belongsTo Category (WAJIB ada)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Format harga ke Rupiah
    public function getPriceFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
}
