<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'shop_id',
        'reference',
        'total_price',
        'status',
        'fulfillment_type',
        'address_id',
        'payment_method',
        'note',
    ];

    protected $casts = [
        'total_price' => 'decimal:0',
    ];

    // ═══════════════════════════════════════
    // RELATIONS
    // ═══════════════════════════════════════

    // Une commande appartient à un acheteur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Une commande appartient à une boutique
    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    // Une commande a plusieurs articles
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Une commande a un paiement
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // Une commande peut avoir une adresse de livraison
    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    // ═══════════════════════════════════════
    // MÉTHODES UTILES
    // ═══════════════════════════════════════

    // Génère un numéro de commande unique
    // Utilisation : Order::generateReference()
    public static function generateReference(): string
    {
        $last = self::latest()->first();
        $number = $last ? (intval(substr($last->reference, -4)) + 1) : 1;
        return 'CMD-' . date('Y') . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    // Vérifie si la commande est annulable
    public function isCancellable(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']);
    }
}
