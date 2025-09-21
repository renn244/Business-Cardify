<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    protected $fillable = [
        'name',
        'company',
        'email',
        'phone',
        'website',
        'address',
        'logo_path',
        'favorite',
    ];

    /** @use HasFactory<\Database\Factories\CardFactory> */
    use HasFactory;
}
