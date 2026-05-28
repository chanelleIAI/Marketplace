<?php

namespace App\Http\Controllers;

use App\Models\VendorRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VendorRequestController extends Controller
{
    // Affiche le formulaire pour devenir vendeur
    public function create()
    {
        // Vérifie si l'utilisateur a déjà une demande en attente
        $demandeExistante = VendorRequest::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->first();

        // Vérifie s'il est déjà vendeur
        if (auth()->user()->isVendor()) {
            return redirect()->route('vendor.dashboard')
                ->with('info', 'Vous êtes déjà vendeur.');
        }

        return view('vendor.vendor_request.create', compact('demandeExistante'));
    }

    // Traite le formulaire de demande vendeur
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'shop_name' => ['required', 'string', 'max:255'],
            'city'      => ['required', 'string', 'max:100'],
            'quartier'  => ['required', 'string', 'max:100'],
            'cni_recto' => ['required', 'image', 'max:2048'],
            'cni_verso' => ['required', 'image', 'max:2048'],
        ]);

        // Sauvegarde les photos CNI dans un dossier privé
        $cniRecto = $request->file('cni_recto')->store('cni', 'private');
        $cniVerso = $request->file('cni_verso')->store('cni', 'private');

        // Crée la demande en base de données
        VendorRequest::create([
            'user_id'   => auth()->id(),
            'shop_name' => $request->shop_name,
            'city'      => $request->city,
            'quartier'  => $request->quartier,
            'cni_recto' => $cniRecto,
            'cni_verso' => $cniVerso,
            'status'    => 'pending',
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Votre demande a été envoyée. L\'administrateur va l\'examiner.');
    }
}
