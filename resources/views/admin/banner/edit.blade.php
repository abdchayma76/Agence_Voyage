@extends('admin.layout.layout')
@section('content')
<div class="container-fluid">
    <div class="card shadow border-0">
        <div class="card-body p-4">
            <form action="{{ route('admin.banner.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="mb-3"><label>Titre</label><input type="text" name="title" value="{{ $banner->title }}" class="form-control"></div>
                <div class="mb-3"><label>Sous-titre</label><textarea name="subtitle" class="form-control">{{ $banner->subtitle }}</textarea></div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label>Texte Bouton</label><input type="text" name="btn_label" value="{{ $banner->btn_label }}" class="form-control"></div>
                    <div class="col-md-6 mb-3"><label>Lien Bouton</label><input type="text" name="btn_link" value="{{ $banner->btn_link }}" class="form-control"></div>
                </div>
                <div class="mb-3"><label>Nouvelle Image de fond</label><input type="file" name="image" class="form-control"></div>
                <button type="submit" class="btn btn-success rounded-pill px-4">Mettre à jour</button>
            </form>
        </div>
    </div>
</div>
@endsection
