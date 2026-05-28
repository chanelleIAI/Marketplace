<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'unit_price',
    ];

    protected $casts = [
        'unit_price' => 'decimal:0',
        'quantity'   => 'integer',
    ];

    // ═══════════════════════════════════════
    // RELATIONS
    // ═══════════════════════════════════════

    // Un article appartient à une commande
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Un article correspond à un produit
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // ═══════════════════════════════════════
    // MÉTHODES UTILES
    // ═══════════════════════════════════════

    // Calcule le sous-total de cet article
    // Utilisation : $item->subtotal()
    public function subtotal(): float
    {
        return $this->quantity * $this->unit_price;
    }
}
