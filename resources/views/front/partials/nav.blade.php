<!-- NAVBAR -->
<div class="nav-bar">
    <div>
        <span><i class="fa-solid fa-bars"></i></span>
        <a href="{{ route('home') }}">Bina.az</a>
    </div>

    <div>
        <nav>
            <ul>
                <li><a href="">Alqı-satqı</a></li>
                <li><a href="">Kirayə</a></li>
                <li><a href="">Günlük</a></li>
                <li><a href="{{ route('front.agencies.index') }}">Agentliklər</a>
                </li>
                <li><a href="{{route('front.complex.index')}}">Yaşayış Kompleksləri</a></li>
                <li><a href="">PASHA Real Estate</a></li>
            </ul>
        </nav>
    </div>

    <div>
        <a href="">RU</a>

        @auth
            <!-- Sevimlilər -->
            <a href=""><i class="fa-regular fa-heart"></i></a>

            <!-- Elan yerləşdir -->
            <a href="{{route('front.listing.create')}}"><i class="fa-solid fa-circle-plus"></i></a>

            <!-- Profil iconu -->
            <div class="dropdown" style="display:inline-block; position:relative;">
                <a href="" class="profile-icon">
                    <i class="fa-solid fa-user"></i>
                </a>

                <ul class="dropdown-menu-auth dropdown-menu">
                    <li><a href="">Profil</a></li>
                    <li><a href="{{ route('front.property_listing.index') }}">Elanlarım</a></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button style="background:none;border:none;padding:0;color:red;">Çıxış</button>
                        </form>
                    </li>
                </ul>
            </div>

            <script>
                document.querySelector('.profile-icon').addEventListener('click', function (e) {
                    e.preventDefault();
                    let menu = document.querySelector('.dropdown-menu');
                    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
                });
            </script>
        @endauth

        @guest
            <a href="{{ route('login') }}">
                <button>Giriş</button>
            </a>
            <a href="{{ route('register') }}"><button>Qeydiyyat</button></a>
        @endguest
    </div>
</div>



