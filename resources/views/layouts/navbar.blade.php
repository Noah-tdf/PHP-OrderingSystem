<nav class="navbar navbar-expand-lg site-nav">
    <div class="container page-container">
        <a class="navbar-brand d-flex align-items-center gap-3 me-4" href="{{ route('home') }}">
            <span class="brand-mark">67</span>
            <span class="navbar-brand-copy">
                <strong class="d-block text-dark">67 Supply Co.</strong>
                <small>Operations store</small>
            </span>
        </a>
        <button
            class="navbar-toggler"
            type="button"
            data-mdb-collapse-init
            data-mdb-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="fw-bold text-dark">Menu</span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('orders.index') || request()->routeIs('orders.show') ? 'active' : '' }}" href="{{ route('orders.index') }}">Orders</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('products.catalog') ? 'active' : '' }}" href="{{ route('products.catalog') }}">Catalog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('orders.create') ? 'active' : '' }}" href="{{ route('orders.create') }}">Create Order</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('products.index') ? 'active' : '' }}" href="{{ route('products.index') }}">Inventory</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
