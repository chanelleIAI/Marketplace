<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'shop_id',
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'main_image',
        'delivery_type',
        'pickup_city',
        'pickup_quartier',
        'delivery_price',
        'is_active',
    ];

    protected $casts = [
        'price'          => 'decimal:0',
        'delivery_price' => 'decimal:0',
        'is_active'      => 'boolean',
        'stock'          => 'integer',
    ];

    // ═══════════════════════════════════════
    // RELATIONS
    // ═══════════════════════════════════════

    // Un produit appartient à une boutique
    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    // Un produit appartient à une catégorie
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Un produit apparaît dans plusieurs lignes de commande
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Un produit a plusieurs avis
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // ═══════════════════════════════════════
    // MÉTHODES UTILES
    // ═══════════════════════════════════════

    // Vérifie si le produit est en stock

    public function isInStock(): bool
    {
        return $this->stock > 0;
    }
}
