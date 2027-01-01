<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PkkmbRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'nim',
        'study_program',
        'phone',
        'email',
        'status',
    ];
}