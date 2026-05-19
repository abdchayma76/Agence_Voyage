@extends('admin.layout.layout')

@section('content')
<div class="container-fluid">
    <div class="card shadow border-0 rounded-4">
        <div class="card-body p-5">
            <div class="row">
                <div class="col-md-5">
                    <img src="{{ asset('storage/' . $destination->image) }}" class="img-fluid rounded-4 shadow">
                </div>
                <div class="col-md-7">
                    <h2 class="fw-bold">{{ $destination->name }}</h2>
                    <span class="badge bg-light text-dark mb-3">Slug: {{ $destination->slug }}</span>
                    <hr>
                    <p class="lead text-muted">{{ $destination->description }}</p>
                    <a href="{{ route('admin.destinations.index') }}" class="btn btn-outline-secondary rounded-pill mt-3">Retour à la liste</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
