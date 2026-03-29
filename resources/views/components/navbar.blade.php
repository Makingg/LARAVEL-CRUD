<nav class="navbar">
    <div class="navbar-container">
        <div class="navbar-brand">
            <span class="brand-icon"></span>
            <h1 class="brand-text">Real Estate</h1>
        </div>
        
        <ul class="navbar-menu">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" 
                   class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                     Home
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('products.create') }}" 
                   class="nav-link {{ request()->routeIs('products.create') ? 'active' : '' }}">
                     Add Record
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('products.index') }}" 
                   class="nav-link {{ request()->routeIs('products.index') && !request()->routeIs('products.edit') ? 'active' : '' }}">
                     View Records
                </a>
            </li>
        </ul>
    </div>
</nav>
