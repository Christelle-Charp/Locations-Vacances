<header class="bg-white shadow">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
        <!-- Logo -->
        <div class="logo">
            <a href="{{ route('home') }}" title="Venez découvrir nos propriétés">
                <h3 class="text-xl font-bold text-primary">Locations Vacances</h3>
            </a>
        </div>

        <!-- Navigation principale -->
        <nav>
            <ul class="flex space-x-6 text-gray-700">
                <li><a href="{{ route('home') }}" title="Découvrez nos propriétés">Nos propriétés</a></li>
            </ul>
        </nav>

        <!-- Menu utilisateur -->
        <div class="user-menu">
            <ul class="flex space-x-4">
                @auth
                    @php
                        $espaceRoute = Auth::user()->isProprietaire()
                            ? route('dashboard')
                            : route('guest.bookings');
                    @endphp
                    <li>
                        <a href="{{ $espaceRoute }}" title="Accédez à votre espace" class="primary-btn">Mon espace</a>
                    </li>
                    <li>
                        <a href="{{ route('profile.edit') }}" title="Modifier votre profil" class="secondary-btn">Modifier mon profil</a>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" title="Déconnectez-vous!" class="text-red-600 hover:underline">Se déconnecter</button>
                        </form>
                    </li>

                @else
                    <li>
                        <a href="{{ route('register') }}" title="Rejoignez-nous!" class="secondary-btn">Créer un compte</a>
                    </li>
                    <li>
                        <a href="{{ route('login') }}" title="Connectez-vous!" class="primary-btn">Se connecter</a>
                    </li>
                @endauth
            </ul>
        </div>

    </div>
</header>
