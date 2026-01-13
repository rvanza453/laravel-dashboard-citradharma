<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'date',
        'location',
        'description',
        'thumbnail',
        'price',
        'benefits',
    ];

    public function registrations()
    {
        return $this->morphMany(Registration::class, 'registrable');
    }
}
