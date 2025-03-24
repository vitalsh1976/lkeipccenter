<script>
    var userId = <?php echo auth()->user()->id; ?>
</script>
<header class="header header-sticky mb-4">
    <nav class="navbar navbar-expand-lg bg-dark">
        <div class="container-fluid">
            <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
                <div class="dropdown me-5">
                    @auth
                    <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="https://github.com/mdo.png" alt="" width="32" height="32" class="rounded-circle me-2">
                        <strong>{{Auth::user()->name}}</strong>
                    </a>
                    
                    <ul class="dropdown-menu dropdown-menu-dark text-small shadow me-5" aria-labelledby="dropdownUser1">
                    @role('superadmin')
                    <li><a class="dropdown-item" href="{{ route('users.index') }}">Сотрудники</a></li>
                    @endrole
                        <li><a class="dropdown-item" href="#">New project...</a></li>
                        <li><a class="dropdown-item" href="#">Settings</a></li>
                        <li><a class="dropdown-item" href="{{ route('users.show', Auth::user()->id) }}">Профиль</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        
                        <li><a class="dropdown-item" href="{{ route('logout') }}">Выйти</a></li>
                        
                    </ul>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>