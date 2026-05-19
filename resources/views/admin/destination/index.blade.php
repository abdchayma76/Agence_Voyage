@extends('admin.layout.layout')

@section('content')
<div class="card shadow border-0 rounded-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h4 class="mb-0 fw-bold text-primary"><i class="fas fa-map-marked-alt me-2"></i>Liste des Destinations</h4>
        <a href="{{ route('admin.destinations.create') }}" class="btn btn-primary rounded-pill px-4">
            <i class="fas fa-plus me-1"></i> Ajouter
        </a>
    </div>
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Image</th>
                    <th>Nom</th>
                    <th>Slug</th>
                    <th>Nombre d'hôtels</th> <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($destinations as $dest)
                <tr>
                    <td class="ps-3">
                        @if($dest->image)
                            <img src="{{ asset('storage/'.$dest->image) }}" width="60" class="rounded shadow-sm">
                        @else
                            <span class="text-muted small">Pas d'image</span>
                        @endif
                    </td>
                    <td class="fw-bold">{{ $dest->name }}</td>
                    <td><span class="badge bg-light text-dark">{{ $dest->slug }}</span></td>

                    <td>
                        <span class="badge bg-secondary">{{ $dest->hotels->count() }} hôtels</span>
                    </td>

                    <td class="text-center">
                        <div class="btn-group" role="group">
                            <a href="{{ route('admin.destinations.show', $dest->id) }}" class="btn btn-sm btn-outline-info" title="Voir">
                                <i class="fas fa-eye"></i>
                            </a>

                            <a href="{{ route('admin.destinations.edit', $dest->id) }}" class="btn btn-sm btn-outline-warning" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form action="{{ route('admin.destinations.destroy', $dest->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette destination ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
