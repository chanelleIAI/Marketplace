<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'avatar',
        'city',
        'quartier',
        'is_active',
    ];

    /**
     * les champs caches jamais affiche dans le Json
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**conversion automatique et hashage
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];
    //=========================================
    //ensemble des relations ou encore eloquent
    //=========================================

    /**un utilisateur a un seul role */
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_role');
    }

    /**un user(vendor) possede une boutique */
    public function shop()
    {
        return $this->hasOne(Shop::class);
    }

    /**un user a fait plusieurs commandes */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**un users peut avoir plusieurs adressses de laivraison */
    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    /**un users a laisser plusieurs avis */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**un user fait plusieurs demande vendeurs */
    public function vendorRequests()
    {
        return $this->hasMany(VendorRequest::class);
    }

    //================================================
    //Methodes utiles
    //================================================

    /**verifier si un user a un role: $user->hasRole('admin')*/
    public function hasRole(string $role): bool
    {
        return $this->roles()->where('name', $role)->exists();
    }

    /**user est admin? */
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    /**user est vendeur valide?? */
    public function isVendor(): bool
    {
        return $this->hasRole('vendor');
    }

    /**user est acheteur valide?? */
    public function isBuyer(): bool
    {
        return $this->hasRole('buyer');
    }
}
