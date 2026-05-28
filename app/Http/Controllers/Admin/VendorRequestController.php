<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VendorRequest;
use App\Models\Role;
use App\Models\Shop;
use Illuminate\Http\Request;

class VendorRequestController extends Controller
{
    // Liste toutes les demandes vendeur
    public function index()
    {
        $demandes = VendorRequest::with('user')
            ->latest()
            ->paginate(15);

        return view('admin.vendor_requests.index', compact('demandes'));
    }

    // Détail d'une demande
    public function show(VendorRequest $vendorRequest)
    {
        $vendorRequest->load('user');
        return view('admin.vendor_requests.show', compact('vendorRequest'));
    }

    // Approuve une demande
    public function approve(VendorRequest $vendorRequest)
    {
        // Met à jour le statut de la demande
        $vendorRequest->update([
            'status'      => 'approved',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        // Attache le rôle vendeur à l'utilisateur
        $roleVendor = Role::where('name', 'vendor')->first();
        $vendorRequest->user->roles()->syncWithoutDetaching([$roleVendor->id]);

        // Crée la boutique automatiquement
        Shop::firstOrCreate(
            ['user_id' => $vendorRequest->user_id],
            [
                'name'      => $vendorRequest->shop_name,
                'city'      => $vendorRequest->city,
                'quartier'  => $vendorRequest->quartier,
                'is_active' => true,
            ]
        );

        return redirect()->route('admin.vendor_requests.index')
            ->with('success', 'Demande approuvée. La boutique a été créée.');
    }

    // Rejette une demande
    public function reject(Request $request, VendorRequest $vendorRequest)
    {
        $request->validate([
            'admin_note' => ['required', 'string', 'max:500'],
        ]);

        $vendorRequest->update([
            'status'      => 'rejected',
            'admin_note'  => $request->admin_note,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return redirect()->route('admin.vendor_requests.index')
            ->with('success', 'Demande rejetée.');
    }
}
