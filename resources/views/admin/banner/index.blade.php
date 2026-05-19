@extends('admin.layout.layout')
@section('content')
<div class="container-fluid">
    <div class="card shadow border-0 rounded-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h4 class="mb-0 fw-bold">Contenu du Banner (Hero)</h4>
            <a href="{{ route('admin.banner.edit', $banner->id) }}" class="btn btn-primary rounded-pill">
                <i class="fas fa-edit me-2"></i>Modifier
            </a>
        </div>
        <div class="card-body">
            <table class="table">
                <tr><th>Titre</th><td>{{ $banner->title ?? 'Non défini' }}</td></tr>
                <tr><th>Sous-titre</th><td>{{ $banner->subtitle ?? 'Non défini' }}</td></tr>
                <tr><th>Bouton</th><td>{{ $banner->btn_label }} (Lien: {{ $banner->btn_link }})</td></tr>
                <tr><th>Image de fond</th><td>
                    @if($banner->image)
                        <img src="{{ asset('storage/' . $banner->image) }}" width="300" class="rounded shadow">
                    @else
                        <span class="text-muted">Image par défaut utilisée</span>
                    @endif
                </td></tr>
            </table>
        </div>
    </div>
</div>
@endsection
