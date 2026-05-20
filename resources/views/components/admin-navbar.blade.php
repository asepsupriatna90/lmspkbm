<nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container-fluid px-3">
        <a class="navbar-brand mb-0 h5" href="{{ route('admin.dashboard') }}">Admin Panel</a>
        <div class="ms-auto">
            <form method="POST" action="{{ route('logout') }}" class="d-inline">@csrf
                <button class="btn btn-outline-secondary btn-sm">Logout</button>
            </form>
        </div>
    </div>
</nav>
