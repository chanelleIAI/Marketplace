<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'name',
        'description',
        'logo',
        'city',
        'quartier',
        'phone',
        'is_active',
    ];
    /**conversion automatique */
    protected $casts = [
        'is_active' => 'boolean',
    ];

//=============================================
//Relations
//=============================================

    /**la boutique appartient a un seul vendeur */
    public function shop()
    {
        return $this->belongsTo(User::class);
    }

    /**une boutiques possede plusieurs produits */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**la boutique a recu plusieurs commandes */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

//==========================================
//Methodes utilisees
//==========================================
    /**liste des produits actifs */
    public function activeProducts()
    {
        return $this->hasMany(Product::class)->where('is_active', true);
    }
}
