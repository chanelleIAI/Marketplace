<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'order_id',
        'rating',
        'comment',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    // ═══════════════════════════════════════
    // RELATIONS
    // ═══════════════════════════════════════

    // Un avis appartient à un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Un avis concerne un produit
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Un avis est lié à une commande
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
