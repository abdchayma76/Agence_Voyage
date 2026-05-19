@extends('admin.layout.layout')
@section('content')
<div class="card shadow border-0">
    <div class="card-header bg-white d-flex justify-content-between">
        <h4>Liste des Hôtels</h4>
        <a href="{{ route('admin.hotels.create') }}" class="btn btn-primary">Ajouter un Hôtel</a>
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Nom</th>
                    <th>Destination</th> <th>Étoiles</th>
                    <th>Prix</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hotels as $hotel)
                <tr>
                    <td><img src="{{ asset('storage/'.$hotel->image) }}" width="50"></td>
                    <td>{{ $hotel->name }}</td>
                    <td><span class="badge bg-info">{{ $hotel->destination->name }}</span></td>
                    <td>{{ $hotel->stars }} ⭐</td>
                    <td>{{ $hotel->price }} DT</td>
                    <td>
                        <a href="{{ route('admin.hotels.edit', $hotel->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.hotels.destroy', $hotel->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
