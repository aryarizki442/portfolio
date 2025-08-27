<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'url',
        'date',
        'image_one',
        'image_two',
        'image_three',
        'desc_one',
        'desc_two',
        'desc_three',
        'tools',
    ];
}
