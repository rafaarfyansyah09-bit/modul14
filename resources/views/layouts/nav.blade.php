@php
    $currentRouteName = Route::currentRouteName();
@endphp

<nav class="navbar navbar-expand-md navbar-dark bg-primary">
    <div class="container">
        <a href="{{ route('home') }}" class="navbar-brand mb-0 h1">
            <i class="bi-hexagon-fill me-2"></i> Data Master
        </a>

        <button type="button" class="navbar-toggler"
            data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav flex-row flex-wrap">
                <li class="nav-item col-2 col-md-auto">
                    <a href="{{ route('home') }}" class="nav-link">Home</a>
                </li>
                <li class="nav-item col-2 col-md-auto">
                    <a href="{{ route('employees.index') }}" class="nav-link">Employee</a>
                </li>
                <li class="nav-item col-2 col-md-auto">
                    <a href="{{ route('welcome') }}" class="nav-link">Welcome</a>
                </li>
            </ul>

            @if (Auth::check())
                <span class="navbar-text text-white me-3">
                    {{ Auth::user()->name }}
                </span>

                <a href="{{ route('profile') }}" class="btn btn-outline-light my-2 me-2">
                    <i class="bi-person-circle me-1"></i> My Profile
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light my-2">
                        <i class="bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            @endif
        </div>
    </div>
</nav>