@extends('admin.layout.layout')

@section('content')
<div class="container-fluid">
    <div class="card shadow border-0 rounded-4">
        <div class="card-header bg-white py-3">
            <h4 class="mb-0 fw-bold text-warning"><i class="fas fa-edit me-2"></i>Modifier: {{ $destination->name }}</h4>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.destinations.update', $destination->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-bold">Nom</label>
                    <input type="text" name="name" value="{{ $destination->name }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" rows="5" class="form-control">{{ $destination->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Image actuelle</label>
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $destination->image) }}" width="150" class="rounded shadow-sm">
                    </div>
                    <input type="file" name="image" class="form-control">
                    <small class="text-muted">Laissez vide pour conserver l'image actuelle.</small>
                </div>

                <button type="submit" class="btn btn-warning px-4 rounded-pill">Mettre à jour</button>
                <a href="{{ route('admin.destinations.index') }}" class="btn btn-light px-4 rounded-pill">Retour</a>
            </form>
        </div>
    </div>
</div>
@endsection
