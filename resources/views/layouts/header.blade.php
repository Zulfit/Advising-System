<header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between logo-bg">
        <img src="{{ asset('images/uniten-logo.png') }}" alt="Universiti Tenaga Nasional" class="logo">
    </div><!-- End Logo -->

    <!-- Start Navigation -->
    <nav class="nav-menu">
        <ul class="d-flex align-items-center">
            <li>
                <a href="{{ route('student.dashboard') }}"
                    class="{{ Request::routeIs('student.dashboard') ? 'active' : '' }}">
                    DASHBOARD
                </a>
            </li>
            <li>
                <a href="{{ route('book_appointment.index') }}"
                    class="{{ Request::routeIs('book_appointment.index') ? 'active' : '' }}">
                    BOOK APPOINTMENT
                </a>
            </li>
        </ul>
    </nav>


    <nav class="header-nav ms-auto">
        <ul class="d-flex align-items-center">

            <li class="nav-item dropdown pe-3">

                <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
                    <img src="{{ asset('images/' . Auth::user()->profile_picture) }}" alt="Profile" class="rounded-circle profile-img-icon">
                    <span class="d-none d-md-block dropdown-toggle ps-2"></span>
                </a>

                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                    <li class="dropdown-header text-center">
                        <div class="d-flex flex-column align-items-center">
                            <strong>{{ $authUser->name }}</strong>
                        </div>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="{{ route('profile.index') }}">
                            <i class="bi bi-person"></i>
                            <span>My Profile</span>
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="#"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Sign Out</span>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </li>
                </ul>
            </li><!-- End Profile Nav -->

        </ul>
    </nav><!-- End Icons Navigation -->

</header>
