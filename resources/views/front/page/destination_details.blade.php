@extends('front.layout.layout') {{-- حسب اسم الـ layout عندك --}}

@section('content')
<section class="parallax" style="padding: 100px 0;">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <h1 class="display-4 fw-bold">{{ $destination->name }}</h1>
                <p class="lead">{{ $destination->description }}</p>
                <hr style="width: 100px; border: 2px solid #a04080; margin: 20px auto;">
            </div>
        </div>

        <div class="row mt-5">
            <h2 class="mb-4">Hôtels disponibles à {{ $destination->name }} :</h2>

            @if($destination->hotels->count() > 0)
                @foreach($destination->hotels as $hotel)
                <div class="col-md-4 col-sm-6 mb-4">
                    <div class="hotel-item shadow-sm rounded bg-white">
                        <img src="{{ asset('storage/' . $hotel->image) }}" class="img-responsive" style="height: 200px; width: 100%; object-fit: cover;">
                        <div class="p-3">
                            <h4>{{ $hotel->name }}</h4>
                            <p class="text-warning">
                                @for($i=0; $i < $hotel->stars; $i++) ⭐ @endfor
                            </p>
                            <p class="fw-bold">{{ $hotel->price }} DT / Nuit</p>
                            <a href="#" class="btn btn-danger btn-sm rounded-pill px-4">Réserver</a>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <div class="col-md-12">
                    <div class="alert alert-info">Désolé, aucun hôtel n'est encore disponible pour cette destination.</div>
                </div>
            @endif
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <a href="{{ url('/') }}" class="btn btn-default"><i class="fa fa-arrow-left"></i> Retour à l'accueil</a>
            </div>
        </div>
    </div>
</section>
@endsection
