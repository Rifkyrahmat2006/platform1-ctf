<?php

namespace App\Modules\Internship\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternshipReason extends Model
{
    use HasFactory;

    protected $table = 'internship_reasons';

    protected $fillable = [
        'title',
        'icon',
        'description',
        'is_active',
    ];
}
