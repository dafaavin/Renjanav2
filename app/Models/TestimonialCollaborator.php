<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestimonialCollaborator extends Model
{
    use HasFactory;

    protected $table = 'testimonial_collaborator';

    protected $fillable = [
        'name',
        'picture',
        'job_title',
        'city',
        'comment',
        'rate',
    ];

    protected $casts = [
        'rate' => 'integer',
    ];
}
