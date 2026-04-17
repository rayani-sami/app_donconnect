@extends('layouts.app')
@section('title','Publier un don')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="{{ route('etudiant.mes-dons') }}" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-arrow-left me-1"></i>Retour</a>
                <h3 class="fw-700 mb-0" style="color:#1A1A2E">Publier un don</h3>
            </div>
            <div class="card p-4">
                @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div><i class="bi bi-x-circle me-2"></i>{{ $e }}</div>@endforeach</div>@endif
                <form method="POST" action="{{ route('etudiant.dons.publier') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label fw-500">Titre *</label><input type="text" name="titre" class="form-control" value="{{ old('titre') }}" placeholder="Ex: Vélo de ville en bon état" required></div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Catégorie *</label>
                            <select name="categorie" class="form-select" required><option value="">-- Choisir --</option>
                                @foreach(['Électronique','Vêtements','Livres','Mobilier','Sport','Jeux','Cuisine','Outils','Autre'] as $c)<option value="{{ $c }}" {{ old('categorie')==$c?'selected':'' }}>{{ $c }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">État *</label>
                            <select name="etat_objet" class="form-select" required>
                                <option value="neuf" {{ old('etat_objet')=='neuf'?'selected':'' }}>Neuf</option>
                                <option value="bon_etat" {{ old('etat_objet','bon_etat')=='bon_etat'?'selected':'' }}>Bon état</option>
                                <option value="acceptable" {{ old('etat_objet')=='acceptable'?'selected':'' }}>Acceptable</option>
                            </select>
                        </div>
                        <div class="col-12"><label class="form-label fw-500">Description *</label><textarea name="description" class="form-control" rows="4" placeholder="Décrivez l'objet..." required>{{ old('description') }}</textarea></div>
                        <div class="col-md-6"><label class="form-label fw-500">Ville *</label><input type="text" name="ville" class="form-control" value="{{ old('ville') }}" placeholder="Ex: Tunis" required></div>
                        <div class="col-md-6"><label class="form-label fw-500">Photo</label><input type="file" name="image" class="form-control" accept="image/*" id="imgInput"></div>
                        <div class="col-12" id="prevDiv" style="display:none"><img id="prevImg" src="" class="img-fluid rounded-3" style="max-height:200px"></div>
                        <input type="hidden" name="latitude" id="lat" value="{{ old('latitude') }}">
                        <input type="hidden" name="longitude" id="lng" value="{{ old('longitude') }}">
                        <div class="col-12">
                            <label class="form-label fw-500"><i class="bi bi-geo-alt me-1" style="color:#2E7D5E"></i>Localisation <small class="text-muted">(cliquez sur la carte)</small></label>
                            <div id="mapPicker" style="height:280px;border-radius:12px;border:1.5px solid #e0e0e0"></div>
                            <small class="text-muted mt-1 d-block" id="coordDisplay">Aucune position sélectionnée</small>
                        </div>
                        <div class="col-12 mt-2"><button type="submit" class="btn btn-primary btn-lg px-5"><i class="bi bi-send me-2"></i>Publier le don</button></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
document.getElementById('imgInput').addEventListener('change',function(e){
    const f=e.target.files[0];if(f){const r=new FileReader();r.onload=e=>{document.getElementById('prevImg').src=e.target.result;document.getElementById('prevDiv').style.display='block'};r.readAsDataURL(f)}
});
const map=L.map('mapPicker').setView([33.8869,9.5375],6);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap'}).addTo(map);
let marker=null;
map.on('click',function(e){
    const{lat,lng}=e.latlng;
    if(marker)map.removeLayer(marker);
    marker=L.marker([lat,lng]).addTo(map);
    document.getElementById('lat').value=lat.toFixed(8);
    document.getElementById('lng').value=lng.toFixed(8);
    document.getElementById('coordDisplay').textContent=`Position : ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
});
@if(old('latitude')&&old('longitude'))
const sl={{ old('latitude') }},slng={{ old('longitude') }};
marker=L.marker([sl,slng]).addTo(map);map.setView([sl,slng],13);
document.getElementById('coordDisplay').textContent=`Position : ${sl.toFixed(5)}, ${slng.toFixed(5)}`;
@endif
</script>
@endsection
