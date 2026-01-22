<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'display_order',
    ];

    public function menuItems()
    {
        return $this->hasMany(MenuItem::class)->orderBy('is_featured', 'desc')->orderBy('name');
    }
}
