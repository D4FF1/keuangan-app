<nav class="navbar navbar-expand-lg" style="
    background: linear-gradient(135deg,
        rgba(15, 23, 42, 0.95) 0%,
        rgba(30, 58, 138, 0.9) 50%,
        rgba(79, 70, 229, 0.85) 100%
    );
    backdrop-filter: blur(10px);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('dashboard') }}" style="
            color: #ffffff;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            font-size: 1.5rem;
        ">
            <i class="fas fa-wallet me-2" style="color: #22d3ee;"></i>
UangJajanKu
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            style="border-color: rgba(255, 255, 255, 0.5);">
            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                @auth
                    <li class="nav-item">
                        <a class="nav-link position-relative px-3 py-2 mx-1"
                           href="{{ route('dashboard') }}"
                           style="color: #e2e8f0; transition: all 0.3s;">
                            <i class="fas fa-home me-1"></i>
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link position-relative px-3 py-2 mx-1"
                           href="{{ route('simulasi') }}"
                           style="color: #e2e8f0; transition: all 0.3s;">
                            <i class="fas fa-calculator me-1"></i>
                            Simulasi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link position-relative px-3 py-2 mx-1"
                           href="{{ route('kebutuhan-keinginan') }}"
                           style="color: #e2e8f0; transition: all 0.3s;">
                            <i class="fas fa-brain me-1"></i>
                            Quiz
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link position-relative px-3 py-2 mx-1"
                           href="{{ route('tips') }}"
                           style="color: #e2e8f0; transition: all 0.3s;">
                            <i class="fas fa-lightbulb me-1"></i>
                            Tips
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link position-relative px-3 py-2 mx-1"
                           href="{{ route('target') }}"
                           style="color: #e2e8f0; transition: all 0.3s;">
                            <i class="fas fa-bullseye me-1"></i>
                            Target
                        </a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-link nav-link position-relative px-3 py-2 mx-1"
                                    type="submit"
                                    style="color: #e2e8f0; text-decoration: none; transition: all 0.3s;">
                                <i class="fas fa-sign-out-alt me-1"></i>
                                Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link position-relative px-3 py-2 mx-1"
                           href="{{ route('login') }}"
                           style="color: #e2e8f0; transition: all 0.3s;">
                            <i class="fas fa-sign-in-alt me-1"></i>
                            Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link position-relative px-3 py-2 mx-1"
                           href="{{ route('register') }}"
                           style="color: #e2e8f0; transition: all 0.3s;">
                            <i class="fas fa-user-plus me-1"></i>
                            Register
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>

    <style>
        /* Animasi Hover dengan efek neon */
        .navbar-nav .nav-link:hover,
        .navbar-nav .btn-link.nav-link:hover {
            color: #22d3ee !important;
            transform: translateY(-2px);
            text-shadow: 0 0 15px rgba(34, 211, 238, 0.5);
        }

        /* Active state */
        .navbar-nav .nav-link.active {
            color: #22d3ee !important;
            background: rgba(34, 211, 238, 0.1);
            border-radius: 8px;
        }

        /* Border bottom animation */
        .navbar-nav .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #22d3ee, #3b82f6);
            transition: all 0.3s;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .navbar-nav .nav-link:hover::before {
            width: 80%;
        }

        /* Gradient border untuk hover effect */
        .navbar-nav .nav-link:hover {
            background: linear-gradient(135deg,
                rgba(34, 211, 238, 0.1) 0%,
                rgba(59, 130, 246, 0.05) 100%
            );
            border-radius: 8px;
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .navbar-nav .nav-link {
                margin: 5px 0;
            }
        }
    </style>
</nav>
