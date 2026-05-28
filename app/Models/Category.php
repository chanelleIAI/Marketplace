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
        'description',
        'image',
        'parent_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // ═══════════════════════════════════════
    // RELATIONS
    // ═══════════════════════════════════════

    // Une catégorie possède plusieurs produits
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Une catégorie peut avoir une catégorie mère
    // Ex : "Téléphones" appartient à "Électronique"
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Une catégorie peut avoir des sous-catégories
    // Ex : "Électronique" a plusieurs enfants
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }
}
