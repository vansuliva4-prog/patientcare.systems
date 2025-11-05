{{-- resources/views/auth/login.blade.php --}}
@extends('layouts.app')

@section('content')

<style>
  body {
    background: linear-gradient(135deg, #0d6efd, #0c3b6b);
    background-attachment: fixed;
  }
  
  .login-container {
    display: flex;
    align-items: center;
    min-height: 90vh;
    padding: 2rem 0;
  }
  
  .login-card {
    overflow: hidden;
    border-radius: 16px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
  }
  
  .login-panel {
    padding: 2.5rem;
  }
  
  .instruction-panel {
    background-color: rgba(13, 110, 253, 0.05);
    border-left: 1px solid rgba(0,0,0,0.05);
  }
  
  .login-logo {
    width: 80px;
    margin-bottom: 1.5rem;
  }
  
  .form-floating {
    margin-bottom: 1.25rem;
  }
  
  .form-floating label {
    color: #6c757d;
  }
  
  .form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
  }
  
  .login-btn {
    padding: 0.75rem;
    font-weight: 600;
    border-radius: 8px;
  }
  
  .list-group-item {
    padding: 0.75rem 1.25rem;
    border: none;
    border-bottom: 1px solid rgba(0,0,0,0.05);
    background-color: transparent;
  }
  
  .list-group-item:last-child {
    border-bottom: none;
  }
  
  .input-icon {
    position: absolute;
    top: 50%;
    right: 1rem;
    transform: translateY(-50%);
    color: #6c757d;
    z-index: 5;
  }
  
  @media (max-width: 767.98px) {
    .login-card {
      border-radius: 12px;
      margin: 0 1rem;
    }
    
    .login-panel, .instruction-panel {
      padding: 1.5rem;
    }
    
    .instruction-panel {
      border-left: none;
      border-top: 1px solid rgba(0,0,0,0.05);
    }
  }
</style>

<div class="container login-container">
  <div class="row justify-content-center mx-1 mx-md-auto w-100">
    <div class="col-12 col-lg-10 p-0">
      <div class="card login-card border-0">
        <div class="row g-0">
          {{-- Login Panel --}}
          <div class="col-md-6 login-panel">
            <div class="text-center mb-4">
              <img src="{{ asset('images/pc-b.png') }}" alt="PatientCare Logo" class="login-logo">
              <h2 class="fw-bold mb-1">Welcome Back</h2>
              <p class="text-muted">Login to access your PatientCare account</p>
            </div>

            {{-- Validation errors --}}
            @if($errors->any())
              <div class="alert alert-danger py-2">
                <ul class="mb-0 ps-3">
                  @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                  @endforeach
                </ul>
              </div>
            @endif
            
            <form method="POST" action="{{ route('login.attempt') }}">
              @csrf

              <div class="form-floating position-relative">
                <input
                  type="email"
                  name="email"
                  id="email"
                  class="form-control @error('email') is-invalid @enderror"
                  value="{{ old('email') }}"
                  placeholder="Email address"
                  required
                  autofocus
                >
                <label for="email">Login Credential</label>
                <span class="input-icon">
                  <i class="fas fa-envelope"></i>
                </span>
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="form-floating position-relative">
                <input type="hidden" name="mode" value="">
                <input
                  type="password"
                  name="password"
                  id="password"
                  class="form-control @error('password') is-invalid @enderror"
                  placeholder="Password"
                  required
                >
                <label for="password">Password</label>
                <span class="input-icon" style="cursor:pointer;" onclick="togglePassword()">
                  <i class="fas fa-eye" id="togglePasswordIcon"></i>
                </span>
                @error('password')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              {{-- <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                  <input
                    type="checkbox"
                    name="remember"
                    class="form-check-input"
                    id="remember"
                  >
                  <label class="form-check-label" for="remember">Remember Me</label>
                </div>
                <a href="#" class="text-decoration-none small">Forgot Password?</a>
              </div> --}}

              <button type="submit" class="btn btn-primary login-btn w-100 mb-3">
                <i class="fas fa-sign-in-alt me-2"></i> Login
              </button>
            </form>
          </div>

          {{-- Instructions Panel --}}
          <div class="col-md-6 instruction-panel p-4 py-md-5">
            <h3 class="fw-bold mb-4 text-center text-md-start">How to Use PatientCare Portal</h3>
            <div class="list-group list-group-flush">
              <div class="list-group-item d-flex">
                <div class="me-3 text-primary">
                  <i class="fas fa-hospital"></i>
                </div>
                <div>
                  <span class="fw-medium">Go to Admission</span>
                  <p class="mb-0 text-muted small">Visit the hospital's admission department to start the process</p>
                </div>
              </div>
              
              <div class="list-group-item d-flex">
                <div class="me-3 text-primary">
                  <i class="fas fa-key"></i>
                </div>
                <div>
                  <span class="fw-medium">Get Account Credentials</span>
                  <p class="mb-0 text-muted small">Receive your unique login credentials for the patient portal</p>
                </div>
              </div>
              
              <div class="list-group-item d-flex">
                <div class="me-3 text-primary">
                  <i class="fas fa-sign-in-alt"></i>
                </div>
                <div>
                  <span class="fw-medium">Login to Portal</span>
                  <p class="mb-0 text-muted small">Access your personal PatientCare dashboard</p>
                </div>
              </div>
              
              <div class="list-group-item d-flex">
                <div class="me-3 text-primary">
                  <i class="fas fa-file-invoice-dollar"></i>
                </div>
                <div>
                  <span class="fw-medium">View Bill & Stay Updated</span>
                  <p class="mb-0 text-muted small">Access your medical bills and receive real-time updates</p>
                </div>
              </div>
              
              <div class="list-group-item d-flex">
                <div class="me-3 text-primary">
                  <i class="fas fa-comment-dots"></i>
                </div>
                <div>
                  <span class="fw-medium">Submit Dispute</span>
                  <p class="mb-0 text-muted small">Easily submit and track billing disputes through the portal</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function togglePassword() {
  const pwd = document.getElementById('password');
  const icon = document.getElementById('togglePasswordIcon');
  if (pwd.type === 'password') {
    pwd.type = 'text';
    icon.classList.remove('fa-eye');
    icon.classList.add('fa-eye-slash');
  } else {
    pwd.type = 'password';
    icon.classList.remove('fa-eye-slash');
    icon.classList.add('fa-eye');
  }
}
</script>
@endsection
