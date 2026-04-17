@extends('layouts.app')
@section('title',$don->titre)
@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-7">
            @if($don->image)
                <img src="{{ asset('storage/'.$don->image) }}" alt="{{ $don->titre }}" class="img-fluid rounded-4 mb-4 w-100" style="max-height:450px;object-fit:cover">
            @else
                <div class="rounded-4 mb-4 d-flex align-items-center justify-content-center" style="height:300px;background:linear-gradient(135deg,#e8f5e9,#c8e6c9)">
                    <i class="bi bi-gift" style="font-size:5rem;color:#4CAF82"></i>
                </div>
            @endif
        </div>
        <div class="col-lg-5">
            <div class="card p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="badge-cat">{{ $don->categorie }}</span>
                    {!! $don->statut_badge !!}
                </div>
                <h2 class="fw-700 mb-2">{{ $don->titre }}</h2>
                <p class="text-muted mb-3">{{ $don->description }}</p>
                <div class="mb-3">
                    <small class="text-muted d-block mb-1"><i class="bi bi-boxes me-2"></i>État : <strong>{{ str_replace('_',' ',$don->etat_objet) }}</strong></small>
                    @if($don->ville)<small class="text-muted d-block mb-1"><i class="bi bi-geo-alt me-2"></i>Ville : <strong>{{ $don->ville }}</strong></small>@endif
                    <small class="text-muted d-block mb-1"><i class="bi bi-person me-2"></i>Donateur : <strong>{{ $don->user->full_name }}</strong></small>
                    <small class="text-muted d-block"><i class="bi bi-calendar me-2"></i>Publié le : <strong>{{ $don->created_at->format('d/m/Y') }}</strong></small>
                </div>
                @auth
                    @if(Auth::user()->role === 'etudiant' && $don->user_id !== Auth::id())
                        @if($don->statut === 'valide')
                            @if($deja_reserve)
                                <div class="alert alert-info py-2"><i class="bi bi-info-circle me-2"></i>Vous avez déjà réservé ce don.</div>
                            @else
                                <form method="POST" action="{{ route('dons.reserver',$don) }}">@csrf
                                    <div class="mb-3"><label class="form-label fw-500">Message (optionnel)</label>
                                        <textarea class="form-control" name="message" rows="3" placeholder="Présentez-vous..."></textarea></div>
                                    <button type="submit" class="btn btn-primary w-100 btn-lg"><i class="bi bi-bookmark-heart me-2"></i>Réserver ce don</button>
                                </form>
                            @endif
                        @else
                            <div class="alert alert-warning py-2"><i class="bi bi-hourglass me-2"></i>Ce don n'est plus disponible.</div>
                        @endif
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary w-100 btn-lg"><i class="bi bi-box-arrow-in-right me-2"></i>Connectez-vous pour réserver</a>
                @endauth
            </div>
            @if($don->latitude && $don->longitude)
            <div class="card mt-3 p-3">
                <h6 class="fw-600 mb-2"><i class="bi bi-geo-alt me-2" style="color:#2E7D5E"></i>Localisation</h6>
                <div id="mapDetail" style="height:200px;border-radius:10px"></div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
@section('scripts')
@if($don->latitude && $don->longitude)
<script>
const map=L.map('mapDetail').setView([{{ $don->latitude }},{{ $don->longitude }}],13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
L.marker([{{ $don->latitude }},{{ $don->longitude }}]).addTo(map).bindPopup('<strong>{{ $don->titre }}</strong><br>{{ $don->ville }}').openPopup();
</script>
@endif
@endsection
