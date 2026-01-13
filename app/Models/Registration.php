<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'affiliation',
        'proof_of_payment',
        'registrable_id',
        'registrable_type',
        'category',
        'status',
    ];

    public function registrable()
    {
        return $this->morphTo();
    }
}
