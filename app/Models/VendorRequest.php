<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VendorRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'shop_name',
        'city',
        'quartier',
        'cni_recto',
        'cni_verso',
        'status',
        'admin_note',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    // ═══════════════════════════════════════
    // RELATIONS
    // ═══════════════════════════════════════

    // La demande appartient à l'utilisateur qui l'a faite
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // La demande a été traitée par un admin
    public function reviewedBy()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // ═══════════════════════════════════════
    // MÉTHODES UTILES
    // ═══════════════════════════════════════

    // Vérifie si la demande est en attente
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    // Vérifie si la demande est approuvée
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    // Vérifie si la demande est rejetée
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }
}
