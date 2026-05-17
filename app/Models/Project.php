<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'title',
        'slug',
        'description',
        'technologies',
        'github_url',
        'demo_url',
        'image',
    ];

    /**
     * Get the route key for the model (Route Model Binding by slug).
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Get technologies as an array.
     */
    public function getTechnologiesArrayAttribute(): array
    {
        return array_map('trim', explode(',', $this->technologies));
    }
}
