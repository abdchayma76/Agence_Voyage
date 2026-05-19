<nav class="navbar navbar-expand-lg navbar-light navbar-custom mb-4">
    <div class="container-fluid py-2 d-flex justify-content-between align-items-center">
        <span class="navbar-text fw-bold">
            Bienvenue, <span class="text-primary">{{ Auth::user()->name }}</span> 👋
        </span>

        <div class="d-flex align-items-center">
            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=3498db&color=fff"
                 alt="user-avatar" class="rounded-circle shadow-sm" width="35">
        </div>
    </div>
</nav>
