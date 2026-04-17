<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable {
    use HasApiTokens, HasFactory, Notifiable;
    protected $fillable = ['nom','prenom','email','password','role','telephone','adresse','avatar','is_active'];
    protected $hidden = ['password','remember_token'];
    protected $casts = ['email_verified_at'=>'datetime','password'=>'hashed','is_active'=>'boolean'];

    public function dons() { return $this->hasMany(Don::class); }
    public function reservations() { return $this->hasMany(Reservation::class); }
    public function reclamations() { return $this->hasMany(Reclamation::class); }
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isEtudiant(): bool { return $this->role === 'etudiant'; }
    public function getFullNameAttribute(): string { return $this->prenom.' '.$this->nom; }
}
