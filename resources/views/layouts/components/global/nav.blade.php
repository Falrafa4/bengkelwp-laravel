<nav>
    <div class="logo">
        <a href="#"><img src="{{ asset('img/logo-wp-circle.png') }}" alt="logo-bengkel-wp"></a>
    </div>
    <div class="navbar">
        <ul>
            <li><a href="{{ route('home') }}" class="@if (request()->routeIs('home')) active @endif">Home</a></li>
            <li><a href="{{ route('pages.services') }}" class="@if (request()->routeIs('pages.services')) active @endif">Services</a></li>
            <li><a href="{{ route('pages.gallery') }}" class="@if (request()->routeIs('pages.gallery')) active @endif">Gallery</a></li>
            <li><a href="{{ route('pages.contact') }}" class="@if (request()->routeIs('pages.contact')) active @endif">Contact</a></li>
            <li><a href="{{ route('pages.about') }}" class="@if (request()->routeIs('pages.about')) active @endif">About</a></li>
        </ul>
    </div>
    <div class="right-bar">
        <ul>
            <li><a href="{{ route('auth.login') }}" class="login">Login</a>
            </li>
            {{-- <li class="profil">
                <div class="user-login">
                    <i class="fas fa-user-circle"></i>
                    <p>User</p>
                </div>
                <div class="dropdown">
                    <ul>
                        <!-- <li><a class="disabled"></a></li> -->
                        <li><a
                                href="#">Dashboard</a>
                        </li>
                        <li><a href="#">Logout</a></li>
                    </ul>
                </div>
            </li> --}}
        </ul>
    </div>


    <!-- sidebar -->
    <a id="toggleSideBar" onclick="toggleClick()"><i class="fas fa-bars" id="toggleIcon"></i></a>
    <div class="ham-bar">
        <a href="#">Home</a>
        <a href="#" class="">Services</a>
        <a href="#" class="">Gallery</a>
        <a href="#" class="">Contact</a>
        <a href="#about/" class="">About</a>
        <a href="#" class="">Login</a>
    </div>
</nav>