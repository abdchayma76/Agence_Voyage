@extends('admin.layout.layout')

@section('content')
<div class="container-fluid">
    <div class="card shadow border-0 rounded-4">
        <div class="card-header bg-white py-3">
            <h4 class="mb-0 fw-bold text-primary"><i class="fas fa-plus-circle me-2"></i>Ajouter une Destination</h4>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.destinations.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">Nom de la destination</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Ex: Paris, Tokyo...">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" rows="5" class="form-control" placeholder="Décrivez cette destination...">{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Image de couverture</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary px-4 rounded-pill">Enregistrer</button>
                    <a href="{{ route('admin.destinations.index') }}" class="btn btn-light px-4 rounded-pill">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
