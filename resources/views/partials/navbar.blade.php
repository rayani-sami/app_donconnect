<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}"><i class="bi bi-gift-fill me-2" style="color:#4CAF82"></i>DonConnect</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}"><i class="bi bi-house me-1"></i>Accueil</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('carte') ? 'active' : '' }}" href="{{ route('carte') }}"><i class="bi bi-map me-1"></i>Carte</a></li>
            </ul>
            <ul class="navbar-nav">
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right me-1"></i>Connexion</a></li>
                    <li class="nav-item"><a class="btn btn-primary ms-2" href="{{ route('register') }}"><i class="bi bi-person-plus me-1"></i>S'inscrire</a></li>
                @else
                    @if(Auth::user()->role === 'etudiant')
                        <li class="nav-item"><a class="nav-link" href="{{ route('etudiant.dashboard') }}"><i class="bi bi-speedometer2 me-1"></i>Mon espace</a></li>
                        <li class="nav-item"><a class="btn btn-primary ms-2" href="{{ route('etudiant.dons.creer') }}"><i class="bi bi-plus-circle me-1"></i>Publier un don</a></li>
                    @elseif(Auth::user()->role === 'admin')
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="bi bi-shield-fill me-1"></i>Administration</a></li>
                    @endif
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:32px;height:32px;background:#2E7D5E;color:#fff;font-weight:700;font-size:.8rem">{{ substr(Auth::user()->prenom,0,1) }}</div>
                            {{ Auth::user()->prenom }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @if(Auth::user()->role === 'etudiant')
                                <li><a class="dropdown-item" href="{{ route('etudiant.profil') }}"><i class="bi bi-person me-2"></i>Mon profil</a></li>
                                <li><a class="dropdown-item" href="{{ route('etudiant.mes-dons') }}"><i class="bi bi-gift me-2"></i>Mes dons</a></li>
                                <li><a class="dropdown-item" href="{{ route('etudiant.reclamations') }}"><i class="bi bi-chat me-2"></i>Réclamations</a></li>
                                <li><hr class="dropdown-divider"></li>
                            @endif
                            <li>
                                <form method="POST" action="{{ route('logout') }}">@csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
