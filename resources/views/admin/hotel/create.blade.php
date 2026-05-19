@extends('admin.layout.layout')
@section('content')
<div class="card shadow border-0 p-4">
    <form action="{{ route('admin.hotels.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Destination</label>
            <select name="destination_id" class="form-control" required>
                <option value="">Sélectionner une destination</option>
                @foreach($destinations as $dest)
                    <option value="{{ $dest->id }}">{{ $dest->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Nom de l'Hôtel</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Étoiles (1-5)</label>
                <input type="number" name="stars" min="1" max="5" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Prix (DT)</label>
                <input type="number" name="price" step="0.01" class="form-control" required>
            </div>
        </div>
        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>
@endsection
