<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Startup extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'logo',
        'study_program_id',
        'status',
        'founded_at',
    ];

    protected $casts = [
        'founded_at' => 'date',
    ];

    public function studyProgram()
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
