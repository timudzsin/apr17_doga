<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Theme;

class Word extends Model
{
    /** @use HasFactory<\Database\Factories\WordFactory> */
    use HasFactory;

    protected $fillable = [
        'eng',
        'hun',
        'theme_id',
    ];

    // Kapcsolatok
    public function theme()
    {
        return $this->belongsTo(Theme::class);
    }
}
