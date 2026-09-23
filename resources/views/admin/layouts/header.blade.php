<header class="admin-header">

    <div class="admin-header-left">

        <button
            type="button"
            class="sidebar-toggle"
            id="sidebarToggle"
        >
            <i class="bi bi-list"></i>
        </button>

        <h1 class="admin-header-title">
            @yield('page-title', 'Dashboard')
        </h1>

    </div>

    <div class="admin-header-right">

        <div class="admin-user">

            <div class="admin-user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="admin-user-info">
                <strong>{{ auth()->user()->name }}</strong>
                <span>{{ ucfirst(auth()->user()->role) }}</span>
            </div>

        </div>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf

            <button
                type="submit"
                class="btn btn-sm btn-outline-secondary"
                title="Logout"
            >
                <i class="bi bi-box-arrow-right"></i>
            </button>
        </form>

    </div>

</header>
