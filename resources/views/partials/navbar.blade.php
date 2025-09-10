<nav class="navbar navbar-expand-lg navbar-light shadow" style="background-color: #784eca;">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-building me-2"></i>Gestão Empresarial - Desenvolvimento Web II
        </a>
        
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="bi bi-house me-1"></i>Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('produtos.*') ? 'active' : '' }}" href="{{ route('produtos.index') }}">
                        <i class="bi bi-box me-1"></i>Produtos
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('sobre') ? 'active' : '' }}" href="{{ route('sobre') }}">
                        <i class="bi bi-info-circle me-1"></i>Sobre
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Login
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('cadastro') ? 'active' : '' }}" href="{{ route('cadastro') }}">
                        <i class="bi bi-person-plus me-1"></i>Cadastro
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.login') }}">
                        <i class="bi bi-shield-lock me-1"></i>Área Admin
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>