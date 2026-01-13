<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conference extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'date',
        'location',
        'description',
        'link',
        'thumbnail',
        'price',
        'benefits',
    ];

    public function registrations()
    {
        return $this->morphMany(Registration::class, 'registrable');
    }
}
