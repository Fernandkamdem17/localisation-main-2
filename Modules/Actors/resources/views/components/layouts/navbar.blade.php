<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom m-2">
    <div class="container-fluid">
        <!-- Logo -->
        <a class="navbar-brand fw-bold" href="{{route('actors.index')}}">Esperantos</a>

        <!-- Hamburger -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive"
            aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <!-- Liens gauche -->
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="{{route('actors.dashboard')}}">Dashboard</a>
                </li>
                @if (auth()->user()->hasRole('admin'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('customers.index')}}">Clients</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('actors.index')}}">Acteurs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('shipments.index')}}">Expéditions</a>
                    </li>
                @endif
                @if (auth()->user()->hasRole('actor'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('actors.show_attributions_list')}}">Mes attributions</a>
                    </li>
                @endif  
            </ul>

            <!-- Dropdown utilisateur droite -->
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle"></i> {{Auth::user()->username}}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="#">Profil</a></li>
                        <li>
                            <form method="POST" action="/logout">
                                @csrf
                                <button type="submit" class="dropdown-item">Se déconnecter</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>