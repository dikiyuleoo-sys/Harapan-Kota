<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Import trait SoftDeletes [cite: 73]

class Aspiration extends Model
{
    use HasFactory, SoftDeletes;

    // Menentukan kolom yang boleh diisi secara massal
    protected $fillable = [
        'title',
        'category',
        'content',
        'pin',
        'support_count',
        'image',
    ];

    // Menyembunyikan PIN agar tidak sembarangan muncul di API/JSON
    protected $hidden = [
        'pin',
    ];
}