{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PatientCare Portal</title>

  {{-- Bootstrap CSS --}}
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
  >
 <link rel="icon" type="image/x-icon" href="{{ asset('images/android-chrome-192x192.png') }}">
  {{-- Font Awesome --}}
  <link
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    rel="stylesheet"
  >
  
  {{-- Custom CSS for improved navbar --}}
  <style>
    body {
      padding-top: 76px; /* Adjust for fixed navbar */
    }
    
    .navbar {
      transition: all 0.3s ease;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1) !important;
    }
    
    .navbar-brand {
      font-weight: 700;
      transition: transform 0.2s;
    }
    
    .navbar-brand:hover {
      transform: scale(1.05);
    }
    
    .nav-link {
      position: relative;
      margin: 0 5px;
      font-weight: 500;
      transition: color 0.3s;
    }
    
    .nav-link:after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      bottom: 0;
      left: 0;
      background-color: var(--bs-primary);
      transition: width 0.3s;
    }
    
    .nav-link:hover:after {
      width: 100%;
    }
    
    .nav-link.active:after {
      width: 100%;
    }
    
    .nav-link.active {
      color: var(--bs-primary) !important;
      font-weight: 600;
    }
    
    .btn-primary {
      border-radius: 5px;
      padding: 8px 20px;
      transition: all 0.3s;
      font-weight: 600;
    }
    
    .btn-outline-secondary {
      border-radius: 5px;
      padding: 8px 15px;
      transition: all 0.3s;
      font-weight: 500;
    }
    
    .btn-outline-secondary:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    
    @media (max-width: 992px) {
      .navbar-nav {
        padding-top: 1rem;
        padding-bottom: 1rem;
      }
      
      .nav-item {
        margin-bottom: 0.5rem;
      }
      
      .navbar-collapse {
        border-top: 1px solid #eee;
        margin-top: 0.5rem;
      }
    }
  </style>
</head>
<body>
  {{-- ===== Navbar ===== --}}
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-2 fixed-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
        <img
          src="{{ asset('images/pc-b.png') }}"
          alt="PatientCare Logo"
          style="height:45px; margin-right:10px;"
          class="d-inline-block align-text-top"
        >
        <span class="fw-bold text-primary">PatientCare</span>
      </a>
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent"
        aria-expanded="false"
        aria-label="Toggle navigation"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
          <li class="nav-item">
            <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="#hero">
              <i class="fa-solid fa-house-medical me-1"></i>Home
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="#features">
              <i class="fa-solid fa-star me-1"></i>Features
            </a>
          </li>
                    <li class="nav-item">
            <a class="nav-link {{ request()->is('services*') ? 'active' : '' }}" href="#services">
              <i class="fa-solid fa-question-circle me-1"></i>FAQs
            </a>
          </li>
          <li class="nav-item ms-lg-2">
            @guest
              <a class="btn btn-primary ms-lg-3 mt-3 mt-lg-0" href="{{ route('login') }}">
                <i class="fa-solid fa-right-to-bracket me-1"></i> LOGIN
              </a>
            @else
              <div class="dropdown ms-lg-3 mt-3 mt-lg-0">
                <button class="btn btn-outline-primary dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                  <i class="fa-solid fa-user-circle me-1"></i> {{ auth()->user()->name }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                  @if(auth()->user()->role === 'admin')
                    <li>
                      <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                        <i class="fa fa-user-shield me-2"></i> Admin Panel
                      </a>
                    </li>
                  @elseif(auth()->user()->role === 'admission')
                    <li>
                      <a class="dropdown-item" href="{{ route('admission.dashboard') }}">
                        <i class="fa fa-hospital-user me-2"></i> Admission Panel
                      </a>
                    </li>
                  @elseif(auth()->user()->role === 'pharmacy')
                    <li>
                      <a class="dropdown-item" href="{{ route('pharmacy.dashboard') }}">
                        <i class="fa fa-prescription-bottle-medical me-2"></i> Pharmacy Panel
                      </a>
                    </li>
                  @elseif(auth()->user()->role === 'patient')
                    <li>
                      <a class="dropdown-item" href="{{ route('patient.dashboard') }}">
                        <i class="fa fa-user-injured me-2"></i> Patient Dashboard
                      </a>
                    </li>
                  @endif
                  <li><hr class="dropdown-divider"></li>
                  <li>
                    <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                      <i class="fa-solid fa-sign-out-alt me-2"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                      @csrf
                    </form>
                  </li>
                </ul>
              </div>
            @endguest
          </li>
        </ul>
      </div>
    </div>
  </nav>

  {{-- ===== Page Content ===== --}}
  <main>
    @yield('content')
  </main>

  {{-- Bootstrap JS --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/app.js') }}"></script>
  
  {{-- Custom Script for Navbar --}}
  <script>
    // Add active class based on current URL
    document.addEventListener('DOMContentLoaded', function() {
      // Get current path
      let path = window.location.pathname;
      
      // Add active class to nav links based on current path
      document.querySelectorAll('.navbar .nav-link').forEach(link => {
        let href = link.getAttribute('href');
        if (href === path || (path === '/' && href === '{{ route('home') }}')) {
          link.classList.add('active');
        }
      });
      
      // Navbar scroll behavior
      window.addEventListener('scroll', function() {
        let navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
          navbar.classList.add('py-1');
          navbar.classList.remove('py-2');
        } else {
          navbar.classList.add('py-2');
          navbar.classList.remove('py-1');
        }
      });
    });
  </script>
</body>
</html>
