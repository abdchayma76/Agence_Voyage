@extends('admin.layout.layout')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card card-stats shadow p-3 bg-tourist">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase">Destinations</h6>
                        <h2 class="fw-bold">12</h2>
                    </div>
                    <i class="fas fa-globe-africa fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card card-stats shadow p-3 bg-white text-dark border-start border-primary border-5">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase">Hôtels Gérés</h6>
                        <h2 class="fw-bold text-primary">45</h2>
                    </div>
                    <i class="fas fa-bed fa-3x text-primary opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card card-stats shadow p-3 bg-white text-dark border-start border-success border-5">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase">Utilisateurs</h6>
                        <h2 class="fw-bold text-success">1,240</h2>
                    </div>
                    <i class="fas fa-users fa-3x text-success opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card shadow rounded-4 overflow-hidden" style="height: 300px; background: url('https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80') center/cover;">
                <div class="card-img-overlay d-flex flex-column justify-content-end p-4" style="background: rgba(0,0,0,0.3)">
                    <h2 class="text-white fw-bold">Prêt pour de nouvelles aventures ?</h2>
                    <p class="text-white-50">Gérez vos offres de voyage avec élégance و "finesse".</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
