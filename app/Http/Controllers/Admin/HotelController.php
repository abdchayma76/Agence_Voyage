<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HotelController extends Controller
{
    /**
     * afficher la liste de tous les hôtels (index)
     */
    public function index()
    {
        // pour afficher le nom de la destination d'un hôtel, on doit faire une jointure entre les tables hotels et destinations
        $hotels = Hotel::with('destination')->get();
        return view('admin.hotel.index', compact('hotels'));
    }

    /**
     * pour afficher le formulaire de création d'un nouvel hôtel (create)
     */
    public function create()
    {
        // pour afficher la liste des destinations dans une dropdown, on doit récupérer toutes les destinations de la base de données
        $destinations = Destination::all();
        return view('admin.hotel.create', compact('destinations'));
    }

    /**
     * pour enregistrer un nouvel hôtel dans la base de données (store)
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'destination_id' => 'required|exists:destinations,id',
            'name'           => 'required|string|max:255',
            'description'    => 'nullable',
            'stars'          => 'required|integer|min:1|max:5',
            'price'          => 'required|numeric',
            'image'          => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('hotels', 'public');
        }

        Hotel::create($data);

        return redirect()->route('admin.hotels.index')->with('success', 'Hôtel ajouté avec succès');
    }

    /**
    * pour afficher les détails d'un hôtel (show)
     */
    public function show(Hotel $hotel)
    {
        return view('admin.hotel.show', compact('hotel'));
    }

    /**
     * pour afficher le formulaire de modification d'un hôtel (edit)
     */
    public function edit(Hotel $hotel)
    {
        // pour changer la destination d'un hôtel, on doit afficher la liste de toutes les destinations dans une dropdown
        $destinations = Destination::all();
        return view('admin.hotel.edit', compact('hotel', 'destinations'));
    }

    /**
     * mise à jour des informations d'un hôtel dans la base de données (update)
     */
    public function update(Request $request, Hotel $hotel)
    {
        $data = $request->validate([
            'destination_id' => 'required|exists:destinations,id',
            'name'           => 'required|string|max:255',
            'description'    => 'nullable',
            'stars'          => 'required|integer|min:1|max:5',
            'price'          => 'required|numeric',
            'image'          => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            // suppression de l'image du Storage avant de mettre à jour le record de la base de données
            if ($hotel->image) {
                Storage::disk('public')->delete($hotel->image);
            }
            $data['image'] = $request->file('image')->store('hotels', 'public');
        }

        $hotel->update($data);

        return redirect()->route('admin.hotels.index')->with('success', 'Hôtel mis à jour avec succès');
    }

    /**
     * حذف فندق (destroy)
     */
    public function destroy(Hotel $hotel)
    {
        // suppression de l'image du Storage avant de supprimer le record de la base de données
        if ($hotel->image) {
            Storage::disk('public')->delete($hotel->image);
        }

        $hotel->delete();

        return back()->with('success', 'Hôtel supprimé');
    }
}
