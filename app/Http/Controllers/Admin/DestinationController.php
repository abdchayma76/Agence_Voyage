<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class DestinationController extends Controller {
    public function index() {
        $destinations = Destination::all();
        return view('admin.destination.index', compact('destinations'));
    }

    public function create() {
        return view('admin.destination.create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required|unique:destinations',
            'description' => 'nullable',
            'image' => 'nullable|image'
        ]);

        $data['slug'] = Str::slug($request->name);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('destinations', 'public');
        }

        Destination::create($data);
        return redirect()->route('admin.destinations.index')->with('success', 'Créée avec succès');
    }

    public function edit(Destination $destination) {
        return view('admin.destination.edit', compact('destination'));
    }

    public function update(Request $request, Destination $destination) {
        $data = $request->validate([
            'name' => 'required|unique:destinations,name,'.$destination->id,
            'description' => 'nullable',
            'image' => 'nullable|image'
        ]);

        $data['slug'] = Str::slug($request->name);
        if ($request->hasFile('image')) {
            if ($destination->image) { Storage::disk('public')->delete($destination->image); }
            $data['image'] = $request->file('image')->store('destinations', 'public');
        }

        $destination->update($data);
        return redirect()->route('admin.destinations.index');
    }
    public function show(Destination $destination)
     {

       return view('admin.destination.show', compact('destination'));
    }

    public function destroy(Destination $destination) {
        if ($destination->image) { Storage::disk('public')->delete($destination->image); }
        $destination->delete();
        return back();
    }
}
