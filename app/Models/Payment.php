<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'amount',
        'method',
        'status',
        'transaction_id',
        'phone',
        'paid_at',
    ];

    protected $casts = [
        'amount'  => 'decimal:0',
        'paid_at' => 'datetime',
    ];

    // ═══════════════════════════════════════
    // RELATIONS
    // ═══════════════════════════════════════

    // Un paiement appartient à une commande
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // ═══════════════════════════════════════
    // MÉTHODES UTILES
    // ═══════════════════════════════════════

    // Vérifie si le paiement est complété
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }
}
