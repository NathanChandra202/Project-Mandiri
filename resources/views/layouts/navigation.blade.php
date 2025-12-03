<nav class="navbar navbar-expand-lg navbar-dark bg-black shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
            ✈️ AeroMarket
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                </li>

                @auth
                     {{-- ADMIN MENU --}}
                    @if(auth()->user()->role == 'admin')
                        <li class="nav-item"><a class="nav-link" href="{{ route('users.index') }}">Manage Users</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.transactions.index') }}">Monitor Transaction</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('jenis.index') }}">Manage Jenis</a></li>

                    {{--  SELLER MENU  --}}
                    @elseif(auth()->user()->role == 'seller')
                        <li class="nav-item"><a class="nav-link" href="{{ route('inquiries.index') }}">View Inquiries</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('aircraft.index') }}">My Aircrafts</a></li>

                    {{--  BUYER MENU  --}}
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('catalog.index') }}">Browse Catalog</a></li>
                    @endif
                @endauth
            </ul>

            <ul class="navbar-nav ms-auto">
                @guest
                    {{-- kalo pengguna belum Login --}}
                    @if (Route::has('login'))
                        <li class="nav-item"><a href="{{ route('login') }}" class="nav-link">Log in</a></li>
                    @endif
                    @if (Route::has('register'))
                        <li class="nav-item"><a href="{{ route('register') }}" class="nav-link">Register</a></li>
                    @endif
                @else
                    {{-- kalo pengguna udah Login --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end bg-dark" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item text-white" href="{{ route('profile.edit') }}">Profile</a></li>
                            <li><hr class="dropdown-divider border-secondary"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-white">
                                        Log Out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
