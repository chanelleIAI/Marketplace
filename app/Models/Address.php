<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'label',
        'city',
        'quartier',
        'details',
        'phone',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    // ═══════════════════════════════════════
    // RELATIONS
    // ═══════════════════════════════════════

    // Une adresse appartient à un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Une adresse peut être utilisée pour plusieurs commandes
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
