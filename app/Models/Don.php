<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Don extends Model {
    use HasFactory;
    protected $fillable = ['user_id','titre','description','categorie','etat_objet','statut','image','latitude','longitude','ville'];
    protected $casts = ['latitude'=>'decimal:8','longitude'=>'decimal:8'];

    public function user() { return $this->belongsTo(User::class); }
    public function reservations() { return $this->hasMany(Reservation::class); }
    public function scopeValide($q) { return $q->where('statut','valide'); }
    public function scopeEnAttente($q) { return $q->where('statut','en_attente'); }

    public function getImageUrlAttribute(): string {
        return $this->image ? asset('storage/'.$this->image) : asset('images/no-image.png');
    }

    public function getStatutBadgeAttribute(): string {
        return match($this->statut) {
            'en_attente' => '<span class="badge bg-warning text-dark">En attente</span>',
            'valide'     => '<span class="badge bg-success">Validé</span>',
            'rejete'     => '<span class="badge bg-danger">Rejeté</span>',
            'reserve'    => '<span class="badge bg-info">Réservé</span>',
            'donne'      => '<span class="badge bg-secondary">Donné</span>',
            default      => '<span class="badge bg-light text-dark">Inconnu</span>',
        };
    }
}
